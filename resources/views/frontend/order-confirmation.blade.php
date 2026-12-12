@extends('layouts.frontend')

@section('title', 'Order Confirmed | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="surface-card p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success" style="width: 78px; height: 78px;">
                    <i class="bi bi-check-lg" style="font-size: 2.6rem;"></i>
                </div>

                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2">ORDER CONFIRMED</span>
                <h1 class="font-cinzel fw-bold mb-2">Thank You, {{ $order->customer_name }}!</h1>
                <p class="text-muted mb-4">
                    Your order <strong class="text-body">{{ $order->reference }}</strong> has been received by <strong>Alrimsh Abaya Store</strong>. Our team will verify and dispatch your parcel shortly.
                </p>

                <!-- Receipt Box -->
                <div class="text-start p-4 rounded-4 border mb-4" style="background-color: var(--bg-subtle);">
                    <div class="row g-3 mb-3 pb-3 border-bottom small">
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Order Reference</span>
                            <strong class="font-cinzel fs-6">{{ $order->reference }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Payment Method</span>
                            <strong>{{ $order->payment_method ?? 'COD' }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Status</span>
                            <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                        </div>
                    </div>

                    <div class="mb-3 small">
                        <span class="text-muted d-block">Delivery Address</span>
                        <strong>{{ $order->address }}@if($order->city), {{ $order->city }}@endif</strong>
                        <div class="text-muted">Phone: {{ $order->phone }}</div>
                    </div>

                    <h6 class="font-cinzel fw-bold mt-4 mb-2">Items Ordered</h6>
                    @if($order->items->count() > 0)
                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span>
                                    <strong>{{ $item->abaya_title }}</strong>
                                    <span class="text-muted">(Size {{ $item->size }} &times; {{ $item->quantity }})</span>
                                </span>
                                <span class="fw-bold">Rs. {{ number_format($item->subtotal) }}</span>
                            </div>
                        @endforeach
                    @elseif($order->abaya)
                        <div class="d-flex justify-content-between py-2 border-bottom small">
                            <span>
                                <strong>{{ $order->abaya->title }}</strong>
                                <span class="text-muted">(Size {{ $order->size }})</span>
                            </span>
                            <span class="fw-bold">Rs. {{ number_format($order->total_amount) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between pt-3 fw-bold fs-5">
                        <span>Total Amount</span>
                        <span class="font-cinzel text-warning">Rs. {{ number_format($order->total_amount) }}</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('shop') }}" class="btn btn-gold px-4 py-2 rounded-pill fw-bold">
                        Continue Shopping
                    </a>
                    <a href="{{ route('track.order', ['query' => $order->reference]) }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                        Track This Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
