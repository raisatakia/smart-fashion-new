@extends('frontend.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-4">
    <div class="rounded-lg mb-4 p-3" style="background:#111;color:#fff;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="small text-uppercase" style="opacity:.8;">Order</div>
                <h1 class="h4 m-0">#{{ $order->order_number }}</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark">{{ $order->created_at->format('M d, Y') }}</span>
                <span class="badge @if($order->status === 'pending') bg-warning text-dark @elseif($order->status === 'processing') bg-secondary @elseif($order->status === 'shipped') bg-primary @elseif($order->status === 'delivered') bg-success @elseif($order->status === 'cancelled') bg-danger @else bg-secondary @endif">{{ ucfirst($order->status) }}</span>
                <a href="{{ route('frontend.orders.index') }}" class="btn btn-outline-light btn-sm">Back to Orders</a>
            </div>
        </div>
        <div class="mt-3" style="height:6px;background:#222;border-radius:999px;overflow:hidden;">
            @php
                $step = match($order->status){
                    'pending' => 1,
                    'processing' => 2,
                    'shipped' => 3,
                    'delivered' => 4,
                    default => 1,
                };
                $percent = [1=>20,2=>50,3=>80,4=>100][$step] ?? 20;
            @endphp
            <div style="height:100%;width: {{ $percent }}%;background:#fff;border-radius:999px;"></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border rounded-lg">
                <div class="card-body">
                    <h5 class="card-title">Order Items</h5>
                    @foreach($order->orderItems as $item)
                        <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                            <div style="width:64px;height:64px;border:1px solid #e9ecef;border-radius:10px;overflow:hidden;">
                                @php $img = optional($item->product)->first_image_url ?? null; @endphp
                                @if($img)
                                    <img src="{{ $img }}" alt="{{ $item->product_name }}" style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center w-100 h-100 text-muted"><i class="fas fa-image"></i></div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                <div class="text-muted small">SKU: {{ $item->product_sku }}</div>
                                <div class="text-muted small">Quantity: {{ $item->quantity }}</div>
                            </div>
                            <div class="text-end" style="min-width:120px;">
                                <div class="fw-semibold">${{ number_format($item->total_price, 2) }}</div>
                                <div class="text-muted small">${{ number_format($item->unit_price, 2) }} each</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border rounded-lg">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Subtotal:</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Shipping:</span><span>${{ number_format($order->shipping_amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Tax:</span><span>${{ number_format($order->tax_amount, 2) }}</span></div>
                    @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Discount:</span><span class="text-success">-${{ number_format($order->discount_amount, 2) }}</span></div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-semibold"><span>Total:</span><span>${{ number_format($order->total_amount, 2) }}</span></div>
                    <hr>
                    <div class="mb-2">
                        <div class="small text-muted mb-1">Shipping Address</div>
                        @if($order->shipping_address)
                            <div class="small">{{ $order->shipping_address['address'] ?? '' }}</div>
                            <div class="small">{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}</div>
                            <div class="small">{{ $order->shipping_address['country'] ?? '' }}</div>
                        @else
                            <div class="small text-muted">No shipping address provided</div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="small text-muted">Order Date: {{ $order->created_at->format('M d, Y \a\t g:i A') }}</div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-brand btn-sm d-inline-flex align-items-center gap-1 text-nowrap" onclick="window.print()"><i class="fa-solid fa-print"></i><span>Print</span></button>
                            <a class="btn btn-brand btn-sm d-inline-flex align-items-center gap-1 text-nowrap" href="{{ route('frontend.shop.index') }}"><i class="fa-solid fa-bag-shopping"></i><span>Shop More</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



