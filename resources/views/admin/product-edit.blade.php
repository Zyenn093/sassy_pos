@extends('layouts.admin-master')

@section('title', 'Edit Product - Sassy Latte Admin')

@section('styles')
<style>
    .preview-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 12px;
        margin-top: 10px;
        border: 2px solid var(--border);
    }

    .current-image-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .form-label {
        font-weight: 500;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .btn-secondary {
        background: var(--bg-page);
        border: 1px solid var(--border);
        color: var(--text-secondary);
    }

    .btn-secondary:hover {
        background: var(--bg-card);
        color: var(--text-primary);
    }
    
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h4>Edit Product</h4>
        <p>Update product information</p>
    </div>
    <a href="{{ route('admin.products') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<!-- Edit Form -->
<div class="stat-card">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required placeholder="Enter product name">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="cat_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->cat_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Price ($) *</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}" required placeholder="0.00">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
<label class="form-label">Quantity *</label>
                    <input type="number" name="qty" class="form-control" value="{{ $product->qty }}" required placeholder="0">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Product description...">{{ $product->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Product Image</label>
            <div class="row">
                <div class="col-md-6">
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted d-block mt-2">Choose a new image file (jpg, png, gif, etc.)</small>
                </div>
                <div class="col-md-6">
                    @if($product->img)
                        @php
                            $currentSrc = $product->img;
                            if(strpos($product->img, 'http') !== 0) {
                                $currentSrc = asset('storage/' . $product->img);
                            }
                        @endphp
                        <div class="current-image">
                            <p class="current-image-label">Current Image:</p>
                            <img src="{{ $currentSrc }}" alt="Product Image" class="preview-img">
                        </div>
                    @else
                        <p class="text-muted">No image currently set</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i>Update Product
            </button>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

