<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodSurplus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClaimController extends Controller
{
    /**
     * Menampilkan klaim milik pembeli atau klaim untuk toko miliknya.
     */
    public function index()
    {
        $userId = Auth::id();

        $claims = Claim::with(['user', 'foodSurplus.merchant'])
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->orWhereHas('foodSurplus.merchant', function ($merchantQuery) use ($userId) {
                        $merchantQuery->where('user_id', $userId);
                    });
            })
            ->latest()
            ->paginate(10);

        return view('claims.index', compact('claims'));
    }

    /**
     * Form pengajuan klaim.
     */
    public function create()
    {
        $foodSurpluses = FoodSurplus::with('merchant')
            ->where('status', 'available')
            ->where('expired_at', '>', now())
            ->where('quantity', '>', 0)
            ->orderBy('food_name')
            ->get();

        return view('claims.create', compact('foodSurpluses'));
    }

    /**
     * Menyimpan klaim atas nama akun yang sedang login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'food_surplus_id' => 'required|integer|exists:food_surpluses,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $foodSurplus = FoodSurplus::findOrFail(
            $validated['food_surplus_id']
        );

        if (
            $foodSurplus->status !== 'available' ||
            $foodSurplus->expired_at <= now()
        ) {
            throw ValidationException::withMessages([
                'food_surplus_id' => 'Makanan sudah tidak tersedia atau kedaluwarsa.',
            ]);
        }

        if ($validated['quantity'] > $foodSurplus->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah klaim melebihi stok yang tersedia.',
            ]);
        }

        Claim::create([
            'user_id' => Auth::id(),
            'food_surplus_id' => $validated['food_surplus_id'],
            'quantity' => $validated['quantity'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('claims.index')
            ->with('success', 'Pengajuan klaim berhasil dibuat.');
    }

    /**
     * Menampilkan detail klaim untuk pembeli atau pemilik toko terkait.
     */
    public function show(Claim $claim)
    {
        $claim->load(['user', 'foodSurplus.merchant']);

        $isBuyer = (int) $claim->user_id === (int) Auth::id();

        $isMerchantOwner = $claim->foodSurplus &&
            $claim->foodSurplus->merchant &&
            (int) $claim->foodSurplus->merchant->user_id === (int) Auth::id();

        abort_unless($isBuyer || $isMerchantOwner, 403);

        return view('claims.show', compact('claim'));
    }

    /**
     * Form edit hanya untuk pembuat klaim yang masih pending.
     */
    public function edit(Claim $claim)
    {
        abort_unless(
            (int) $claim->user_id === (int) Auth::id(),
            403
        );

        if ($claim->status !== 'pending') {
            return redirect()
                ->route('claims.index')
                ->with('error', 'Hanya klaim pending yang dapat diedit.');
        }

        $foodSurpluses = FoodSurplus::with('merchant')
            ->where(function ($query) use ($claim) {
                $query->where(function ($availableQuery) {
                    $availableQuery->where('status', 'available')
                        ->where('expired_at', '>', now())
                        ->where('quantity', '>', 0);
                })->orWhere('id', $claim->food_surplus_id);
            })
            ->orderBy('food_name')
            ->get();

        return view('claims.edit', compact('claim', 'foodSurpluses'));
    }

    /**
     * Memperbarui klaim milik pembuatnya sendiri.
     */
    public function update(Request $request, Claim $claim)
    {
        abort_unless(
            (int) $claim->user_id === (int) Auth::id(),
            403
        );

        if ($claim->status !== 'pending') {
            return redirect()
                ->route('claims.index')
                ->with('error', 'Hanya klaim pending yang dapat diedit.');
        }

        $validated = $request->validate([
            'food_surplus_id' => 'required|integer|exists:food_surpluses,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $foodSurplus = FoodSurplus::findOrFail(
            $validated['food_surplus_id']
        );

        if (
            $foodSurplus->status !== 'available' ||
            $foodSurplus->expired_at <= now()
        ) {
            throw ValidationException::withMessages([
                'food_surplus_id' => 'Makanan sudah tidak tersedia atau kedaluwarsa.',
            ]);
        }

        if ($validated['quantity'] > $foodSurplus->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah klaim melebihi stok yang tersedia.',
            ]);
        }

        $claim->update([
            'food_surplus_id' => $validated['food_surplus_id'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('claims.index')
            ->with('success', 'Data klaim berhasil diperbarui.');
    }

    /**
     * Menghapus klaim milik pembuatnya sendiri.
     */
    public function destroy(Claim $claim)
    {
        abort_unless(
            (int) $claim->user_id === (int) Auth::id(),
            403
        );

        if (in_array($claim->status, ['approved', 'completed'])) {
            return redirect()
                ->route('claims.index')
                ->with('error', 'Klaim yang sudah disetujui atau selesai tidak dapat dihapus.');
        }

        $claim->delete();

        return redirect()
            ->route('claims.index')
            ->with('success', 'Data klaim berhasil dihapus.');
    }

    /**
     * Pemilik toko menyetujui/menolak klaim.
     * Klaim approved dapat diubah menjadi completed.
     */
    public function updateStatus(Request $request, Claim $claim)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed',
        ]);

        DB::transaction(function () use ($claim, $validated) {
            $lockedClaim = Claim::whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            $foodSurplus = FoodSurplus::with('merchant')
                ->whereKey($lockedClaim->food_surplus_id)
                ->firstOrFail();

            abort_unless(
                $foodSurplus->merchant &&
                (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
                403
            );

            if ($lockedClaim->status === 'pending') {
                if (!in_array($validated['status'], ['approved', 'rejected'])) {
                    throw ValidationException::withMessages([
                        'status' => 'Klaim pending hanya dapat disetujui atau ditolak.',
                    ]);
                }
            } elseif (
                $lockedClaim->status === 'approved' &&
                $validated['status'] === 'completed'
            ) {
                // Perubahan status approved menjadi completed diperbolehkan.
            } else {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status klaim tidak diperbolehkan.',
                ]);
            }

            if ($validated['status'] === 'approved') {
                $lockedFood = FoodSurplus::whereKey($lockedClaim->food_surplus_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedFood->status !== 'available' ||
                    $lockedFood->expired_at <= now() ||
                    $lockedFood->quantity < $lockedClaim->quantity
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok makanan tidak mencukupi atau sudah tidak tersedia.',
                    ]);
                }

                $lockedFood->quantity -= $lockedClaim->quantity;

                if ($lockedFood->quantity === 0) {
                    $lockedFood->status = 'claimed';
                }

                $lockedFood->save();
            }

            $lockedClaim->status = $validated['status'];
            $lockedClaim->save();
        });

        return redirect()
            ->route('claims.index')
            ->with('success', 'Status klaim berhasil diperbarui.');
    }
}