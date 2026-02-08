@extends('layouts.app')
@section('content')
<div class="container">
  <h3>My Profile</h3>
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('profile.update') }}">@csrf
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ $user->name }}"></div>
    <div class="mb-3"><label>Email</label><input name="email" class="form-control" value="{{ $user->email }}"></div>
    <div class="mb-3"><label>New Password (leave blank)</label><input type="password" name="password" class="form-control"></div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
