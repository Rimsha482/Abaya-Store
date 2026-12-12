@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Customer Orders (Alrimsh Admin Panel)</h5>
        <span class="badge bg-warning text-dark">Total: {{ $orders->total() }}</span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer Info</th>
                    <th>Delivery Address</th>
                    <th>Abayas & Sizes</th>
                    <th>Payment & Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->reference }}</strong><br>
                            <small class="text-muted">{{ $order->created_at->format('d M, h:i A') }}</small>
                        </td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong><br>
                            <small class="text-muted">{{ $order->phone }}</small>
                        </td>
                        <td class="small">
                            {{ $order->address }}
                            @if($order->city)
                                <div class="text-muted">City: {{ $order->city }}</div>
                            @endif
                        </td>
                        <td>
                            @if($order->items->count() > 0)
                                @foreach($order->items as $item)
                                    <div class="small mb-1">
                                        <strong>{{ $item->abaya_title }}</strong>
                                        <span class="badge bg-secondary">Size: {{ $item->size }} &times; {{ $item->quantity }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="small">
                                    <strong>{{ $order->abaya->title ?? 'Deleted Abaya' }}</strong><br>
                                    <span class="badge bg-secondary">Size: {{ $order->size }}</span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">Rs. {{ number_format($order->total_amount) }}</div>
                            <span class="badge bg-info-subtle text-info border">{{ $order->payment_method ?? 'COD' }}</span>
                        </td>
                        <td>
                            <form action="{{ route('orders.status', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Confirmed" {{ $order->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No orders received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
