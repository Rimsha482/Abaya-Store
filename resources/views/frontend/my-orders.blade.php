@extends('layouts.frontend')

@section('title', 'My Orders | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="font-cinzel fw-bold mb-1">My Account & Orders</h1>
            <p class="text-muted mb-0">Signed in as <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
        </div>
        <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-4 fw-bold">
            <i class="bi bi-bag-plus me-1"></i> Shop More Abayas
        </a>
    </div>

    <div class="surface-card p-4">
        @forelse($orders as $order)
            <div class="p-3 rounded-4 border mb-3" style="background-color: var(--bg-subtle);">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                    <div>
                        <span class="font-cinzel fw-bold fs-6">{{ $order->reference }}</span>
                        <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill {{ $order->status === 'Delivered' ? 'bg-success' : ($order->status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ $order->status }}
                        </span>
                        <span class="fw-bold font-cinzel">Rs. {{ number_format($order->total_amount) }}</span>
                    </div>
                </div>

                @if($order->items->count() > 0)
                    <ul class="list-unstyled small mb-0">
                        @foreach($order->items as $item)
                            <li>• {{ $item->abaya_title }} — Size {{ $item->size }} &times; {{ $item->quantity }} (Rs. {{ number_format($item->subtotal) }})</li>
                        @endforeach
                    </ul>
                @elseif($order->abaya)
                    <div class="small">• {{ $order->abaya->title }} — Size {{ $order->size }}</div>
                @endif
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-bag-x text-muted fs-1"></i>
                <h5 class="mt-3 fw-bold">You haven't placed any orders yet</h5>
                <p class="text-muted small mb-3">Explore our latest modest designs and enjoy Cash on Delivery across Pakistan.</p>
                <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-4">Start Shopping</a>
            </div>
        @endforelse

        @if($orders->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
