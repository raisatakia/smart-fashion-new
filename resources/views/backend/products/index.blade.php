@extends('backend.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Products</h1>
        <a href="{{ route('backend.products.create') }}" class="btn btn-dark">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
    </div>

    <div class="card border shadow-sm">
        <div class="card-body p-0">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td style="width:64px;">
                                        @if($product->first_image_url)
                                            <img src="{{ $product->first_image_url }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-width: 56px;">
                                        @else
                                            <div class="bg-light border" style="width:56px;height:56px;"></div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <div class="text-muted small">{{ $product->sku }}</div>
                                    </td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>
                                        ${{ number_format($product->price, 2) }}
                                        @if($product->sale_price)
                                            <div class="text-success small">Sale: ${{ number_format($product->sale_price, 2) }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $product->stock_quantity }}</td>
                                    <td>
                                        <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <a href="{{ route('backend.products.show', $product) }}" class="btn btn-sm btn-secondary">View</a>
                                            <a href="{{ route('backend.products.edit', $product) }}" class="btn btn-sm btn-secondary">Edit</a>
                                            <form method="POST" action="{{ route('backend.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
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
                <div class="p-3">{{ $products->links() }}</div>
            @else
                <div class="text-center py-5">
                    <div class="display-6 text-muted mb-3"><i class="fas fa-box"></i></div>
                    <h5>No products found</h5>
                    <p class="text-muted">Get started by creating your first product.</p>
                    <a href="{{ route('backend.products.create') }}" class="btn btn-dark">Create Product</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

