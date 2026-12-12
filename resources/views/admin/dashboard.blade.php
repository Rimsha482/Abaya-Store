@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="font-cinzel fw-bold mb-1">Alrimsh Admin Dashboard</h2>
        <p class="text-muted mb-0">Store overview for Alrimsh Abaya Store — Gulgasht Boutique Plaza, Multan</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('abayas.create') }}" class="btn btn-warning fw-bold">
            <i class="bi bi-plus-circle me-1"></i> New Abaya
        </a>
        <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary">
            <i class="bi bi-folder-plus me-1"></i> New Category
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold mb-1">Total Revenue</div>
                <h3 class="fw-bold font-cinzel text-success mb-0">Rs. {{ number_format($totalRevenue) }}</h3>
                <small class="text-muted">Active non-cancelled orders</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold mb-1">Customer Orders</div>
                <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
                <small class="text-warning fw-semibold">{{ $pendingOrders }} Pending</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold mb-1">Abayas in Catalog</div>
                <h3 class="fw-bold mb-0">{{ $totalAbayas }}</h3>
                <small class="text-danger fw-semibold">{{ $onSaleCount }} On Flash Sale</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold mb-1">Registered Customers</div>
                <h3 class="fw-bold mb-0">{{ $totalCustomers }}</h3>
                <small class="text-muted">{{ $totalCategories }} Categories</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Customer Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-warning">Manage All Orders</a>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-bold">{{ $order->reference }}</td>
                                <td>
                                    {{ $order->customer_name }}<br>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td class="small">
                                    @if($order->items->count() > 0)
                                        {{ $order->items->count() }} item(s) — {{ $order->items->first()->abaya_title }}
                                    @else
                                        {{ $order->abaya->title ?? 'Abaya' }} ({{ $order->size }})
                                    @endif
                                </td>
                                <td class="fw-bold">Rs. {{ number_format($order->total_amount) }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'Delivered' ? 'bg-success' : ($order->status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No orders placed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock Alerts</h5>
            </div>
            <div class="card-body">
                @forelse($lowStockAbayas as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $item->title }}</div>
                            <small class="text-muted">Rs. {{ number_format($item->effective_price) }}</small>
                        </div>
                        <a href="{{ route('abayas.edit', $item->id) }}" class="badge bg-danger text-decoration-none">
                            {{ $item->stock }} left
                        </a>
                    </div>
                @empty
                    <p class="text-muted small mb-0 text-center py-3">All abayas have healthy stock levels.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
