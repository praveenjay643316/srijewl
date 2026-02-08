@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center row-gap-4 p-5">

        <div class="d-flex flex-column justify-content-center">
          <h4 class="mb-1">Create Notification</h4>
          <p class="mb-0">Add a new notification using this form</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-4">
            <a href="{{ route('notifications.index') }}">
                 <button class="btn btn-primary">View Notifications</button>
            </a>
        </div>
      </div>
      
      <div class="card-body">
        <form action="{{ route('notifications.store') }}" method="POST">
          @csrf
          <div class="row">
            {{-- Title --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="title">Title</label>
              <input type="text" name="title" class="form-control" placeholder="Enter notification title" required>
              @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Description --}}
            <div class="col-md-6 mb-4">
              <label class="col-form-label" for="description">Description</label>
              <textarea name="description" class="form-control" placeholder="Enter notification description" rows="3" required></textarea>
              @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Submit --}}
          <div class="row justify-content-center align-items-center text-align-center mt-4">
            <div class="col-sm-12">
              <button type="submit" class="btn btn-primary">Create Notification</button>
              <a href="{{ route('notifications.index') }}" class="btn btn-secondary ms-2">Back</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
