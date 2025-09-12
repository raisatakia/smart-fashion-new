@extends('frontend.layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <h1 class="h3 mb-1">My Orders</h1>
        <p class="text-muted">Track and manage your orders</p>
    </div>

    @if($orders->count() > 0)
        <div class="row g-3">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card border rounded-lg">
                        <div class="card-body d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="d-flex align-items-center justify-content-center" style="width:48px;height:48px;border-radius:999px;border:1px solid #e9ecef;">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Order #{{ $order->order_number }}</div>
                                    <div class="text-muted small">{{ $order->created_at->format('M d, Y') }} • {{ $order->orderItems->count() }} item(s)</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge @if($order->status === 'pending') bg-warning text-dark @elseif($order->status === 'processing') bg-secondary @elseif($order->status === 'shipped') bg-primary @elseif($order->status === 'delivered') bg-success @elseif($order->status === 'cancelled') bg-danger @else bg-secondary @endif">{{ ucfirst($order->status) }}</span>
                                <div class="text-end">
                                    <div class="fw-semibold">${{ number_format($order->total_amount, 2) }}</div>
                                </div>
                                <a href="{{ route('frontend.orders.show', $order) }}" class="btn btn-outline-brand btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
    @else
        <div class="text-center py-5">
            <div class="display-6 text-muted mb-3"><i class="fas fa-shopping-bag"></i></div>
            <h5 class="mb-1">No orders yet</h5>
            <p class="text-muted">Start shopping to see your orders here</p>
            <a href="{{ route('frontend.shop.index') }}" class="btn btn-brand">Start Shopping</a>
        </div>
    @endif
</div>
@endsection



