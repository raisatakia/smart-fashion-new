@extends('frontend.layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container py-4">
    <div class="mb-3 d-flex justify-content-between align-items-end">
        <div>
            <h1 class="h3 mb-1">Shop</h1>
            <p class="text-muted mb-0">Discover our amazing collection of products</p>
        </div>
        @php $categoryId = request('category'); @endphp
        <form method="GET" class="d-none d-md-flex gap-2 align-items-center">
            <select name="category" class="form-select form-select-sm" style="width:auto">
                <option value="">All Categories</option>
                @foreach(\App\Models\Category::active()->orderBy('name')->get() as $cat)
                    <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-secondary">Filter</button>
        </form>
    </div>

    @php
        $query = \App\Models\Product::active();
        if ($categoryId) { $query->where('category_id', $categoryId); }
        $products = $query->latest()->paginate(12);
    @endphp

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 product-card shadow-sm">
                    <div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center">
                        @if($product->first_image_url)
                            <div class="w-100 h-100" style="background: url('{{ $product->first_image_url }}') center / cover no-repeat;"></div>
                        @else
                            <i class="fas fa-image text-muted"></i>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column text-start">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <p class="card-text small text-muted">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-bold">${{ number_format($product->price, 2) }}</div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('frontend.shop.show', $product->id) }}" class="btn btn-sm" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Buy Now</a>
                                    <form method="POST" action="{{ route('frontend.cart.store') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-sm" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Add</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">No products found.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
