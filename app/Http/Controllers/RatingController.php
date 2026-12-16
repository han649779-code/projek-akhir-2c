<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\MerchantRating;
use App\Models\FoodRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function store(Request $request, Claim $claim)
    {
        abort_unless((int) $claim->user_id === (int) Auth::id(), 403);
        abort_unless($claim->status === 'completed', 422, 'Rating hanya tersedia setelah klaim selesai.');
        $claim->load('foodSurplus.merchant');
        abort_unless($claim->foodSurplus && $claim->foodSurplus->merchant, 422);

        $data = $request->validate([
            'merchant_rating' => 'required|integer|min:1|max:5',
            'merchant_review' => 'nullable|string|max:1000',
            'food_rating' => 'required|integer|min:1|max:5',
            'food_review' => 'nullable|string|max:1000',
        ]);

        if (MerchantRating::where('claim_id', $claim->id)->exists() || FoodRating::where('claim_id', $claim->id)->exists()) {
            return back()->with('error', 'Kamu sudah memberikan rating untuk klaim ini.');
        }

        DB::transaction(function () use ($claim, $data) {
            MerchantRating::create([
                'merchant_id' => $claim->foodSurplus->merchant_id,
                'user_id' => Auth::id(),
                'claim_id' => $claim->id,
                'rating' => $data['merchant_rating'],
                'review' => $data['merchant_review'] ?? null,
            ]);
            FoodRating::create([
                'food_surplus_id' => $claim->food_surplus_id,
                'user_id' => Auth::id(),
                'claim_id' => $claim->id,
                'rating' => $data['food_rating'],
                'review' => $data['food_review'] ?? null,
            ]);
        });

        return back()->with('success', 'Terima kasih! Rating merchant dan makanan berhasil disimpan.');
    }
}
