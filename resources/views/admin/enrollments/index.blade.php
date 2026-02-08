@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Scheme Enrollments</h5>
       
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User Details</th>
                        <th>Scheme</th>
                        <th>Monthly Amount</th>
                        <th>Accumulated</th>
                        <th>Progress</th>
                        <th>Dates</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                    
                        @php
                             $isWeightBased = optional($enrollment->scheme?->schemeType)->behavior === 'weight_conversion';
                            $totalPaid = $enrollment->payments->where('payment_status', 'Y')->sum('paid_amount');
                            $totalWeight = $enrollment->payments->where('payment_status', 'Y')->sum('gold_weight_added');
                            $totalAmount = $enrollment->payments->where('payment_status', 'Y')->sum('wallet_amount_added');
                        @endphp
                        <tr>
                            <td>{{ ($enrollments->currentPage() - 1) * $enrollments->perPage() + $loop->iteration }}</td>
                            
                            {{-- User Details --}}
                            <td>
                                <div>
                                    <strong>{{ $enrollment->user->name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bx bx-envelope"></i> {{ $enrollment->user->email ?? 'N/A' }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bx bx-phone"></i> {{ $enrollment->user->phone ?? 'N/A' }}
                                    </small>
                                </div>
                            </td>

                            {{-- Scheme Details --}}
                            <td>
                                <strong>{{ $enrollment->scheme->title ?? 'N/A' }}</strong>
                                <br>
                                <span class="badge bg-info">
                                    {{ $enrollment->scheme->schemeType->name ?? 'N/A' }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    <i class="bx bx-coin"></i> {{ $enrollment->scheme->metal->metal_name ?? 'N/A' }}
                                </small>
                            </td>

                            {{-- Monthly Amount --}}
                            <td>
                                <strong>₹{{ number_format($enrollment->monthly_amount, 2) }}</strong>
                            </td>

                            {{-- Accumulated (Weight or Amount) --}}
                            <td>
                                @if($totalPaid > 0)
                                    <div class="mb-1">
                                        <small class="text-muted">Paid:</small>
                                        <strong class="text-primary">₹{{ number_format($totalPaid, 2) }}</strong>
                                    </div>
                                    
                                    @if($isWeightBased)
                                        {{-- Show Weight for Weight-Based --}}
                                        <div>
                                            <small class="text-muted">Gold:</small>
                                            <strong class="text-success">
                                                {{ number_format($totalWeight, 4) }} g
                                            </strong>
                                        </div>
                                        
                                    @else
                                        {{-- Show Amount for Value-Based / Digi Gold --}}
                                        <div>
                                            <small class="text-muted">Wallet:</small>
                                            <strong class="text-success">
                                                ₹{{ number_format($totalAmount, 2) }}
                                            </strong>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">No payments yet</span>
                                @endif
                            </td>

                            {{-- Progress --}}
                            <td>
                                <div>
                                    <strong>{{ $enrollment->months_completed }}</strong> 
                                    / 
                                    {{ $enrollment->scheme->duration_months ?? 'N/A' }} months
                                </div>
                                <div class="progress mt-1" style="height: 8px;">
                                    @php
                                        $totalMonths = $enrollment->scheme->duration_months ?? 12;
                                        $progress = ($enrollment->months_completed / $totalMonths) * 100;
                                    @endphp
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ min($progress, 100) }}%">
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ number_format(min($progress, 100), 0) }}% Complete
                                </small>
                            </td>

                            {{-- Dates --}}
                            <td>
                                <small>
                                    <strong>Enrolled:</strong> 
                                    {{ $enrollment->enrollment_date?->format('d M Y') }}
                                    <br>
                                    <strong>Maturity:</strong> 
                                    {{ $enrollment->maturity_date?->format('d M Y') }}
                                </small>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($enrollment->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($enrollment->status === 'completed')
                                    <span class="badge bg-primary">Completed</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                           
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('enrollments.show', $enrollment->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="View Details">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    
                                    @if($enrollment->status === 'active')
                                        <a href="{{ route('enrollments.payment', $enrollment->id) }}" 
                                           class="btn btn-sm btn-success" 
                                           title="Add Payment">
                                            <i class="bx bx-plus"></i>
                                        </a>
                                    @endif
 
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No enrollments found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $enrollments->links() }}
        </div>
    </div>
</div>
@endsection