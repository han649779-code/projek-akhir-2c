<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodComment extends Model
{
    protected $fillable = ['food_surplus_id', 'user_id', 'body'];

    public function foodSurplus(): BelongsTo
    {
        return $this->belongsTo(FoodSurplus::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
