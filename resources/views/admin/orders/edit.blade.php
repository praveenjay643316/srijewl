@extends('layouts.admin')

@section('content')
    <div class="container">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
          <div class="d-flex flex-column justify-content-center">
            <h4 class="mb-1">Edit Order</h4>
            <p class="mb-0">Orders placed across your store</p>
          </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <!-- Pickup Location -->
            <div class="mb-3">
                <label for="pickup_location" class="form-label">Pickup Location</label>
                <input type="text" name="pickup_location" id="pickup_location"
                       class="form-control" value="{{ old('pickup_location', $order->pickup_location) }}" required>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Pickup Date -->
            <div class="mb-3">
                <label for="pickup_date" class="form-label">Pickup Date</label>
                <input type="date" name="pickup_date" id="pickup_date"
                       class="form-control" value="{{ old('pickup_date', $order->pickup_date) }}" required>
            </div>
        </div> 
    </div>    

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const today = new Date();
                    const formattedDate = today.toISOString().split('T')[0];
                    document.getElementById('pickup_date').setAttribute('min', formattedDate);
                });
            </script>


    <div class="row">
        <div class="col-md-6">
            <!-- Time Slot -->
            <div class="form-group">
                <label for="time_slot">Time Slot</label>
                <select name="time_slot" class="form-control" required>
                    <option value="">Select a time slot</option>
                    <option value="9am-12pm" {{ old('time_slot', $order->time_slot) == '9am-12pm' ? 'selected' : '' }}>9 AM - 12 PM</option>
                    <option value="12pm-3pm" {{ old('time_slot', $order->time_slot) == '12pm-3pm' ? 'selected' : '' }}>12 PM - 3 PM</option>
                    <option value="3pm-6pm" {{ old('time_slot', $order->time_slot) == '3pm-6pm' ? 'selected' : '' }}>3 PM - 6 PM</option>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <!-- Payment Mode -->
            <div class="mb-3">
                <label for="payment_mode" class="form-label">Payment Mode</label>
                <select name="payment_mode" id="payment_mode" class="form-select" required>
                    <option value="COD" {{ old('payment_mode', $order->payment_mode) == 'COD' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                    <option value="Online" {{ old('payment_mode', $order->payment_mode) == 'Online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
        </div>    
    </div>        

            <!-- Products -->
            <div class="mb-3">
                <label class="form-label">Products</label>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="products-table">
                        @foreach ($order->products as $index => $product)
                            <tr>
                                <td>
                                    <select name="products[{{ $index }}][product_id]" class="form-select" required>
                                        <option value="">Select Product</option>
                                        @foreach ($products as $productOption)
                                            <option value="{{ $productOption->id }}" {{ $productOption->id == $product->pivot->product_id ? 'selected' : '' }}>
                                                {{ $productOption->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="products[{{ $index }}][quantity]"
                                           class="form-control" min="1" value="{{ $product->pivot->quantity }}" required>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-product"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" id="add-product" class="btn btn-secondary mt-2">Add Product</button>
            </div>

            <button type="submit" class="btn btn-primary">Update Order</button>
        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let productIndex = {{ $order->products->count() }};
            document.getElementById('add-product').addEventListener('click', function() {
                const table = document.getElementById('products-table');
                const row = `
                <tr>
                    <td>
                        <select name="products[${productIndex}][product_id]" class="form-select" required>
                            <option value="">Select Product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="products[${productIndex}][quantity]" class="form-control" min="1" required>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger remove-product">Remove</button>
                    </td>
                </tr>
            `;
                table.insertAdjacentHTML('beforeend', row);
                productIndex++;
            });

            document.getElementById('products-table').addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-product')) {
                    event.target.closest('tr').remove();
                }
            });
        });
    </script>
@endsection
