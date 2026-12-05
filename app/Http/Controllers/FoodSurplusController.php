<?php

namespace App\Http\Controllers;

use App\Models\FoodSurplus;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodSurplusController extends Controller
{
    // Menampilkan semua makanan untuk semua pengguna.
    public function index()
    {
        $foodSurpluses = FoodSurplus::with('merchant')
            ->latest()
            ->paginate(10);

        return view('merchants.food_surpluses.index', compact('foodSurpluses'));
    }

    // Form tambah makanan.
    public function create()
    {
        $merchants = Merchant::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        if ($merchants->isEmpty()) {
            return redirect()
                ->route('merchants.create')
                ->with('error', 'Buat toko aktif terlebih dahulu sebelum menambahkan makanan.');
        }

        return view('merchants.food_surpluses.create', compact('merchants'));
    }

    // Menyimpan makanan.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => 'required|integer|exists:merchants,id',
            'food_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'expired_at' => 'required|date|after:now',
            'status' => 'required|in:available,claimed,expired',
        ]);

        // Pastikan toko benar-benar milik pengguna login.
        $merchant = Merchant::where('id', $validated['merchant_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $validated['merchant_id'] = $merchant->id;

        FoodSurplus::create($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil ditambahkan.');
    }

    // Menampilkan detail makanan.
    public function show(FoodSurplus $foodSurplus)
    {
        $foodSurplus->load('merchant');

        return view('merchants.food_surpluses.show', compact('foodSurplus'));
    }

    // Form edit makanan.
    public function edit(FoodSurplus $foodSurplus)
    {
        abort_unless(
            $foodSurplus->merchant &&
            (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
            403
        );

        $foodSurplus->load('merchant');

        return view('merchants.food_surpluses.edit', compact('foodSurplus'));
    }

    // Memperbarui makanan.
    public function update(Request $request, FoodSurplus $foodSurplus)
    {
        abort_unless(
            $foodSurplus->merchant &&
            (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
            403
        );

        $validated = $request->validate([
            'food_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'expired_at' => 'required|date',
            'status' => 'required|in:available,claimed,expired',
        ]);

        $foodSurplus->update($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil diperbarui.');
    }

    // Menghapus makanan.
    public function destroy(FoodSurplus $foodSurplus)
    {
        abort_unless(
            $foodSurplus->merchant &&
            (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
            403
        );

        $foodSurplus->delete();

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil dihapus.');
    }
}