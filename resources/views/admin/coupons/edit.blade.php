@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">Edit Coupon</div>
                <div class="card-body">
                    <form action="{{ route('coupons.update', $coupon) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Coupon Code</label>
                            <input type="text" name="code" class="form-control" value="{{ $coupon->code }}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Discount Amount</label>
                            <input type="number" name="discount_amount" class="form-control" value="{{ $coupon->discount_amount }}" required>
                        </div>
                        <div class="form-group">
                            <label>Discount Type</label>
                            <select name="discount_type" class="form-control" required>
                                <option value="fixed" {{ $coupon->discount_type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                <option value="percentage" {{ $coupon->discount_type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">Update Coupon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
