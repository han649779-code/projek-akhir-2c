<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodSurplus extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'food_name',
        'image',
        'description',
        'quantity',
        'expired_at',
        'status',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'quantity' => 'integer',
    ];

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(FoodRating::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(FoodComment::class);
    }
}