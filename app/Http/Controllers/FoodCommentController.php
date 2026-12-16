<?php

namespace App\Http\Controllers;

use App\Models\FoodComment;
use App\Models\FoodSurplus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodCommentController extends Controller
{
    public function store(Request $request, FoodSurplus $foodSurplus)
    {
        $data = $request->validate([
            'body' => 'required|string|min:2|max:1000',
        ]);

        FoodComment::create([
            'food_surplus_id' => $foodSurplus->id,
            'user_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(FoodComment $comment)
    {
        $foodSurplus = $comment->foodSurplus;
        $isCommentOwner = (int) $comment->user_id === (int) Auth::id();
        $isMerchantOwner = $foodSurplus && $foodSurplus->merchant
            && (int) $foodSurplus->merchant->user_id === (int) Auth::id();

        abort_unless($isCommentOwner || $isMerchantOwner, 403);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
