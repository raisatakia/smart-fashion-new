@extends('backend.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Categories</h1>
        <a href="{{ route('backend.categories.create') }}" class="btn btn-dark"><i class="fas fa-plus me-1"></i>Add Category</a>
    </div>
    <div class="card border shadow-sm">
        <div class="card-body p-0">
            @if($categories->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Products</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td style="width:80px">
                                        @if(!empty($category->image))
                                            <img src="{{ asset('category/' . $category->image) }}" alt="{{ $category->name }}" style="width:64px;height:48px;object-fit:cover;border-radius:4px;"/>
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width:64px;height:48px;border:1px solid #e9ecef;border-radius:4px;">
                                                <i class="fas fa-tag text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $category->name }}</div>
                                        <div class="text-muted small">{{ $category->slug }}</div>
                                    </td>
                                    <td class="small">{{ Str::limit($category->description, 80) }}</td>
                                    <td><span class="badge bg-secondary">{{ $category->products_count }}</span></td>
                                    <td>
                                        <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-danger' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <a href="{{ route('backend.categories.show', $category) }}" class="btn btn-sm btn-secondary">View</a>
                                            <a href="{{ route('backend.categories.edit', $category) }}" class="btn btn-sm btn-secondary">Edit</a>
                                            <form method="POST" action="{{ route('backend.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $categories->links() }}</div>
            @else
                <div class="text-center p-5">
                    <div class="display-6 text-muted mb-2"><i class="fas fa-tags"></i></div>
                    <h5>No categories found</h5>
                    <p class="text-muted">Get started by creating your first category.</p>
                    <a href="{{ route('backend.categories.create') }}" class="btn btn-dark">Create Category</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

