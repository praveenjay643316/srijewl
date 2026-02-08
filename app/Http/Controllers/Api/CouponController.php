<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Cart;

class CouponController extends Controller
{
  public function applyCoupon(Request $request)
{
    $request->validate([
        'code' => 'required|string',
        'cart_total' => 'required|numeric|min:0',
    ]);

    $coupon = Coupon::where('code', $request->code)->first();

    if (!$coupon) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid coupon code.'
        ], 404);
    }

    // Check expiry
    if ($coupon->isExpired()) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon has expired.'
        ], 400);
    }

    // Check usage limit
    if ($coupon->used_count >= $coupon->usage_limit) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon has reached its usage limit.'
        ], 400);
    }

    // Check min cart amount
    if ($request->cart_total < $coupon->min_cart_amount) {
        return response()->json([
            'success' => false,
            'message' => 'Minimum cart amount not reached to use this coupon.',
            'min_cart_amount' => $coupon->min_cart_amount,
        ], 400);
    }

    // Calculate discount
    $discount = $coupon->discount_type === 'fixed'
        ? $coupon->discount_amount
        : ($request->cart_total * $coupon->discount_amount) / 100;

    $final_total = max(0, $request->cart_total - $discount);

    // Update Cart model for the current user
    Cart::where('user_id', auth()->id())
        ->update([
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
        ]);

    return response()->json([
        'success' => true,
        'message' => 'Coupon applied successfully!',
        'data' => [
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
        ]
    ]);
}


public function removeCoupon(Request $request)
{
    // Reset coupon fields in cart for current user
    Cart::where('user_id', auth()->id())
        ->update([
            'coupon_code' => null,
            'discount_amount' => 0,
        ]);

    return response()->json([
        'success' => true,
        'message' => 'Coupon removed successfully!',
    ]);
}


    public function listCoupons()
    {
        // Fetch only active and non-expired coupons
        $coupons = Coupon::where('status', true)
            ->where(function ($query) {
                $query->whereNull('valid_until')
                      ->orWhere('valid_until', '>=', now());
            })
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Coupons fetched successfully',
            'coupons' => $coupons
        ], 200);
    }
}

