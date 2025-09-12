@extends('frontend.layouts.app')

@section('title', $product->name . ' - Product Details')

@section('content')
<div class="container py-4" style="margin-bottom:20px;">
    <style>
        .pdp-card { border: 1px solid #e9ecef; border-radius: 12px; background: #fff; height: 520px; display:flex; flex-direction:column; }
        .pdp-section { border: 1px solid #e9ecef; border-radius: 12px; background: #fff; height: 520px; }
        .image-cover { width: 100%; height: 100%; object-fit: cover; display: block; }
        .thumb-btn { width: 76px; height: 76px; border-radius: 10px; overflow: hidden; background:#f6f7f9; border: 1px solid #e9ecef; }
        .thumb-btn.active { outline: 2px solid #111; }
        .brand-pill { background:#111; color:#fff; border-radius:999px; padding: 4px 10px; font-size: 12px; }
        .keyline { border-top: 1px solid #e9ecef; }
        /* Make main image height balanced with content */
        .pdp-main { height: 420px; background:#f6f7f9; border-radius:10px; overflow:hidden; flex:1 1 auto; }
        .pdp-main img { transition: transform .35s ease; }
        .pdp-main:hover img { transform: scale(1.06); }
        @media (max-width: 991.98px) { .pdp-main { height: 320px; } }
        /* Breadcrumb without background */
        .breadcrumb { background: transparent !important; margin-bottom: 0; }
        .breadcrumb .breadcrumb-item + .breadcrumb-item::before { color:#adb5bd; }
    </style>
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.shop.index') }}">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.shop.index', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    @php
        $images = $product->images_urls ?? ($product->images ?? []);
        $hasImages = is_array($images) && count($images) > 0;
        $toUrl = function($path){
            $path = str_replace('\\', '/', $path);
            if (\Illuminate\Support\Str::startsWith($path, 'public/')) {
                $path = substr($path, 7);
            }
            if (\Illuminate\Support\Str::startsWith($path, ['http://','https://','/'])) return $path;
            return \Illuminate\Support\Facades\Storage::url($path);
        };
        $mainImage = $hasImages ? $toUrl($images[0]) : null;
        $placeholder = 'https://picsum.photos/900/1200?grayscale&blur=1';
        $available = $product->manage_stock ? ((int)$product->stock_quantity > 0) : (bool)$product->in_stock;
        $maxQty = $product->manage_stock ? max(1, (int)$product->stock_quantity) : 99;
        $currentPrice = $product->current_price ?? $product->price;
        $comparePrice = $product->sale_price ? $product->price : null;
        $attrs = $product->attributes ?? [];
        $sizes = $attrs['sizes'] ?? $attrs['size'] ?? [];
        $colors = $attrs['colors'] ?? $attrs['color'] ?? [];
        if (!is_array($sizes)) { $sizes = []; }
        if (!is_array($colors)) { $colors = []; }
    @endphp
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
            <div class="pdp-card p-3">
                <div class="pdp-main">
                    <img id="pdpMainImg" src="{{ $mainImage ?? $placeholder }}" alt="{{ $product->name }}" class="image-cover">
                </div>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @if($hasImages)
                        @foreach($images as $idx => $img)
                            @php $thumb = $toUrl($img); @endphp
                            <button type="button" class="thumb-btn" onclick="swapImage('{{ $thumb }}'); this.closest('.pdp-card').querySelectorAll('.thumb-btn').forEach(b=>b.classList.remove('active')); this.classList.add('active');">
                                <img src="{{ $thumb }}" alt="thumb {{ $idx+1 }}" class="image-cover">
                            </button>
                        @endforeach
                    @else
                        @for($i=0;$i<4;$i++)
                            <div class="thumb-btn"></div>
                        @endfor
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="pdp-section p-4 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    @if($product->is_featured)
                        <span class="badge bg-dark">Featured</span>
                    @endif
                </div>
                <h1 class="h4 mb-1">{{ $product->name }}</h1>
                <div class="text-muted mb-2">SKU: {{ $product->sku }}</div>
                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <div class="display-6 m-0" style="font-size:28px;">${{ number_format($currentPrice, 2) }}</div>
                    @if($comparePrice && $comparePrice > $currentPrice)
                        <div class="text-muted text-decoration-line-through">${{ number_format($comparePrice, 2) }}</div>
                        <span class="badge bg-dark">-{{ $product->discount_percentage }}%</span>
                    @endif
                </div>
                <div class="mb-3">
                    @if($available)
                        <span class="badge bg-dark">In Stock {{ $product->manage_stock ? '(' . $product->stock_quantity . ' available)' : '' }}</span>
                    @else
                        <span class="badge bg-secondary">Out of Stock</span>
                    @endif
                </div>
                @if($product->description)
                    <div class="mb-3 text-muted">{!! nl2br(e($product->description)) !!}</div>
                @endif
                @if(count($sizes))
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Size</div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($sizes as $size)
                                <label class="btn btn-outline-dark btn-sm">
                                    <input type="radio" name="size" value="{{ $size }}" class="d-none"> {{ $size }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if(count($colors))
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Color</div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($colors as $color)
                                <label class="border rounded d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">
                                    <input type="radio" name="color" value="{{ $color }}" class="d-none">
                                    <span class="d-block" style="width:22px;height:22px;background:#{{ ltrim($color,'#') }};border-radius:4px;"></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
                <form method="POST" action="{{ route('frontend.cart.store') }}" class="mt-auto">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <label for="quantity" class="form-label m-0">Quantity:</label>
                        <div class="input-group" style="width: 160px;">
                            <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $maxQty }}" class="form-control text-center">
                            <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mb-3">
                        @if($available)
                            <button type="submit" class="btn" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;"><i class="fas fa-shopping-cart me-1"></i> Add to Cart</button>
                        @else
                            <button type="button" class="btn" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;" disabled>Out of Stock</button>
                        @endif
                    </div>
                </form>
                <div class="keyline pt-3">
                    <ul class="text-muted small mb-0">
                        <li>Free shipping on orders over $50</li>
                        <li>30-day return policy</li>
                        <li>Secure payment processing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Simple image swap function
function swapImage(src){
    const main = document.getElementById('pdpMainImg');
    if (main){ main.src = src; }
}

// Simple quantity controls
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const max = parseInt(quantityInput.getAttribute('max'));
    const current = parseInt(quantityInput.value);
    if (current < max) {
        quantityInput.value = current + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const current = parseInt(quantityInput.value);
    if (current > 1) {
        quantityInput.value = current - 1;
    }
}
</script>
@endpush
@endsection


