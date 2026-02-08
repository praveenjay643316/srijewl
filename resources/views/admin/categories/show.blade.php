@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Category Details</h1>
        <div class="card card-default">
            <div class="card-header">
                <h5>Category Information</h5>
            </div>
            <div class="card-body">
                <!-- Display Category Name -->
                <p><strong>Category Name:</strong> {{ $category->name }}</p>

                <!-- Display Category Image -->
                @if ($category->image)
                    <p><strong>Category Image:</strong></p>
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-fluid" width="300">
                @else
                    <p>No image available.</p>
                @endif

                <!-- Display any other details of the category -->
                <!-- Example: if you have a description or other fields -->

            </div>
        </div>

        <!-- Back to Categories Button -->
        <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Back to Categories</a>
    </div>
@endsection
