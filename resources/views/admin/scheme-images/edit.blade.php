@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Edit Scheme Image</h5>
            </div>

            <div class="card-body">
                {{-- CHANGED: Using scheme_image_id now --}}
                <form action="{{ route('scheme-images.update', $schemeImage->scheme_image_id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Current Image --}}
                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div class="border rounded p-2 text-center">
                            <img
                                src="{{ asset($schemeImage->scheme_image_path) }}"
                                alt="{{ $schemeImage->scheme_title }}"
                                class="img-thumbnail"
                                style="max-width: 300px;"
                            >
                        </div>
                    </div>

                    {{-- Current Scheme Info --}}
                    @if($schemeImage->scheme)
                        <div class="alert alert-info">
                            <strong>Current Scheme:</strong> {{ $schemeImage->scheme->title }}
                            <br>
                            <small>{{ $schemeImage->scheme->schemeType->name ?? 'N/A' }} - {{ $schemeImage->scheme->metal->metal_name ?? 'N/A' }}</small>
                        </div>
                    @endif

                    {{-- Select Scheme --}}
                    <div class="mb-3">
                        <label for="scheme_id" class="form-label">
                            Change Scheme <span class="text-danger">*</span>
                        </label>
                        <select 
                            class="form-select @error('scheme_id') is-invalid @enderror" 
                            id="scheme_id" 
                            name="scheme_id" 
                            required
                        >
                            <option value="">-- Select Scheme --</option>
                            @foreach($schemes as $scheme)
                                <option value="{{ $scheme->id }}" 
                                    {{ old('scheme_id', $schemeImage->scheme_id) == $scheme->id ? 'selected' : '' }}>
                                    {{ $scheme->title }} 
                                    ({{ $scheme->schemeType->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('scheme_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Replace Image --}}
                    <div class="mb-3">
                        <label for="scheme_image" class="form-label">
                            Replace Image (optional)
                        </label>
                        <input
                            type="file"
                            class="form-control @error('scheme_image') is-invalid @enderror"
                            id="scheme_image"
                            name="scheme_image"
                            accept="image/*"
                        >
                        @error('scheme_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Leave empty to keep current image. Max size: 2MB.
                        </small>
                    </div>

                    {{-- Image Title --}}
                    <div class="mb-3">
                        <label for="scheme_title" class="form-label">Image Title</label>
                        <input
                            type="text"
                            class="form-control @error('scheme_title') is-invalid @enderror"
                            id="scheme_title"
                            name="scheme_title"
                            value="{{ old('scheme_title', $schemeImage->scheme_title) }}"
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
                            <i class="bx bx-save"></i> Update Image
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection