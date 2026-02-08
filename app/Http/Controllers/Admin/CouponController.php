<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::all();
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

  public function store(Request $request)
{
    Log::info('Coupon store request started.', $request->all());

    $validated = $request->validate([
        'code' => 'required|unique:coupons,code',
        'discount_amount' => 'required|numeric',
        'discount_type' => 'required|in:fixed,percentage',
        'min_cart_amount' => 'required|numeric',
        'usage_limit' => 'required|integer|min:1',
        'used_count' => 'nullable|integer|min:0',
        'valid_from' => 'nullable|date',
        'valid_until' => 'nullable|date',
        'status' => 'nullable|boolean',
    ]);

    Log::info('Validation passed.', $validated);

    try {
        $coupon = Coupon::create([
            'code' => $request->code,
            'discount_amount' => $request->discount_amount,
            'discount_type' => $request->discount_type,
            'min_cart_amount' => $request->min_cart_amount,
            'usage_limit' => $request->usage_limit ?? 1, // ⚠ you hardcoded earlier
            'used_count' => $request->used_count ?? 0,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'status' => $request->status ?? 1,
        ]);

        Log::info('Coupon created successfully.', $coupon->toArray());

        return redirect()->route('coupons.index')->with('success', 'Coupon Created!');
    } catch (\Exception $e) {
        Log::error('Coupon creation failed.', ['error' => $e->getMessage()]);
        return back()->withErrors(['error' => $e->getMessage()]);
    }
}


    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function show(Coupon $coupon)
    {
        return view('admin.coupons.show', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'discount_amount' => 'required|numeric',
            'discount_type' => 'required|in:fixed,percentage',
            'min_cart_amount' => 'required|numeric',
            'usage_limit' => 'required|integer|min:1',
            'used_count' => 'nullable|integer|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'status' => 'nullable|boolean',
        ]);

        $coupon->update([
            'discount_amount' => $request->discount_amount,
            'discount_type' => $request->discount_type,
            'min_cart_amount' => $request->min_cart_amount,
            'usage_limit' => $request->usage_limit,
            'used_count' => $request->used_count ?? $coupon->used_count,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'status' => $request->status ?? $coupon->status,
        ]);

        return redirect()->route('coupons.index')->with('success', 'Coupon Updated!');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'Coupon Deleted!');
    }
}
