@extends('backend.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Orders</h1>
    </div>
    <div class="card border shadow-sm">
        <div class="card-body p-0">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->order_number }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                                        <div class="text-muted small">{{ $order->customer_email }}</div>
                                    </td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('backend.orders.show', $order) }}" class="btn btn-sm btn-dark">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $orders->links() }}</div>
            @else
                <div class="text-center p-5">
                    <div class="display-6 text-muted mb-2"><i class="fas fa-shopping-cart"></i></div>
                    <h5>No orders found</h5>
                    <p class="text-muted">Orders will appear here when customers make purchases.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

