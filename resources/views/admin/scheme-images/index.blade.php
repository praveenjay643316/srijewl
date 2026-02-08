@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Scheme Images</h5>
        <a href="{{ route('scheme-images.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Upload New Image
        </a>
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

        <div class="row">
            @forelse($schemeImages as $schemeImage)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img
                            src="{{ asset($schemeImage->scheme_image_path) }}"
                            class="card-img-top"
                            alt="{{ $schemeImage->scheme_title }}"
                            style="height: 250px; object-fit: cover;"
                        >
                        <div class="card-body">
                            {{-- Scheme Badge --}}
                            @if($schemeImage->scheme)
                                <span class="badge bg-info mb-2">
                                    {{ $schemeImage->scheme->title }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    <i class="bx bx-tag"></i> {{ $schemeImage->scheme->schemeType->name ?? 'N/A' }}
                                </small>
                            @endif

                            <h5 class="card-title mt-2">
                                {{ $schemeImage->scheme_title ?? 'Untitled' }}
                            </h5>

                            <small class="text-muted">
                                <i class="bx bx-calendar"></i> {{ $schemeImage->created_at->format('M d, Y') }}
                            </small>

                            <div class="mt-3 d-flex gap-2">
                                {{-- CHANGED: Using scheme_image_id now --}}
                                <a href="{{ route('scheme-images.edit', $schemeImage->scheme_image_id) }}"
                                   class="btn btn-sm btn-warning flex-fill">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <form action="{{ route('scheme-images.destroy', $schemeImage->scheme_image_id) }}"
                                      method="POST"
                                      class="flex-fill"
                                      onsubmit="return confirm('Delete this scheme image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger w-100">
                                        <i class="bx bx-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        No scheme images uploaded yet.
                        <a href="{{ route('scheme-images.create') }}">Upload your first scheme image</a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $schemeImages->links() }}
        </div>
    </div>
</div>
@endsection