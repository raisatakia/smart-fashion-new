@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .bw-card:hover { background-color: #f8f9fa; }
    .carousel-caption-bg { background: rgba(255,255,255,0.85); color:#000; }
    .carousel-indicators [data-bs-target] { background-color:#6c757d; }
    .carousel-control-prev-icon, .carousel-control-next-icon { filter: invert(1) grayscale(1); }
    .product-card { border: 1px solid #e9ecef; }
    .category-card { border: 1px solid #e9ecef; }
    .text-dark-600 { color:#343a40; }
</style>

<!-- Hero Carousel -->
<section class="mb-4">
    <div id="homeHero" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homeHero" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#homeHero" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#homeHero" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="ratio ratio-21x9 bg-light d-flex align-items-center justify-content-center">
                    <div class="w-100 h-100" style="background: url('{{ asset('slider/slider-1.jpg') }}') center / cover no-repeat;"></div>
                </div>
                <div class="carousel-caption d-md-block">
                    <div class="p-3 carousel-caption-bg rounded">
                        <h2 class="display-6 mb-2">Welcome to Our Store</h2>
                        <p class="mb-3">Discover amazing products at unbeatable prices</p>
                        <a href="{{ route('frontend.shop.index') }}" class="btn btn-sm" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="ratio ratio-21x9 bg-light d-flex align-items-center justify-content-center">
                    <div class="w-100 h-100" style="background: url('{{ asset('slider/slider-2.jpg') }}') center / cover no-repeat;"></div>
                </div>
                <div class="carousel-caption d-md-block">
                    <div class="p-3 carousel-caption-bg rounded">
                        <h2 class="display-6 mb-2">Minimal & Clean</h2>
                        <p class="mb-3">Black, white, and gray — timeless and simple</p>
                        <a href="{{ route('frontend.shop.index') }}" class="btn btn-sm" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Browse Products</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="ratio ratio-21x9 bg-light d-flex align-items-center justify-content-center">
                    <div class="w-100 h-100" style="background: url('{{ asset('slider/slider-3.jpg') }}') center / cover no-repeat;"></div>
                </div>
                <div class="carousel-caption d-md-block">
                    <div class="p-3 carousel-caption-bg rounded">
                        <h2 class="display-6 mb-2">New Arrivals</h2>
                        <p class="mb-3">Curated picks just for you</p>
                        <a href="{{ route('frontend.shop.index') }}" class="btn btn-sm" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">View Collection</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeHero" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeHero" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 mb-1">Shop by Category</h2>
            <p class="text-muted">Find exactly what you're looking for</p>
        </div>
        @php
            $homeCategories = \App\Models\Category::active()
                ->orderBy('name','asc')
                ->get();
        @endphp
        <div class="row g-4" id="categories-grid">
            @forelse($homeCategories as $category)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card category-card h-100 bw-card">
                        <div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center">
                            @if(!empty($category->image))
                                <div class="w-100 h-100" style="background: url('{{ asset('category/' . $category->image) }}') center / cover no-repeat;"></div>
                            @else
                                <i class="fas fa-tag text-muted"></i>
                            @endif
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text small text-muted">{{ $category->description ?: 'Explore our collection' }}</p>
                            <a href="{{ route('frontend.shop.index') }}?category={{ $category->id }}" class="btn btn-sm" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Shop Now</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">No categories available.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 mb-1">Featured Products</h2>
            <p class="text-muted">Handpicked items just for you</p>
        </div>
        @php
            $featuredProducts = \App\Models\Product::where('is_active', true)
                ->latest()
                ->take(8)
                ->get();
        @endphp
        @if($featuredProducts->count())
            <div class="row g-4 mb-3">
                @foreach($featuredProducts as $product)
                    <div class="col-12 col-md-6 col-lg-3">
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
                @endforeach
            </div>
        @endif
        <div class="row g-4"></div>
        <div class="text-center mt-4">
            <a href="{{ route('frontend.shop.index') }}" class="btn" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">View All Products</a>
        </div>
    </div>
</section>

@endsection
