@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center row-gap-4 p-5">

        <div class="d-flex flex-column justify-content-center">
          <h4 class="mb-1">Edit Category</h4>
          <p class="mb-0">Edit Category in this form</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-4">
            <a href="{{ route('categories.index') }}">
                 <button class="btn btn-primary">View Category</button>
            </a>
        </div>
    
      </div>
      
      <div class="card-body">
        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="row">
              {{-- Name --}}
              <div class="col-md-6 mb-4">
                <label class="col-sm-2 col-form-label" for="name">Category Name</label>
                <div class="col-sm-10">
                  <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                  @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>

              {{-- Image --}}
              <div class="col-md-6 mb-4">
                <label class="col-sm-2 col-form-label" for="image">Category Image</label>
                <div class="col-sm-10">
                    <input type="file" name="image" class="form-control" accept="image/*">
                  @if ($category->image && file_exists(public_path($category->image)))
                      <div class="mb-2 mt-1">
                        <img src="{{ asset($category->image) }}" alt="Current Image" style="max-height: 100px;">
                      </div>
                    @endif
    
                  
                  @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>
          </div>

          {{-- Menu ID --}}
        

          {{-- Status --}}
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
          <div class="row justify-content-end mt-4">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-primary">Update Category</button>
              <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
