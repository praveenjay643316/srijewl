@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Subcategory Details</h1>
        <div class="card card-default">
            <div class="card-header">
                <h5>Subcategory Information</h5>
            </div>
            <div class="card-body">
                <!-- Display Subcategory Name -->
                <p><strong>Subcategory Name:</strong> {{ $subcategory->name }}</p>

                <!-- Display Associated Category -->
                <p><strong>Category:</strong> {{ $subcategory->category->name }}</p>
            </div>
        </div>

        <!-- Back to Subcategories Button -->
        <a href="{{ route('subcategories.index') }}" class="btn btn-secondary mt-3">Back to Subcategories</a>
    </div>
@endsection
