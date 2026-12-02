<?php

namespace App\Http\Controllers;

use App\Models\FoodSurplus;
use App\Models\Merchant;
use Illuminate\Http\Request;

class FoodSurplusController extends Controller
{
    /**
     * Menampilkan semua data food surplus.
     */
    public function index()
    {
        $foodSurpluses = FoodSurplus::with('merchant')
            ->latest()
            ->paginate(10);

        return view('merchants.food_surpluses.index', compact('foodSurpluses'));
    }

    /**
     * Menampilkan form tambah food surplus.
     */
    public function create()
    {
        $merchants = Merchant::all();

        return view('merchants.food_surpluses.create', compact('merchants'));
    }

    /**
     * Menyimpan data food surplus.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
            'food_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'expired_at' => 'required|date|after:now',
            'status' => 'required|in:available,claimed,expired',
        ]);

        FoodSurplus::create($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail food surplus.
     */
    public function show(FoodSurplus $foodSurplus)
    {
        $foodSurplus->load('merchant');

        return view('merchants.food_surpluses.show', compact('foodSurplus'));
    }

    /**
     * Menampilkan form edit food surplus.
     */
    public function edit(FoodSurplus $foodSurplus)
    {
        $merchants = Merchant::all();

        return view('merchants.food_surpluses.edit', compact('foodSurplus', 'merchants'));
    }

    /**
     * Mengupdate data food surplus.
     */
    public function update(Request $request, FoodSurplus $foodSurplus)
    {
        $validated = $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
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

    /**
     * Menghapus data food surplus.
     */
    public function destroy(FoodSurplus $foodSurplus)
    {
        $foodSurplus->delete();

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Food surplus berhasil dihapus.');
    }
}