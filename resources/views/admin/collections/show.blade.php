@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Collection Details</h1>
        <div class="card card-default">
            <div class="card-header">
                <h5>Collection Information</h5>
            </div>
            <div class="card-body">
                <!-- Display Collection Name -->
                <p><strong>Collection Name:</strong> {{ $collection->name }}</p>

                <!-- Display Associated Category -->
            </div>
        </div>

        <!-- Back to Submenus Button -->
        <a href="{{ route('collections.index') }}" class="btn btn-secondary mt-3">Back to Submenus</a>
    </div>
@endsection
