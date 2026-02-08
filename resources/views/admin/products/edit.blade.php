@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card card-default">
        <div class="card-header">
            <h5>Edit Product</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Product Name --}}
                <div class="col">
                    <div class="form-group">
                        <label for="name">Product Name:</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $product->name) }}"
                            required>
                    </div>
                </div>

                {{-- Price --}}
                <div class="col">
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            step="0.01"
                            value="{{ old('price', $product->price) }}"
                            required>
                    </div>
                </div>

                {{-- Weight --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="weight">Weight (g):</label>
                        <input
                            type="number"
                            name="weight"
                            class="form-control"
                            step="0.01"
                            value="{{ old('weight', $product->weight) }}"
                            placeholder="Enter weight">
                    </div>
                </div>

                {{-- Image --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Image:</label>
                        @if ($product->image)
                            <div class="mb-2">
                                <img src="{{ asset($product->image) }}" alt="Product Image" width="100">
                            </div>
                        @endif
                        <input
                            type="file"
                            name="image"
                            class="form-control">
                        <small class="text-muted">Leave blank to keep the current image.</small>
                    </div>
                </div>

                {{-- Subcategory --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="subcategory_id">Subcategory:</label>
                        <select
                            name="subcategory_id"
                            class="form-control"
                            required>
                            @foreach ($subcategories as $subcategory)
                                <option
                                    value="{{ $subcategory->id }}"
                                    {{ $product->subcategory_id == $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Type --}}
                

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Update Product</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
