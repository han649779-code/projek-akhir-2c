<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    /**
     * Menampilkan seluruh data merchant.
     */
    public function index()
    {
        $merchants = Merchant::with('user')
            ->latest()
            ->get();

        return view('merchants.index', compact('merchants'));
    }

    /**
     * Menampilkan form tambah merchant.
     */
    public function create()
    {
        return view('merchants.create');
    }

    /**
     * Menyimpan merchant baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'merchant_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Merchant::create($validated);

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Merchant berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail merchant.
     */
    public function show(Merchant $merchant)
    {
        return view('merchants.show', compact('merchant'));
    }

    /**
     * Menampilkan form edit merchant.
     */
    public function edit(Merchant $merchant)
    {
        return view('merchants.edit', compact('merchant'));
    }

    /**
     * Memperbarui data merchant.
     */
    public function update(Request $request, Merchant $merchant)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'merchant_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $merchant->update($validated);

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Merchant berhasil diperbarui.');
    }

    /**
     * Menghapus merchant.
     */
    public function destroy(Merchant $merchant)
    {
        $merchant->delete();

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Merchant berhasil dihapus.');
    }
}