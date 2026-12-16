<?php

namespace App\Http\Controllers;

use App\Models\FoodSurplus;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FoodSurplusController extends Controller
{
    // Menampilkan semua makanan, pencarian, filter, dan rating.
    public function index(Request $request)
    {
        $query = FoodSurplus::with('merchant')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings');

        if ($request->filled('search')) {
            $query->where('food_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status') && in_array($request->status, ['available', 'claimed', 'expired'])) {
            $query->where('status', $request->status);
        }

        if ($request->sort_expired === 'asc') {
            $query->orderBy('expired_at', 'asc');
        } elseif ($request->sort_expired === 'desc') {
            $query->orderBy('expired_at', 'desc');
        } else {
            $query->latest();
        }

        $foodSurpluses = $query->paginate(10)->withQueryString();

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

    // Menyimpan makanan dan foto.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => 'required|integer|exists:merchants,id',
            'food_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'expired_at' => 'required|date|after:now',
            'status' => 'required|in:available,claimed,expired',
        ]);

        $merchant = Merchant::where('id', $validated['merchant_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $validated['merchant_id'] = $merchant->id;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('food-surpluses', 'public');
        }

        FoodSurplus::create($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil ditambahkan.');
    }

    // Menampilkan detail makanan, rating, dan komentar.
    public function show(FoodSurplus $foodSurplus)
    {
        $foodSurplus->load([
            'merchant',
            'comments.user',
        ]);

        $foodSurplus->loadAvg('ratings', 'rating');
        $foodSurplus->loadCount('ratings');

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

    // Memperbarui makanan dan foto.
    public function update(Request $request, FoodSurplus $foodSurplus)
    {
        abort_unless(
            $foodSurplus->merchant &&
            (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
            403
        );

        $validated = $request->validate([
            'food_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'expired_at' => 'required|date',
            'status' => 'required|in:available,claimed,expired',
        ]);

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('food-surpluses', 'public');

            if ($foodSurplus->image && Storage::disk('public')->exists($foodSurplus->image)) {
                Storage::disk('public')->delete($foodSurplus->image);
            }

            $validated['image'] = $newImagePath;
        }

        $foodSurplus->update($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil diperbarui.');
    }

    // Menghapus makanan dan foto.
    public function destroy(FoodSurplus $foodSurplus)
    {
        abort_unless(
            $foodSurplus->merchant &&
            (int) $foodSurplus->merchant->user_id === (int) Auth::id(),
            403
        );

        if ($foodSurplus->image && Storage::disk('public')->exists($foodSurplus->image)) {
            Storage::disk('public')->delete($foodSurplus->image);
        }

        $foodSurplus->delete();

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil dihapus.');
    }
}