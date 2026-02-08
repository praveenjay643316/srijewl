@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Add Metal Price</h5>
        <small class="text-muted float-end">Metal Price Form</small>
      </div>
      <div class="card-body">
        <form action="{{ route('metals.store') }}" method="POST">
          @csrf

          {{-- Metal Name --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="metal_name">Metal Name</label>
            <div class="col-sm-10">
              <input type="text" name="metal_name" id="metal_name" class="form-control" placeholder="e.g., Gold, Silver" required>
              @error('metal_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Price Per Gram --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="price_per_gram">Price per Gram</label>
            <div class="col-sm-10">
              <input type="number" step="0.01" name="price_per_gram" id="price_per_gram" class="form-control" placeholder="Enter price per gram" required>
              @error('price_per_gram') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Unit --}}
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="unit">Unit</label>
            <div class="col-sm-10">
              <input type="text" name="unit" id="unit" class="form-control" placeholder="e.g., INR, USD" required>
              @error('unit') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Submit --}}
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Add Metal Price</button>
              <a href="{{ route('metals.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection
