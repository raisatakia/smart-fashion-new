@extends('backend.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $totalProducts = \App\Models\Product::count();
    $totalOrders = \App\Models\Order::count();
    $totalCustomers = \App\Models\User::where('role', 'customer')->count();
    $totalSales = \App\Models\Order::sum('total_amount');
    $recentOrders = \App\Models\Order::with('user')->latest()->take(10)->get();
@endphp

<div class="container-fluid">
    <div class="mb-3">
        <div class="section-heading">Overview</div>
        <div class="section-sub">Key metrics at a glance</div>
    </div>
    <div class="row g-3 align-items-stretch">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="text-muted small">Total Products</div>
                    <div class="text-muted"><i class="fa-solid fa-box"></i></div>
                </div>
                <div class="display-6 m-0">{{ number_format($totalProducts) }}</div>
                <div class="section-sub mt-1">Inventory overview</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="text-muted small">Total Orders</div>
                    <div class="text-muted"><i class="fa-solid fa-bag-shopping"></i></div>
                </div>
                <div class="display-6 m-0">{{ number_format($totalOrders) }}</div>
                <div class="section-sub mt-1">All-time orders</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="text-muted small">Total Customers</div>
                    <div class="text-muted"><i class="fa-solid fa-user"></i></div>
                </div>
                <div class="display-6 m-0">{{ number_format($totalCustomers) }}</div>
                <div class="section-sub mt-1">Registered users</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="text-muted small">Total Sales</div>
                    <div class="text-muted"><i class="fa-solid fa-chart-line"></i></div>
                </div>
                <div class="display-6 m-0">${{ number_format($totalSales, 2) }}</div>
                <div class="section-sub mt-1">Gross revenue</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="section-heading">Quick Actions</div>
                        <div class="section-sub">Create and manage essentials</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('backend.products.create') }}" class="btn btn-theme"><i class="fa-solid fa-plus me-1"></i>Add Product</a>
                    <a href="{{ route('backend.categories.create') }}" class="btn btn-outline-theme"><i class="fa-solid fa-plus me-1"></i>Add Category</a>
                    <a href="{{ route('backend.orders.index') }}" class="btn btn-outline-theme"><i class="fa-solid fa-list me-1"></i>View Orders</a>
                    <a href="{{ route('backend.products.index') }}" class="btn btn-outline-theme"><i class="fa-solid fa-box me-1"></i>Manage Products</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card-modern mt-4">
        <div class="p-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="section-heading">Recent Orders</div>
                <div class="section-sub">Latest 10 orders</div>
            </div>
            <a href="{{ route('backend.orders.index') }}" class="btn btn-outline-theme btn-sm">View all</a>
        </div>
        <div class="p-0" style="background:var(--neutral-100)">
            <div class="table-responsive">
                <table class="table m-0">
                    <thead style="background:#fff;">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                                <td>${{ number_format($order->total_amount, 2) }}</td>
                                <td><span class="badge @if($order->status==='pending') bg-warning text-dark @elseif($order->status==='processing') bg-secondary @elseif($order->status==='shipped') bg-primary @elseif($order->status==='delivered') bg-success @else bg-danger @endif">{{ ucfirst($order->status ?? 'pending') }}</span></td>
                                <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No recent orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex flex-wrap gap-2">
        <a href="{{ route('backend.products.index') }}" class="btn btn-theme">Manage Products</a>
        <a href="{{ route('backend.orders.index') }}" class="btn btn-outline-theme">View Orders</a>
        <a href="{{ route('backend.categories.index') }}" class="btn btn-theme">Manage Categories</a>
    </div>
</div>
@endsection
