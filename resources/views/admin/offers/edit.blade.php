@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center row-gap-4 p-5">
        <div class="d-flex flex-column justify-content-center">
          <h4 class="mb-1">Edit Offer</h4>
          <p class="mb-0">Update the offer details</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-4">
            <a href="{{ route('offers.index') }}">
                 <button class="btn btn-primary">View Offers</button>
            </a>
        </div>
      </div>
      
      <div class="card-body">
        <form action="{{ route('offers.update', $offer) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="row">
            {{-- Title --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="title">Title</label>
              <input type="text" name="title" class="form-control" value="{{ old('title', $offer->title) }}" required>
              @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Description --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="description">Description</label>
              <textarea name="description" class="form-control" rows="3" required>{{ old('description', $offer->description) }}</textarea>
              @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Price Limit --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="price_limit">Price Limit</label>
              <input type="number" name="price_limit" class="form-control" value="{{ old('price_limit', $offer->price_limit) }}" step="0.01">
              @error('price_limit') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Discount Percent --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="discount_percent">Discount (%)</label>
              <input type="number" name="discount_percent" class="form-control" value="{{ old('discount_percent', $offer->discount_percent) }}">
              @error('discount_percent') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="active_status">Status</label>
              <select name="active_status" class="form-select">
                <option value="1" {{ $offer->active_status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $offer->active_status == 0 ? 'selected' : '' }}>Inactive</option>
              </select>
            </div>

          </div>

          {{-- Submit --}}
          <div class="row justify-content-center align-items-center text-align-center mt-4">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-primary">Update Offer</button>
              <a href="{{ route('offers.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
