@extends('layouts.admin')
@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Menus</h3>
    <a href="{{ route('menus.create') }}" class="btn btn-primary">Create Menu</a>
  </div>
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  <ul class="list-group">
    @foreach($menus as $menu)
      <li class="list-group-item"><strong>{{ $menu->title }}</strong> <div class="float-end"><a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-warning">Edit</a> <form method="POST" action="{{ route('menus.destroy', $menu->id) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></div>
      @if($menu->children->count())<ul class="mt-2">@foreach($menu->children as $c)<li>{{ $c->title }} ({{ $c->route }})</li>@endforeach</ul>@endif</li>
    @endforeach
  </ul>
</div>
@endsection
