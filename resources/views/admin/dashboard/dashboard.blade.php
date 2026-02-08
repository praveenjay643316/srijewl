@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="row">
        
        
    <div class="row g-6">
        
         @foreach ($userCounts as $userCount)
  <div class="col-lg-3 col-sm-6">
    <div class="card card-border-shadow-primary h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <div class="avatar me-4">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="icon-base bx bxs-user icon-lg"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $userCount->users_count }}</h4>
        </div>
        <p class="mb-2">{{ $userCount->name }}</p>
        <p class="mb-0">
          <span class="text-body-secondary">Users with this role</span>
        </p>
      </div>
    </div>
  </div>
@endforeach

        <div class="col-lg-3 col-sm-6">
          <div class="card card-border-shadow-warning h-100">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <div class="avatar me-4">
                  <span class="avatar-initial rounded bg-label-warning"><i class="icon-base bx bx-grid-alt icon-lg"></i></span>
                </div>
                <h4 class="mb-0">{{ $categoryCount }}</h4>
              </div>
              <p class="mb-2">Total Categories</p>
              <p class="mb-0">
                <span class="text-body-secondary">Categories Available</span>
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="card card-border-shadow-danger h-100">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <div class="avatar me-4">
                  <span class="avatar-initial rounded bg-label-danger"><i class="icon-base bx bx-purchase-tag icon-lg"></i></span>
                </div>
                <h4 class="mb-0">{{ $subcategoryCount }}</h4>
              </div>
              <p class="mb-2">Total Subcategories</p>
              <p class="mb-0">
                <span class="text-body-secondary">Subcategories Available</span>
              </p>
            </div>
          </div>
        </div>
         <div class="col-lg-3 col-sm-6">
          <div class="card card-border-shadow-danger h-100">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <div class="avatar me-4">
                  <span class="avatar-initial rounded bg-label-danger"><i class="icon-base bx bx-box icon-lg"></i></span>
                </div>
                <h4 class="mb-0">{{ $productCount }}</h4>
              </div>
              <p class="mb-2">Total Products</p>
              <p class="mb-0">
                <span class="text-body-secondary">Products Available</span>
              </p>
            </div>
          </div>
        </div>
         <div class="col-lg-3 col-sm-6">
          <div class="card card-border-shadow-danger h-100">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <div class="avatar me-4">
                  <span class="avatar-initial rounded bg-label-danger"><i class="icon-base bx bx-cube icon-l"></i></span>
                </div>
                <h4 class="mb-0">{{ $orderCount }}</h4>
              </div>
              <p class="mb-2">Total Orders</p>
              <p class="mb-0">
                <span class="text-body-secondary">Orders Available</span>
              </p>
            </div>
          </div>
        </div>
    </div>
    
</div>
@endsection
