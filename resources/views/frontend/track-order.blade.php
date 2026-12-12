@extends('layouts.frontend')

@section('title', 'Track Your Order | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="surface-card p-4 p-md-5 mb-4 text-center">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2">LIVE ORDER STATUS</span>
                <h1 class="font-cinzel fw-bold mb-2">Track Your Order</h1>
                <p class="text-muted mb-4">Enter your Order Reference (e.g. <strong>ALM-XXXXXX</strong>) or Phone Number used at checkout.</p>

                <form action="{{ route('track.order') }}" method="GET" class="d-flex gap-2 max-w-md mx-auto" style="max-width: 520px;">
                    <input type="text" name="query" class="form-control form-control-lg rounded-pill px-4" value="{{ request('query') }}" placeholder="Order # or Phone (e.g. 0300-0000000)" required>
                    <button type="submit" class="btn btn-gold rounded-pill px-4 fw-bold">Track</button>
                </form>
            </div>

            @if($searched)
                @forelse($orders as $order)
                    <div class="surface-card p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
                            <div>
                                <h5 class="font-cinzel fw-bold mb-0">{{ $order->reference }}</h5>
                                <small class="text-muted">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</small>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 {{ $order->status === 'Delivered' ? 'bg-success' : ($order->status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="row small mb-3">
                            <div class="col-sm-6">
                                <strong>Customer:</strong> {{ $order->customer_name }}<br>
                                <strong>Phone:</strong> {{ $order->phone }}
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <strong>Address:</strong> {{ $order->address }}@if($order->city), {{ $order->city }}@endif<br>
                                <strong>Total:</strong> <span class="fw-bold font-cinzel">Rs. {{ number_format($order->total_amount) }}</span>
                            </div>
                        </div>

                        @if($order->items->count() > 0)
                            <div class="p-3 rounded-3 border" style="background-color: var(--bg-subtle);">
                                @foreach($order->items as $item)
                                    <div class="d-flex justify-content-between small">
                                        <span>{{ $item->abaya_title }} (Size {{ $item->size }} &times; {{ $item->quantity }})</span>
                                        <span class="fw-semibold">Rs. {{ number_format($item->subtotal) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($order->abaya)
                            <div class="p-3 rounded-3 border small" style="background-color: var(--bg-subtle);">
                                {{ $order->abaya->title }} (Size {{ $order->size }})
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="surface-card p-4 text-center">
                        <i class="bi bi-search text-muted fs-1"></i>
                        <h5 class="mt-2 fw-bold">No matching orders found</h5>
                        <p class="text-muted small mb-0">Please check your Order Reference or phone number and try again.</p>
                    </div>
                @endforelse
            @endif
        </div>
    </div>
</div>
@endsection
