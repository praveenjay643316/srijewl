@extends('layouts.admin')
@section('content')
<div class="container">
  <h3>Create Menu</h3>
  <form method="POST" action="{{ route('menus.store') }}">@csrf
    <div class="mb-3"><label>Title</label><input name="title" class="form-control"></div>
    <div class="mb-3"><label>Route (name)</label><input name="route" class="form-control"></div>
    <div class="mb-3"><label>Module</label><input name="module" class="form-control"></div>
    <div class="mb-3"><label>Action</label><input name="action" class="form-control"></div>
    <div class="mb-3"><label>Parent</label><select name="parent_id" class="form-control"><option value="">-- none --</option>@foreach($parents as $p)<option value="{{ $p->id }}">{{ $p->title }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Order</label><input name="order" class="form-control" value="0"></div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
