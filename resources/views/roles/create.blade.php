@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Create Role</h1>
        <div class="card card-default">
            <div class="card-header">
                <h5>Create Role Form</h5>
            </div>
            <div class="px-6 py-4">
                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Role Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Create Role</button>
                </form>
            </div>
        </div>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary mt-3">Back to Roles</a>
    </div>
@endsection
