@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Create Collection</h5>
        <small class="text-muted float-end">Collection Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('collections.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Name --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="name">Collection Name</label>
            <div class="col-sm-10">
              <input type="text" name="name" class="form-control" placeholder="Enter subcategory name" required>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Image --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="image">Collection Image</label>
            <div class="col-sm-10">
              <input type="file" name="image" class="form-control" accept="image/*">
              @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

         

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Create Collection</button>
              <a href="{{ route('collections.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
