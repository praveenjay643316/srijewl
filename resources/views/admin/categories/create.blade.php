@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <!--<div class="card-header d-flex align-items-center justify-content-between">-->
      <!--  <h5 class="mb-0">Create Category</h5>-->
      <!--  <small class="text-muted float-end">Category Form</small>-->
      <!--</div>-->
      
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center row-gap-4 p-5">

        <div class="d-flex flex-column justify-content-center">
          <h4 class="mb-1">Create Category</h4>
          <p class="mb-0">New Category add in this form</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-4">
            <a href="{{ route('categories.index') }}">
                 <button class="btn btn-primary">View Category</button>
            </a>
        </div>
    
      </div>
      
      <div class="card-body">
        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
          @csrf


    <div class="row">
          {{-- Name --}}
          <div class="col-md-6  mb-4">
            <label class="col-sm-2 col-form-label" for="name">Category Name</label>
            <div class="col-sm-10">
              <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Image --}}
          <div class="col-md-6 mb-4">
            <label class="col-sm-2 col-form-label" for="image">Category Image</label>
            <div class="col-sm-10">
              <input type="file" name="image" class="form-control" accept="image/*">
              @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>
    </div>

       

          {{-- Status (active/inactive) --}}
          <div class="col-md-6 mb-4">
            <label class="col-sm-2 col-form-label" for="status">Status</label>
            <div class="col-sm-10">
             <select name="status" class="form-select">
  <option value="1" {{ old('status', $category->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
  <option value="0" {{ old('status', $category->status ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
</select>

              @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>
          


          {{-- Submit --}}
          <div class="row justify-content-center align-items-center text-align-center mt-4">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-primary">Create Category</button>
              <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
