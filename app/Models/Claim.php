<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'food_surplus_id',
        'quantity',
        'status',
        'notes',
        'spice_level',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function foodSurplus(): BelongsTo
    {
        return $this->belongsTo(FoodSurplus::class);
    }

    public function merchantRating(): HasOne
    {
        return $this->hasOne(MerchantRating::class);
    }

    public function foodRating(): HasOne
    {
        return $this->hasOne(FoodRating::class);
    }
}