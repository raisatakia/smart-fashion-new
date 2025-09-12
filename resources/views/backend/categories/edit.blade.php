@extends('backend.layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 m-0">Edit Category</h1>
            <div class="text-muted">Update category information</div>
        </div>
        <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Categories</a>
    </div>
    <div class="card border shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('backend.categories.update', $category) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label for="name" class="form-label">Category Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="form-control @error('sort_order') is-invalid @enderror">
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($category->image)
                            <div class="mt-2">
                                <div class="text-muted small mb-1">Current image:</div>
                                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" style="max-width:200px; height:auto; border:1px solid #e9ecef; border-radius:4px;"/>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-dark">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


