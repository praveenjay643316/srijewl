@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Edit Gallery</h5>
        <small class="text-muted float-end">Gallery Update Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          {{-- Image --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="image">Gallery Image</label>
            <div class="col-sm-10">
              <input type="file" name="image_path" class="form-control" accept="image/*">
              @if($gallery->image_path)
                <div class="mt-2">
                  <img src="{{ asset($gallery->image_path) }}" width="150" />
                </div>
              @endif
              @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Update Gallery</button>
              <a href="{{ route('galleries.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
