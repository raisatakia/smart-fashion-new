@extends('backend.layouts.app')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 m-0">{{ $product->name }}</h1>
            <div class="text-muted">Product details and information</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('backend.products.edit', $product) }}" class="btn btn-dark">Edit</a>
            <a href="{{ route('backend.products.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
    <div class="card border shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-lg-6">
                    <h6>Product Information</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Name</dt>
                        <dd class="col-sm-8">{{ $product->name }}</dd>
                        <dt class="col-sm-4 text-muted">SKU</dt>
                        <dd class="col-sm-8">{{ $product->sku }}</dd>
                        <dt class="col-sm-4 text-muted">Category</dt>
                        <dd class="col-sm-8">{{ $product->category->name }}</dd>
                        <dt class="col-sm-4 text-muted">Price</dt>
                        <dd class="col-sm-8">${{ number_format($product->price, 2) }}</dd>
                        @if($product->sale_price)
                            <dt class="col-sm-4 text-muted">Sale Price</dt>
                            <dd class="col-sm-8">${{ number_format($product->sale_price, 2) }}</dd>
                        @endif
                        <dt class="col-sm-4 text-muted">Stock Quantity</dt>
                        <dd class="col-sm-8">{{ $product->stock_quantity }}</dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8"><span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></dd>
                        <dt class="col-sm-4 text-muted">Featured</dt>
                        <dd class="col-sm-8">{{ $product->is_featured ? 'Yes' : 'No' }}</dd>
                        <dt class="col-sm-4 text-muted">Created</dt>
                        <dd class="col-sm-8">{{ $product->created_at->format('Y-m-d') }}</dd>
                        <dt class="col-sm-4 text-muted">Updated</dt>
                        <dd class="col-sm-8">{{ $product->updated_at->format('Y-m-d') }}</dd>
                    </dl>
                </div>
                <div class="col-lg-6">
                    <h6>Images</h6>
                    @php
                        $images = $product->images_urls ?? ($product->images ?? []);
                        $hasImages = is_array($images) && count($images);
                        $toUrl = function($p){
                            if (\Illuminate\Support\Str::startsWith($p, ['http://','https://','/'])) return $p;
                            return \Illuminate\Support\Facades\Storage::url($p);
                        };
                        $main = $hasImages ? $toUrl($images[0]) : null;
                    @endphp
                    <div class="border rounded mb-2" style="background:#f5f5f5;">
                        <div class="ratio ratio-4x3">
                            <img src="{{ $main ?? 'https://picsum.photos/800/600?grayscale&blur=1' }}" class="image-cover" alt="{{ $product->name }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($hasImages)
                            @foreach($images as $img)
                                @php $u = $toUrl($img); @endphp
                                <img src="{{ $u }}" class="border rounded" style="width:72px;height:72px;object-fit:cover;" alt="thumb">
                            @endforeach
                        @else
                            @for($i=0;$i<4;$i++)
                                <div class="border rounded" style="width:72px;height:72px;background:#eee;"></div>
                            @endfor
                        @endif
                    </div>
                    <h6 class="mt-3">Description</h6>
                    <div class="text-muted">{{ $product->description }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


