@extends('layouts.admin')
@section('content')
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Roles</h3>
      <a href="{{ route('roles.create') }}" class="btn btn-primary">Create Role</a>
    </div>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>@endif
    <table class="table">
      <thead>
        <tr>
          <th>Role</th>
          <th>Created</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>@foreach($roles as $role)<tr>
        <td>{{ $role->name }}</td>
        <td>{{ $role->created_at->format('d/m/Y') }}</td>
        <td><span class="badge bg-{{ $role->status == 'Active' ? 'success' : 'secondary' }}">{{ $role->status }}</span></td>
        <td><a class="btn btn-sm btn-info" href="{{ route('roles.permissions', $role->id) }}">Permissions</a> <a
            class="btn btn-sm btn-warning" href="{{ route('roles.edit', $role->id) }}">Edit</a>
          <form method="POST" action="{{ route('roles.destroy', $role->id) }}" style="display:inline">@csrf
            @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
      </tr>@endforeach</tbody>
    </table>
  </div>
@endsection