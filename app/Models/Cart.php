<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'coupon_code',       // store applied coupon code
        'discount_amount',   // store discount value applied
    ];

    /**
     * Relationships
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor to get discounted price per cart item
     */
    public function discountedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->product->price * $this->quantity - ($this->discount_amount ?? 0),
        );
    }

    /**
     * Helper to apply a coupon on this cart
     */
    public function applyCoupon(string $code, float $discount, float $finalTotal)
    {
        $this->coupon_code = $code;
        $this->discount_amount = $discount;
        $this->final_total = $finalTotal;
        $this->save();
    }

    /**
     * Helper to remove coupon from cart
     */
    public function removeCoupon()
    {
        $this->coupon_code = null;
        $this->discount_amount = 0;
        $this->final_total = null;
        $this->save();
    }
}
