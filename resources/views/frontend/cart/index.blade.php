@extends('frontend.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <h1 class="h3 mb-1">Shopping Cart</h1>
        <p class="text-muted">Review your items before checkout</p>
    </div>
    
    @php
        $cartItems = \App\Models\Cart::with('product')
            ->where(function($query) {
                if (auth()->check()) {
                    $query->where('user_id', auth()->id());
                } else {
                    $query->where('session_id', session()->getId());
                }
            })
            ->get();
            
        $subtotal = 0;
        foreach($cartItems as $item) {
            $subtotal += $item->price * $item->quantity;
        }
        $shipping = $subtotal > 50 ? 0 : 10;
        $tax = $subtotal * 0.08;
        $total = $subtotal + $shipping + $tax;
    @endphp
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border rounded-lg">
                <div class="card-header bg-white">Cart Items</div>
                <div class="card-body">
                    @if(count($cartItems) > 0)
                        @foreach($cartItems as $item)
                            <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-center" style="width:80px;height:80px;border-radius:.5rem;border:1px solid #e9ecef;">
                                    @if($item->product->first_image_url ?? false)
                                        <img src="{{ $item->product->first_image_url }}" alt="{{ $item->product->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:.5rem;"/>
                                    @else
                                        <i class="fas fa-image text-muted"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $item->product->name ?? 'Product' }}</div>
                                    <div class="text-muted small">SKU: {{ $item->product->sku ?? '-' }}</div>
                                    <div class="text-muted small">${{ number_format($item->price, 2) }} each</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <form method="POST" action="{{ route('frontend.cart.update', $item->id) }}" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">-</button>
                                    </form>
                                    <span class="min-width-2 text-center">{{ $item->quantity }}</span>
                                    <form method="POST" action="{{ route('frontend.cart.update', $item->id) }}" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                                    </form>
                                </div>
                                <div class="text-end" style="min-width: 90px;">
                                    <div class="fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</div>
                                    <form method="POST" action="{{ route('frontend.cart.destroy', $item->id) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0 small" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash me-1"></i>Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <div class="display-6 text-muted mb-3"><i class="fas fa-shopping-cart"></i></div>
                            <h5 class="mb-1">Your cart is empty</h5>
                            <p class="text-muted">Start shopping to add items to your cart</p>
                            <a href="{{ route('frontend.shop.index') }}" class="btn" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Start Shopping</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border rounded-lg position-sticky" style="top: 1rem;">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Subtotal:</span><span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Shipping:</span><span>${{ number_format($shipping, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Tax:</span><span>${{ number_format($tax, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-semibold mb-3">
                        <span>Total:</span><span>${{ number_format($total, 2) }}</span>
                    </div>
                    @if(count($cartItems) > 0)
                        <a href="{{ route('frontend.checkout.index') }}" class="btn w-100 mb-2" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Proceed to Checkout</a>
                    @endif
                    <a href="{{ route('frontend.shop.index') }}" class="btn w-100" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
