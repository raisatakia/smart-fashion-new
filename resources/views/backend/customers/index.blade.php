@extends('backend.layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Customers</h1>
    </div>
    <div class="card border shadow-sm">
        <div class="card-body p-0">
            @if($customers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Orders</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                                <tr>
                                    <td>{{ $customer->id }}</td>
                                    <td class="fw-semibold">{{ $customer->name }}</td>
                                    <td>{{ $customer->email }}</td>
                                    <td>{{ $customer->phone ?: 'N/A' }}</td>
                                    <td><span class="badge bg-secondary">{{ $customer->orders_count }}</span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <a href="{{ route('backend.customers.show', $customer) }}" class="btn btn-sm btn-dark">View</a>
                                            <form method="POST" action="{{ route('backend.customers.status', $customer) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="is_active" value="{{ $customer->is_active ? 0 : 1 }}">
                                                <button type="submit" class="btn btn-sm btn-secondary">{{ $customer->is_active ? 'Deactivate' : 'Activate' }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $customers->links() }}</div>
            @else
                <div class="text-center p-5">
                    <div class="display-6 text-muted mb-2"><i class="fas fa-users"></i></div>
                    <h5>No customers found</h5>
                    <p class="text-muted">Customers will appear here when they register.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

