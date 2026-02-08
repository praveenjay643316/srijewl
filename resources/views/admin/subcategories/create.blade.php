@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Create Subcategory</h5>
        <small class="text-muted float-end">Subcategory Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('subcategories.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Name --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="name">Subcategory Name</label>
            <div class="col-sm-10">
              <input type="text" name="name" class="form-control" placeholder="Enter subcategory name" required>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Image --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="image">Subcategory Image</label>
            <div class="col-sm-10">
              <input type="file" name="image" class="form-control" accept="image/*">
              @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Category Dropdown --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="category_id">Category</label>
            <div class="col-sm-10">
              <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach ($categories as $category)
<option value="{{ $category->id }}">
          {{ $category->name }} {{ $category->menu ? '(' . $category->menu->name . ')' : '' }}
        </option>                @endforeach
              </select>
              @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Create Subcategory</button>
              <a href="{{ route('subcategories.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
