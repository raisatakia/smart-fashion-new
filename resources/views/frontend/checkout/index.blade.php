@extends('frontend.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <h1 class="h3 mb-1">Checkout</h1>
        <p class="text-muted">Complete your order</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('frontend.checkout.store') }}">
                @csrf
                <div class="card mb-3 border rounded-lg">
                    <div class="card-body">
                        <h5 class="card-title">Shipping Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="shipping_name" class="form-label">Full Name</label>
                                <input type="text" id="shipping_name" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name ?? '') }}" class="form-control @error('shipping_name') is-invalid @enderror" required>
                                @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="shipping_email" class="form-label">Email</label>
                                <input type="email" id="shipping_email" name="shipping_email" value="{{ old('shipping_email', auth()->user()->email ?? '') }}" class="form-control @error('shipping_email') is-invalid @enderror" required>
                                @error('shipping_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="shipping_phone" class="form-label">Phone</label>
                                <input type="text" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone ?? '') }}" class="form-control @error('shipping_phone') is-invalid @enderror">
                                @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="shipping_address" class="form-label">Address</label>
                                <input type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" class="form-control @error('shipping_address') is-invalid @enderror" required>
                                @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="shipping_city" class="form-label">City</label>
                                <input type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" class="form-control @error('shipping_city') is-invalid @enderror" required>
                                @error('shipping_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="shipping_state" class="form-label">District</label>
                                <input type="text" id="shipping_state" name="shipping_state" value="{{ old('shipping_state') }}" class="form-control @error('shipping_state') is-invalid @enderror" required>
                                @error('shipping_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="shipping_zip" class="form-label">Post Code</label>
                                <input type="text" id="shipping_zip" name="shipping_zip" value="{{ old('shipping_zip') }}" class="form-control @error('shipping_zip') is-invalid @enderror" required>
                                @error('shipping_zip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-3 border rounded-lg">
                    <div class="card-body">
                        <h5 class="card-title">Payment Method</h5>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" id="payment_cod" name="payment_method" value="cod" checked>
                            <label class="form-check-label" for="payment_cod">Cash on Delivery</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="payment_stripe" name="payment_method" value="stripe">
                            <label class="form-check-label" for="payment_stripe">Credit Card (Stripe)</label>
                        </div>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-brand btn-lg">Place Order</button>
                </div>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card border rounded-lg position-sticky" style="top: 1rem;">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div class="vstack gap-2">
                        @foreach($cartItems as $item)
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded" style="width:48px;height:48px;overflow:hidden;border:1px solid #e9ecef;">
                                    @if($item->product && $item->product->first_image_url)
                                        <img src="{{ $item->product->first_image_url }}" alt="{{ $item->product->name }}" style="width:100%;height:100%;object-fit:cover;">
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small fw-semibold">{{ $item->product->name }}</div>
                                    <div class="small text-muted">Qty: {{ $item->quantity }}</div>
                                </div>
                                <div class="small fw-semibold">${{ number_format($item->total_price, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between small"><span class="text-muted">Subtotal:</span><span>${{ number_format($cartItems->sum('total_price'), 2) }}</span></div>
                    <div class="d-flex justify-content-between small"><span class="text-muted">Delivery (BD):</span><span>৳100</span></div>
                    <div class="d-flex justify-content-between small"><span class="text-muted">VAT (0%):</span><span>৳0</span></div>
                    <hr>
                    @php $subtotal = $cartItems->sum('total_price'); $delivery = 100; $total = $subtotal + $delivery; @endphp
                    <div class="d-flex justify-content-between fw-semibold"><span>Total:</span><span>৳{{ number_format($total, 2) }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

