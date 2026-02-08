@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Create Carousel Banner</h5>
        <small class="text-muted float-end">Banner Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('carousels.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Image --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="image">Banner Image</label>
            <div class="col-sm-10">
              <input type="file" name="image_path" class="form-control" accept="image/*" required>
              @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

         

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Create Banner</button>
              <a href="{{ route('carousels.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
