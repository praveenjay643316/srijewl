@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Enrollment Details - #{{ $enrollment->id }}</h5>
        <div>
            @if($enrollment->status === 'active')
                <a href="{{ route('enrollments.payment', $enrollment->id) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-plus"></i> Add Payment
                </a>
            @endif
            <a href="{{ route('enrollments.index') }}" class="btn btn-secondary btn-sm">
                <i class="bx bx-arrow-back"></i> Back
            </a>
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- User & Scheme Info -->
        <div class="row mb-4">
            <!-- User Details -->
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bx bx-user"></i> Customer Information
                        </h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="40%"><strong>Name:</strong></td>
                                <td>{{ $enrollment->name ?? $enrollment->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $enrollment->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td>{{ $enrollment->phone ?? $enrollment->user->phone }}</td>
                            </tr>
                            @if($enrollment->relationship_name)
                            <tr>
                                <td><strong>Relationship:</strong></td>
                                <td>{{ $enrollment->relationship_name }}</td>
                            </tr>
                            @endif
                            @if($enrollment->address)
                            <tr>
                                <td><strong>Address:</strong></td>
                                <td>{{ $enrollment->address }}</td>
                            </tr>
                            @endif
                            @if($enrollment->date_of_birth)
                            <tr>
                                <td><strong>Date of Birth:</strong></td>
                                <td>{{ \Carbon\Carbon::parse($enrollment->date_of_birth)->format('d M Y') }}</td>
                            </tr>
                            @endif
                            @if($enrollment->date_of_anniversary)
                            <tr>
                                <td><strong>Anniversary:</strong></td>
                                <td>{{ \Carbon\Carbon::parse($enrollment->date_of_anniversary)->format('d M Y') }}</td>
                            </tr>
                            @endif
                            @if($enrollment->aadhar_number)
                            <tr>
                                <td><strong>Aadhar:</strong></td>
                                <td>{{ $enrollment->aadhar_number }}</td>
                            </tr>
                            @endif
                            @if($enrollment->pan_number)
                            <tr>
                                <td><strong>PAN:</strong></td>
                                <td>{{ $enrollment->pan_number }}</td>
                            </tr>
                            @endif
                            @if($enrollment->referral_number)
                            <tr>
                                <td><strong>Referral:</strong></td>
                                <td>{{ $enrollment->referral_number }}</td>
                            </tr>
                            @endif
                        </table>

                        @if($enrollment->gas_bill_photo || $enrollment->live_photo)
                            <hr>
                            <h6 class="mt-3">Documents</h6>
                            <div class="d-flex gap-2">
                                @if($enrollment->gas_bill_photo)
                                    <a href="{{ url($enrollment->gas_bill_photo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-file"></i> Gas Bill
                                    </a>
                                @endif
                                @if($enrollment->live_photo)
                                    <a href="{{ url($enrollment->live_photo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-image"></i> Live Photo
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Scheme Details -->
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bx bx-package"></i> Scheme Details
                        </h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="40%"><strong>Scheme:</strong></td>
                                <td>{{ $enrollment->scheme->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>Type:</strong></td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $enrollment->scheme->schemeType->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Metal:</strong></td>
                                <td>{{ $enrollment->scheme->metal->metal_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Current Price:</strong></td>
                                <td>₹{{ number_format($enrollment->scheme->metal->price_per_gram, 2) }}/gram</td>
                            </tr>
                            @if($enrollment->monthly_amount)
                            <tr>
                                <td><strong>Monthly Amount:</strong></td>
                                <td><strong>₹{{ number_format($enrollment->monthly_amount, 2) }}</strong></td>
                            </tr>
                            @endif
                            <tr>
                                <td><strong>Duration:</strong></td>
                                <td>{{ $enrollment->scheme->duration_months ?? 'Flexible' }} months</td>
                            </tr>
                            <tr>
                                <td><strong>Enrolled On:</strong></td>
                                <td>{{ $enrollment->enrollment_date->format('d M Y') }}</td>
                            </tr>
                            @if($enrollment->maturity_date)
                            <tr>
                                <td><strong>Maturity Date:</strong></td>
                                <td>{{ $enrollment->maturity_date->format('d M Y') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    @if($enrollment->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($enrollment->status === 'completed')
                                        <span class="badge bg-primary">Completed</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Summary -->
        @php
            $isWeightBased = optional($enrollment->scheme?->schemeType)->behavior === 'weight_conversion';
            $totalPaid = $enrollment->payments->where('payment_status', 'Y')->sum('paid_amount');
            $totalWeight = $enrollment->payments->where('payment_status', 'Y')->sum('gold_weight_added');
            $totalAmount = $enrollment->payments->where('payment_status', 'Y')->sum('wallet_amount_added');
            $totalMonths = $enrollment->scheme->duration_months ?? 12;
            $progress = ($enrollment->months_completed / $totalMonths) * 100;
        @endphp

        <div class="card text-bg-success text-white mb-4">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h3 class="mb-1">{{ $enrollment->months_completed }}</h3>
                        <small>Months Completed</small>
                    </div>
                    <div class="col-md-3">
                        <h3 class="mb-1">₹{{ number_format($totalPaid, 2) }}</h3>
                        <small>Total Paid</small>
                    </div>
                    <div class="col-md-3">
                        @if($isWeightBased)
                            <h3 class="mb-1">{{ number_format($totalWeight, 4) }} g</h3>
                            <small>Gold Accumulated</small>
                        @else
                            <h3 class="mb-1">₹{{ number_format($totalAmount, 2) }}</h3>
                            <small>Wallet Balance</small>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <h3 class="mb-1">{{ number_format(min($progress, 100), 0) }}%</h3>
                        <small>Progress</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <h5 class="mb-3">
            <i class="bx bx-history"></i> Payment History
        </h5>

        @if($enrollment->payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Payment Date</th>
                            <th>Month</th>
                            <th>Amount Paid</th>
                            <th>Metal Price</th>
                            @if($isWeightBased)
                                <th>Gold Added (g)</th>
                            @else
                                <th>Wallet Credit</th>
                            @endif
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollment->payments as $payment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($payment->payment_month)->format('M Y') }}</td>
                                <td><strong>₹{{ number_format($payment->paid_amount, 2) }}</strong></td>
                                <td>₹{{ number_format($payment->gold_price_per_gram, 2) }}</td>
                                @if($isWeightBased)
                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($payment->gold_weight_added, 4) }}
                                        </strong>
                                    </td>
                                @else
                                    <td>
                                        <strong class="text-success">
                                            ₹{{ number_format($payment->wallet_amount_added, 2) }}
                                        </strong>
                                    </td>
                                @endif
                                <td>
                                    <span class="badge bg-secondary">{{ $payment->payment_method }}</span>
                                </td>
                                <td>
                                    <small>{{ $payment->transaction_id ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($payment->payment_status === 'Y')
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Totals:</th>
                            <th>₹{{ number_format($totalPaid, 2) }}</th>
                            <th>-</th>
                            @if($isWeightBased)
                                <th>{{ number_format($totalWeight, 4) }} g</th>
                            @else
                                <th>₹{{ number_format($totalAmount, 2) }}</th>
                            @endif
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bx bx-info-circle"></i> No payments recorded yet.
                @if($enrollment->status === 'active')
                    <a href="{{ route('enrollments.payment', $enrollment->id) }}" class="alert-link">Add the first payment</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection