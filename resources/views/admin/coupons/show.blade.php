@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h5>Coupon Details</h5>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $coupon->code }}</h5>
                    <p class="card-text">
                        <strong>Discount:</strong> 
                        {{ $coupon->discount_amount }} 
                        ({{ $coupon->discount_type == 'percentage' ? '%' : 'Fixed' }})
                    </p>
                    <p><strong>Minimum Cart Amount:</strong> ₹{{ $coupon->min_cart_amount }}</p>
                    <p><strong>Valid From:</strong> {{ $coupon->valid_from ?? 'N/A' }}</p>
                    <p><strong>Valid Until:</strong> {{ $coupon->valid_until ?? 'N/A' }}</p>
                    <p><strong>Usage Limit:</strong> {{ $coupon->usage_limit }}</p>
                    <p><strong>Used Count:</strong> {{ $coupon->used_count }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge {{ $coupon->status ? 'bg-success' : 'bg-danger' }}">
                            {{ $coupon->status ? 'Active' : 'Expired' }}
                        </span>
                    </p>
                    <a href="{{ route('coupons.index') }}" class="btn btn-secondary">Back to List</a>
                    <a href="{{ route('coupons.edit', $coupon) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this coupon?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
