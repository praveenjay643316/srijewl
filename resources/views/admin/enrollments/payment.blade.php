@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Add Payment - {{ $enrollment->scheme->title }}</h5>
        <a href="{{ route('enrollments.show', $enrollment->id) }}" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Back
        </a>
    </div>

    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
         {{-- ADD THIS CHECK --}}
    @if($enrollment->status !== 'active')
        <div class="alert alert-warning">
            <i class="bx bx-info-circle"></i> This enrollment is marked as <strong>{{ ucfirst($enrollment->status) }}</strong>. 
            No further payments can be processed.
        </div>
        <a href="{{ route('enrollments.show', $enrollment->id) }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back"></i> Back to Details
        </a>
    @else
    
    

        <!-- Enrollment Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">Enrollment Details</h6>
                        <p class="mb-1"><strong>User:</strong> {{ $enrollment->user->name }}</p>
                        <p class="mb-1"><strong>Scheme Type:</strong> 
                            <span class="badge bg-info">{{ $enrollment->scheme->schemeType->name }}</span>
                        </p>
                        <p class="mb-1"><strong>Metal:</strong> {{ $enrollment->scheme->metal->metal_name }}</p>
                        <p class="mb-1"><strong>Current Price:</strong> ₹{{ number_format($enrollment->scheme->metal->price_per_gram, 2) }}/gram</p>
                        
                        @if($enrollment->scheme->schemeType->code !== 'DIGI_GOLD')
                            <p class="mb-1"><strong>Monthly Amount:</strong> ₹{{ number_format($enrollment->monthly_amount, 2) }}</p>
                        @else
                            <p class="mb-1">
                                <strong>Amount Range:</strong> 
                                ₹{{ number_format($enrollment->scheme->min_amount, 2) }} - 
                                ₹{{ number_format($enrollment->scheme->max_amount, 2) }}
                            </p>
                        @endif
                        
                        <p class="mb-0"><strong>Months Completed:</strong> {{ $enrollment->months_completed }} / {{ $enrollment->scheme->duration_months ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">Payment Summary</h6>
                        @php
                            $totalPaid = $enrollment->payments->where('payment_status', 'Y')->sum('paid_amount');
                            $totalWeight = $enrollment->payments->where('payment_status', 'Y')->sum('gold_weight_added');
                            $totalAmount = $enrollment->payments->where('payment_status', 'Y')->sum('wallet_amount_added');
                        @endphp
                        
                        <p class="mb-1"><strong>Total Paid:</strong> ₹{{ number_format($totalPaid, 2) }}</p>
                        
                        @if($enrollment->scheme->schemeType->behavior === 'weight_conversion')
                            <p class="mb-1"><strong>Total Gold Accumulated:</strong> {{ number_format($totalWeight, 4) }} g</p>
                        @else
                            <p class="mb-1"><strong>Wallet Balance:</strong> ₹{{ number_format($totalAmount, 2) }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <form action="{{ route('enrollments.payment.process', $enrollment->id) }}" method="POST">
            @csrf

            <div class="row">
                <!-- Payment Amount (Only for DIGI_GOLD) -->
                @if($enrollment->scheme->schemeType->code === 'DIGI_GOLD')
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" 
                                   step="0.01" 
                                   name="payment_amount" 
                                   class="form-control @error('payment_amount') is-invalid @enderror" 
                                   value="{{ old('payment_amount') }}"
                                   min="{{ $enrollment->scheme->min_amount }}"
                                   max="{{ $enrollment->scheme->max_amount }}"
                                   required>
                        </div>
                        <small class="text-muted">
                            Min: ₹{{ number_format($enrollment->scheme->min_amount, 2) }}, 
                            Max: ₹{{ number_format($enrollment->scheme->max_amount, 2) }}
                        </small>
                        @error('payment_amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                @else
                    <!-- Show fixed amount for non-DIGI_GOLD -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="text" 
                                   class="form-control" 
                                   value="{{ number_format($enrollment->monthly_amount, 2) }}"
                                   readonly>
                        </div>
                        <small class="text-muted">Fixed monthly amount</small>
                    </div>
                @endif

                <!-- Payment Method -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        <option value="">Select Payment Method</option>
                        <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Cheque" {{ old('payment_method') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                        <option value="Online" {{ old('payment_method') == 'Online' ? 'selected' : '' }}>Online Transfer</option>
                        <option value="UPI" {{ old('payment_method') == 'UPI' ? 'selected' : '' }}>UPI</option>
                        <option value="Card" {{ old('payment_method') == 'Card' ? 'selected' : '' }}>Card</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Transaction ID -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Transaction ID / Reference Number</label>
                    <input type="text" 
                           name="transaction_id" 
                           class="form-control @error('transaction_id') is-invalid @enderror" 
                           value="{{ old('transaction_id') }}"
                           placeholder="e.g., UTR, Cheque No, Receipt No">
                    <small class="text-muted">Optional - for record keeping</small>
                    @error('transaction_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Expected Values Preview -->
            <div class="alert alert-info mt-3">
                <h6 class="alert-heading">
                    <i class="bx bx-info-circle"></i> Payment Preview
                </h6>
                <div id="payment-preview">
                    @if($enrollment->scheme->schemeType->code === 'DIGI_GOLD')
                        <p class="mb-0"><em>Enter an amount to see the preview</em></p>
                    @else
                        @php
                            $amount = $enrollment->monthly_amount;
                            $metalPrice = $enrollment->scheme->metal->price_per_gram;
                        @endphp
                        
                        @if($enrollment->scheme->schemeType->behavior === 'weight_conversion')
                            <p class="mb-0">
                                <strong>Gold to be added:</strong> {{ number_format($amount / $metalPrice, 4) }} grams
                                <br>
                                <small class="text-muted">Calculated at current price: ₹{{ number_format($metalPrice, 2) }}/gram</small>
                            </p>
                        @else
                            <p class="mb-0">
                                <strong>Amount to be added to wallet:</strong> ₹{{ number_format($amount, 2) }}
                            </p>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('enrollments.show', $enrollment->id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-check"></i> Process Payment
                </button>
           </div>
        </form>
    @endif {{-- End of active check --}}
</div>
</div>

@if($enrollment->scheme->schemeType->code === 'DIGI_GOLD')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.querySelector('input[name="payment_amount"]');
    const previewDiv = document.getElementById('payment-preview');
    const metalPrice = {{ $enrollment->scheme->metal->price_per_gram }};
    const isWeightBased = {{ $enrollment->scheme->schemeType->behavior === 'weight_conversion' ? 'true' : 'false' }};
    
    amountInput.addEventListener('input', function() {
        const amount = parseFloat(this.value) || 0;
        
        if (amount > 0) {
            if (isWeightBased) {
                const goldWeight = amount / metalPrice;
                previewDiv.innerHTML = `
                    <p class="mb-0">
                        <strong>Gold to be added:</strong> ${goldWeight.toFixed(4)} grams
                        <br>
                        <small class="text-muted">Calculated at current price: ₹${metalPrice.toFixed(2)}/gram</small>
                    </p>
                `;
            } else {
                previewDiv.innerHTML = `
                    <p class="mb-0">
                        <strong>Amount to be added to wallet:</strong> ₹${amount.toFixed(2)}
                    </p>
                `;
            }
        } else {
            previewDiv.innerHTML = '<p class="mb-0"><em>Enter an amount to see the preview</em></p>';
        }
    });
});
</script>
@endif
@endsection