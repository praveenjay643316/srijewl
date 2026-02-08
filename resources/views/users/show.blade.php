@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">User Details</h1>

        <div class="card card-default">
            <div class="card-header">
                <h5>User Information</h5>
            </div>
            <div class="card-body">
                <!-- Name -->
                <p><strong>Name:</strong> {{ $user->name }}</p>

                <!-- Email -->
                <p><strong>Email:</strong> {{ $user->email }}</p>

                <!-- Roles -->
                <p><strong>Roles:</strong>
                    @if($user->roles->count() > 0)
                        @foreach($user->roles as $role)
                            <span class="badge bg-primary">{{ $role->name }}</span>
                        @endforeach
                    @else
                        <span class="text-muted">No roles assigned</span>
                    @endif
                </p>

                <!-- Created At -->
                <p><strong>Created At:</strong> {{ $user->created_at->format('d M Y, H:i') }}</p>

                <!-- Updated At -->
                <p><strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <!-- Back to Users Button -->
        <a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Back to Users</a>
    </div>
@endsection
