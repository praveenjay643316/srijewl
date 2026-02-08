@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">Create Coupon</div>
                <div class="card-body">
                    <form action="{{ route('coupons.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Coupon Code</label>
                            <input type="text" name="code" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Discount Amount</label>
                            <input type="number" name="discount_amount" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Discount Type</label>
                            <select name="discount_type" class="form-control" required>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Minimum Cart Amount</label>
                            <input type="number" name="min_cart_amount" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" required min="1">
                        </div>

                        <div class="form-group">
                            <label>Used Count</label>
                            <input type="number" name="used_count" class="form-control" value="0" readonly>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Valid From</label>
                            <input type="date" name="valid_from" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Valid Until</label>
                            <input type="date" name="valid_until" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Save Coupon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
