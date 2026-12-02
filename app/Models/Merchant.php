<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Merchant extends Model
{
    protected $fillable = [
        'user_id',
        'merchant_name',
        'address',
        'phone',
        'description',
        'status',
    ];

    /**
     * Relasi merchant dengan user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}