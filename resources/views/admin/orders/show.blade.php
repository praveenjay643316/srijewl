@extends('layouts.admin')

@section('content')
    <div class="container">
        
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
          <div class="d-flex flex-column justify-content-center">
            <h4 class="mb-1">Order Details</h4>
            <p class="mb-0">Orders placed across your store</p>
          </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Order Information</h5>
                <div class="d-flex flex-wrap justify-content-between">
                    <p><strong>Pickup Location:</strong> {{ $order->pickup_location }}</p>
                    <p><strong>Pickup Date:</strong> {{ $order->pickup_date }}</p>
                    <p><strong>Time Slot:</strong> {{ $order->time_slot }}</p>
                    <p><strong>Payment Mode:</strong> {{ $order->payment_mode }}</p>
                    <p><strong>Status:</strong>
                            @if ($order->status == 10)
                                            Order Placed
                                        @elseif ($order->status == 20)
                                            Order Accepted
                                        @elseif ($order->status == 30)
                                            Order Packed
                                        @elseif ($order->status == 40)
                                            Driver Assigned
                                        @elseif ($order->status == 60)
                                            Order Delivered
                                      
                                             @elseif ($order->status == 50)
                                            Order Shipped
                                        @else
                                            Unknown Status
                                        @endif
                    </p>
                    </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Products</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Per Piece Price</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $overallTotal = 0;
                        @endphp
                        @foreach ($order->products as $product)
                            @php
                                $productTotal = $product->price * $product->pivot->quantity;
                                $overallTotal += $productTotal;
                            @endphp
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>₹{{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->pivot->quantity }}</td>
                                <td>₹{{ number_format($productTotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Overall Total:</th>
                            <th>₹{{ number_format($overallTotal, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
    </div>
@endsection
