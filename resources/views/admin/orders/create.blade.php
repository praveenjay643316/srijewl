@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2>Create Order</h2>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="pickup_location" class="form-label">Pickup Location</label>
                <input type="text" name="pickup_location" id="pickup_location" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="pickup_date" class="form-label">Pickup Date</label>
                <input type="date" name="pickup_date" id="pickup_date" class="form-control" required>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const today = new Date();
                    const formattedDate = today.toISOString().split('T')[0]; // Format date as YYYY-MM-DD
                    document.getElementById('pickup_date').setAttribute('min', formattedDate);
                });
            </script>
            <div class="form-group">
                <label for="time_slot">Time Slot:</label>
                <select name="time_slot" class="form-control" required>
                    <option value="">Select a time slot</option>
                    <option value="9am-12pm">9 AM - 12 PM</option>
                    <option value="12pm-3pm">12 PM - 3 PM</option>
                    <option value="3pm-6pm">3 PM - 6 PM</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="payment_mode" class="form-label">Payment Mode</label>
                <select name="payment_mode" id="payment_mode" class="form-select" required>
                    <option value="COD">Cash on Delivery (COD)</option>
                    <option value="Online">Online</option>
                </select>
            </div>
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
                        <tr>
                            <td>
                                <select name="products[0][product_id]" class="form-select" required>
                                    <option value="">Select Product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="products[0][quantity]" class="form-control" min="1"
                                    required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger remove-product">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" id="add-product" class="btn btn-secondary">Add Product</button>
            </div>

            <button type="submit" class="btn btn-primary">Create Order</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let productIndex = 1;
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
