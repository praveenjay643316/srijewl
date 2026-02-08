@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Menu</h3>
  <form method="POST" action="{{ route('menus.update', $menu->id) }}">@csrf @method('PUT')
    <div class="mb-3"><label>Title</label><input name="title" class="form-control" value="{{ $menu->title }}"></div>
    <div class="mb-3"><label>Route (name)</label><input name="route" class="form-control" value="{{ $menu->route }}"></div>
    <div class="mb-3"><label>Module</label><input name="module" class="form-control" value="{{ $menu->module }}"></div>
    <div class="mb-3"><label>Action</label><input name="action" class="form-control" value="{{ $menu->action }}"></div>
    <div class="mb-3"><label>Parent</label><select name="parent_id" class="form-control"><option value="">-- none --</option>@foreach($parents as $p)<option value="{{ $p->id }}" {{ $menu->parent_id == $p->id ? 'selected':'' }}>{{ $p->title }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Order</label><input name="order" class="form-control" value="{{ $menu->order }}"></div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
