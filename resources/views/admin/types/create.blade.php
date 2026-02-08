@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ isset($type) ? 'Edit Type' : 'Add Type' }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ isset($type) ? route('types.update', $type->id) : route('types.store') }}" method="POST">
            @csrf
            @if(isset($type))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $type->name ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea name="description" class="form-control">{{ old('description', $type->description ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">{{ isset($type) ? 'Update' : 'Create' }}</button>
            <a href="{{ route('types.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
