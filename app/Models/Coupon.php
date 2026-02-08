<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'discount_amount', 'discount_type', 'min_cart_amount',
        'usage_limit', 'used_count', 'valid_from', 'valid_until', 'status'
    ];

    public function isExpired()
    {
        return $this->valid_until && now()->greaterThan($this->valid_until);
    }

    public function isUsable()
    {
        return !$this->isExpired() && $this->used_count < $this->usage_limit && $this->status;
    }
}

