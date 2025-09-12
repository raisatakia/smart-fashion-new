@extends('backend.layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div>
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 m-0">Reports</h1>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border shadow-sm bg-white">
                <div class="card-body">
                    <div class="text-muted small">Total Sales</div>
                    <div class="display-6">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border shadow-sm bg-white">
                <div class="card-body">
                    <div class="text-muted small">Orders Today</div>
                    <div class="display-6">{{ number_format($stats['orders_today'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border shadow-sm bg-white">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <div class="display-6">{{ number_format($stats['total_orders'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border shadow-sm bg-white">
                <div class="card-body">
                    <div class="text-muted small">Total Customers</div>
                    <div class="display-6">{{ number_format($stats['total_customers'] ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm bg-white mt-4">
        <div class="card-header bg-white">Sales Report</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped m-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Orders</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthlySales as $row)
                            <tr>
                                <td>{{ $row->date ?? ($row->month ?? '') }}</td>
                                <td>{{ $row->orders ?? 0 }}</td>
                                <td>${{ number_format($row->revenue ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No sales data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm bg-white mt-4">
        <div class="card-header bg-white">Top Product</div>
        <div class="card-body">
            @if($topProducts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Sold</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                                <tr>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? 'No Category' }}</td>
                                    <td>{{ $product->order_items_count }}</td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted">No sales data yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection

