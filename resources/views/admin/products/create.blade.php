@extends('layouts.admin')

@section('content')
<div class="row mb-6 gy-6">
  <div class="col-xxl">
    <div class="card">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center row-gap-4 p-5">

        <div class="d-flex flex-column justify-content-center">
          <h4 class="mb-1">Create Product</h4>
          <p class="mb-0">New Product add in this form</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-4">
            <a href="{{ route('products.index') }}">
                 <button class="btn btn-primary">View Product</button>
            </a>
        </div>
    
      </div>

<div class="container">
    <div class="card card-default">
        
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Subcategory --}}
                <div class="col-md-12 mb-4">
                    <div class="form-group">
                        <label for="subcategory_id" class="mb-2">Subcategory:</label>
                        <select name="subcategory_id" class="form-control" required>
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                
                    
                {{-- Product Name --}}
                <div class="col-md-12 mb-4">
                    <div class="form-group">
                        <label for="name" class="mb-2">Product Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>
        
                {{-- Image --}}
                <div class="col-md-12 mb-4">
                    <div class="form-group">
                        <label for="image" class="mb-2">Image:</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>
                    
                {{-- Price --}}
                <div class="col-md-12 mb-4">    
                    <div class="form-group">
                        <label for="price" class="mb-2">Price:</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                </div>

                {{-- Weight --}}
                <div class="col-md-12 mb-4">    
                    <div class="form-group">
                        <label for="weight" class="mb-2">Weight (kg):</label>
                        <input type="number" name="weight" class="form-control" step="0.01" placeholder="Enter weight">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success">Create Product</button>
            </form>
        </div>
    </div>
</div>

    </div>
  </div>
</div>
@endsection
