@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Enrollment</h5>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('enrollments.update', $enrollment->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Membership *</label>
                <select name="membership_id" class="form-select" required>
                    @foreach($memberships as $m)
                        <option value="{{ $m->id }}"
                            {{ $m->id == $enrollment->membership_id ? 'selected' : '' }}>
                            {{ $m->name }} - {{ $m->phone }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Scheme *</label>
                <select name="scheme_id" class="form-select" required>
                    @foreach($schemes as $scheme)
                        <option value="{{ $scheme->id }}"
                            {{ $scheme->id == $enrollment->scheme_id ? 'selected' : '' }}>
                            {{ $scheme->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ $enrollment->start_date }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Monthly Amount</label>
                <input type="number" step="0.01" name="monthly_amount"
                       value="{{ $enrollment->monthly_amount }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Monthly Weight</label>
                <input type="number" step="0.001" name="monthly_weight"
                       value="{{ $enrollment->monthly_weight }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Months Completed</label>
                <input type="number" name="months_completed" value="{{ $enrollment->months_completed }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $enrollment->is_active ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$enrollment->is_active ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Back</a>
        </form>

    </div>
</div>
@endsection
