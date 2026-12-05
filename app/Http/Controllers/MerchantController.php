<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MerchantController extends Controller
{
    public function index()
    {
        $merchants = Merchant::latest()->get();

        return view('merchants.index', compact('merchants'));
    }

    public function create()
    {
        return view('merchants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|alpha_dash|unique:merchants,username',
            'merchant_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Hubungkan toko dengan akun yang sedang login.
        $validated['user_id'] = Auth::id();

        Merchant::create($validated);

        return redirect()->route('merchants.index')
            ->with('success', 'Toko berhasil dibuat!');
    }

    public function show(Merchant $merchant)
    {
        return view('merchants.show', compact('merchant'));
    }

    public function edit(Merchant $merchant)
    {
        // Hanya pemilik toko yang boleh mengedit.
        abort_unless((int) $merchant->user_id === (int) Auth::id(), 403);

        return view('merchants.edit', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        // Pastikan toko milik akun yang sedang login.
        abort_unless((int) $merchant->user_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('merchants', 'username')->ignore($merchant->id),
            ],
            'merchant_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $merchant->update($validated);

        return redirect()->route('merchants.index')
            ->with('success', 'Merchant berhasil diperbarui.');
    }

    public function destroy(Merchant $merchant)
    {
        // Hanya pemilik toko yang boleh menghapus.
        abort_unless((int) $merchant->user_id === (int) Auth::id(), 403);

        $merchant->delete();

        return redirect()->route('merchants.index')
            ->with('success', 'Merchant berhasil dihapus.');
    }
}