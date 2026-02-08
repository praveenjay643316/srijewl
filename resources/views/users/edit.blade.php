@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Edit User</h5>
        <small class="text-muted float-end">User Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
          @csrf
          @method('PUT')

          {{-- Name --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="name">Name</label>
            <div class="col-sm-10">
              <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Email --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="email">Email</label>
            <div class="col-sm-10">
              <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
              @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Password --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="password">Password</label>
            <div class="col-sm-10">
              <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current password">
              @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Roles --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="roles">Roles</label>
            <div class="col-sm-10">
              <select name="roles[]" id="roles"  class="form-control">
                @foreach($roles as $r)
                  <option value="{{ $r->id }}" {{ $user->roles->contains($r->id) ? 'selected' : '' }}>
                    {{ $r->name }}
                  </option>
                @endforeach
              </select>
              @error('roles') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Update User</button>
              <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
