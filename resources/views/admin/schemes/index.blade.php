@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Schemes Management</h5>
        <a href="{{ route('schemes.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Create Scheme
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bx bx-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Metal</th>
                        <th>Amount Range</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schemes as $scheme)
                        <tr>
                            <td>{{ $scheme->id }}</td>
                            <td>
                                <strong>{{ $scheme->title }}</strong>
                                @if($scheme->description)
                                    <br><small class="text-muted">{{ Str::limit($scheme->description, 40) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $scheme->schemeType->name ?? 'N/A' }}
                                </span>
                                <br><small class="text-muted">{{ $scheme->schemeType->code ?? '' }}</small>
                            </td>
                            <td>
                                <strong>{{ $scheme->metal->metal_name ?? 'N/A' }}</strong>
                                @if($scheme->gold_rate_freeze)
                                    <br><small>₹{{ number_format($scheme->gold_rate_freeze, 2) }}</small>
                                @endif
                            </td>
                            <td>
                                ₹{{ number_format($scheme->min_amount, 0) }} - 
                                ₹{{ number_format($scheme->max_amount, 0) }}
                            </td>
                            <td>
                                @if($scheme->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('schemes.edit', $scheme->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>

                                    <form action="{{ route('schemes.destroy', $scheme->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this scheme?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No schemes found. <a href="{{ route('schemes.create') }}">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $schemes->links() }}
        </div>
    </div>
</div>
@endsection