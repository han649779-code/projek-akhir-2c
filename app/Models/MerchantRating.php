<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantRating extends Model
{
    protected $fillable = ['merchant_id', 'user_id', 'claim_id', 'rating', 'review'];
    public function merchant(): BelongsTo { return $this->belongsTo(Merchant::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function claim(): BelongsTo { return $this->belongsTo(Claim::class); }
}
