@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Scheme</h5>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('schemes.update', $scheme->id) }}">
            @csrf 
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                       value="{{ old('title', $scheme->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Scheme Type <span class="text-danger">*</span></label>
                <select name="scheme_type_id" class="form-select @error('scheme_type_id') is-invalid @enderror" required>
                    <option value="">-- Select Scheme Type --</option>
                    @foreach($schemeTypes as $type)
                        <option value="{{ $type->id }}" 
                                {{ old('scheme_type_id', $scheme->scheme_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('scheme_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Metal <span class="text-danger">*</span></label>
                <select name="metal_id" id="metal_id" class="form-select @error('metal_id') is-invalid @enderror" required>
                    <option value="">-- Select Metal --</option>
                    @foreach($metals as $metal)
                        <option value="{{ $metal->id }}" 
                                data-price="{{ $metal->price_per_gram }}"
                                data-unit="{{ $metal->unit }}"
                                {{ old('metal_id', $scheme->metal_id) == $metal->id ? 'selected' : '' }}>
                            {{ $metal->metal_name }} (₹{{ $metal->price_per_gram }}/{{ $metal->unit }})
                        </option>
                    @endforeach
                </select>
                @error('metal_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">
                    Current frozen rate: ₹{{ $scheme->gold_rate_freeze ?? 'N/A' }}
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                          rows="3">{{ old('description', $scheme->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Min Amount</label>
                    <input type="number" step="0.01" name="min_amount" 
                           class="form-control @error('min_amount') is-invalid @enderror" 
                           value="{{ old('min_amount', $scheme->min_amount) }}">
                    @error('min_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Max Amount</label>
                    <input type="number" step="0.01" name="max_amount" 
                           class="form-control @error('max_amount') is-invalid @enderror" 
                           value="{{ old('max_amount', $scheme->max_amount) }}">
                    @error('max_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Duration (months)</label>
                <input type="number" name="duration_months" 
                       class="form-control @error('duration_months') is-invalid @enderror" 
                       value="{{ old('duration_months', $scheme->duration_months) }}">
                @error('duration_months')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bonus Percentage (%)</label>
                    <input type="number" step="0.01" name="bonus_percentage" 
                           class="form-control @error('bonus_percentage') is-invalid @enderror" 
                           value="{{ old('bonus_percentage', $scheme->bonus_percentage) }}" max="100">
                    @error('bonus_percentage')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Metal Rate (if changed)</label>
                    <input type="text" id="gold_rate_freeze_display" class="form-control" readonly>
                    <small class="text-muted">New rate will be saved if metal is changed</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ old('is_active', $scheme->is_active) ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !old('is_active', $scheme->is_active) ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save"></i> Update Scheme
                </button>
                <a href="{{ route('schemes.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const metalSelect = document.getElementById('metal_id');
    const rateDisplay = document.getElementById('gold_rate_freeze_display');
    
    metalSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const price = selectedOption.getAttribute('data-price');
            const unit = selectedOption.getAttribute('data-unit');
            rateDisplay.value = `₹ ${price} / ${unit}`;
        } else {
            rateDisplay.value = '';
        }
    });
    
    if (metalSelect.value) {
        metalSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection