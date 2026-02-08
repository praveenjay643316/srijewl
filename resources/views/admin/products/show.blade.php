@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card card-default">
        <div class="card-header">
            <h5>Product Details</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Product Name:</strong>
                <p>{{ $product->name }}</p>
            </div>
            <div class="mb-3">
                <strong>Price:</strong>
                <p>₹{{ number_format($product->price, 2) }}</p>
            </div>
            <div class="mb-3">
                <strong>Weight:</strong>
                <p>{{ $product->weight ?? '-' }} kg</p>
            </div>
            <div class="mb-3">
                <strong>Image:</strong>
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-width: 300px;">
                @else
                    <p>No image available</p>
                @endif
            </div>
            <div class="mb-3">
                <strong>Subcategory:</strong>
                <p>{{ $product->subcategory->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Products</a>
        </div>
    </div>
</div>
@endsection
