<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodRating extends Model
{
    protected $fillable = ['food_surplus_id', 'user_id', 'claim_id', 'rating', 'review'];
    public function foodSurplus(): BelongsTo { return $this->belongsTo(FoodSurplus::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function claim(): BelongsTo { return $this->belongsTo(Claim::class); }
}
