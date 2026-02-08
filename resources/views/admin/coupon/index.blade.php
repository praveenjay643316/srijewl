@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Coupons</h2>
            <a href="{{ route('coupons.create') }}" class="btn btn-primary mb-3">Add Coupon</a>
            <div class="row">
                @foreach($coupons as $coupon)
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $coupon->code }}</h5>
                                <p class="card-text">
                                    Discount: {{ $coupon->discount_amount }} 
                                    ({{ $coupon->discount_type == 'percentage' ? '%' : 'Fixed' }})
                                </p>
                                <p>Minimum Cart: ₹{{ $coupon->min_cart_amount }}</p>
                                <p>Valid: {{ $coupon->valid_from }} - {{ $coupon->valid_until }}</p>
                                <p>Status: 
                                    <span class="badge {{ $coupon->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $coupon->status ? 'Active' : 'Expired' }}
                                    </span>
                                </p>
                                <a href="{{ route('coupons.show', $coupon) }}" class="btn btn-info">View</a>
                                <a href="{{ route('coupons.edit', $coupon) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this coupon?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
