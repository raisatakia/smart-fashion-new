@extends('backend.layouts.app')

@section('title', 'Category Details')
@section('page-title', 'Category Details')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 m-0">{{ $category->name }}</h1>
            <div class="text-muted">Category details and products</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('backend.categories.edit', $category) }}" class="btn btn-dark">Edit</a>
            <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
    <div class="card border shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <h6>Category Information</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Name</dt>
                        <dd class="col-sm-8">{{ $category->name }}</dd>
                        <dt class="col-sm-4 text-muted">Slug</dt>
                        <dd class="col-sm-8">{{ $category->slug }}</dd>
                        <dt class="col-sm-4 text-muted">Description</dt>
                        <dd class="col-sm-8">{{ $category->description ?: 'No description' }}</dd>
                        <dt class="col-sm-4 text-muted">Sort Order</dt>
                        <dd class="col-sm-8">{{ $category->sort_order }}</dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8"><span class="badge {{ $category->is_active ? 'bg-success' : 'bg-danger' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></dd>
                        <dt class="col-sm-4 text-muted">Created</dt>
                        <dd class="col-sm-8">{{ $category->created_at->format('Y-m-d') }}</dd>
                        <dt class="col-sm-4 text-muted">Updated</dt>
                        <dd class="col-sm-8">{{ $category->updated_at->format('Y-m-d') }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <h6>Statistics</h6>
                    <div class="card border shadow-sm">
                        <div class="card-body">
                            <div class="text-muted small">Total Products</div>
                            <div class="display-6">{{ $category->products->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0">Products in this Category</h6>
            <a href="{{ route('backend.products.create') }}?category={{ $category->id }}" class="btn btn-dark btn-sm">Add Product</a>
        </div>
        <div class="card-body p-0">
            @if($category->products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->products as $product)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <div class="text-muted small">{{ $product->sku }}</div>
                                    </td>
                                    <td>${{ number_format($product->price, 2) }} @if($product->sale_price)<span class="text-muted small">(Sale ${{ number_format($product->sale_price, 2) }})</span>@endif</td>
                                    <td>{{ $product->stock_quantity }}</td>
                                    <td><span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('backend.products.show', $product) }}" class="btn btn-secondary">View</a>
                                            <a href="{{ route('backend.products.edit', $product) }}" class="btn btn-secondary">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center p-4 text-muted">No products in this category.</div>
            @endif
        </div>
    </div>
</div>
@endsection


