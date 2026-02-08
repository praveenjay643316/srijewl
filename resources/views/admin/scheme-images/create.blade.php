@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Upload New Scheme Image</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('scheme-images.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Select Scheme --}}
                    <div class="mb-3">
                        <label for="scheme_id" class="form-label">
                            Select Scheme <span class="text-danger">*</span>
                        </label>
                        <select 
                            class="form-select @error('scheme_id') is-invalid @enderror" 
                            id="scheme_id" 
                            name="scheme_id" 
                            required
                        >
                            <option value="">-- Select Scheme --</option>
                            @foreach($schemes as $scheme)
                                <option value="{{ $scheme->id }}" {{ old('scheme_id') == $scheme->id ? 'selected' : '' }}>
                                    {{ $scheme->title }} 
                                    ({{ $scheme->schemeType->name ?? 'N/A' }} - {{ $scheme->metal->metal_name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('scheme_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Choose which scheme this image belongs to
                        </small>
                    </div>

                    {{-- Scheme Image --}}
                    <div class="mb-3">
                        <label for="scheme_image" class="form-label">
                            Scheme Image <span class="text-danger">*</span>
                        </label>
                        <input
                            type="file"
                            class="form-control @error('scheme_image') is-invalid @enderror"
                            id="scheme_image"
                            name="scheme_image"
                            accept="image/*"
                            required
                        >
                        @error('scheme_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Max size: 2MB. Allowed: jpeg, png, jpg, gif
                        </small>
                    </div>

                    {{-- Image Title --}}
                    <div class="mb-3">
                        <label for="scheme_title" class="form-label">Image Title (Optional)</label>
                        <input
                            type="text"
                            class="form-control @error('scheme_title') is-invalid @enderror"
                            id="scheme_title"
                            name="scheme_title"
                            value="{{ old('scheme_title') }}"
                            placeholder="E.g., Banner Image, Promotional Image"
                        >
                        @error('scheme_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('scheme-images.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-upload"></i> Upload Image
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection