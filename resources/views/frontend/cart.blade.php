@extends('layouts.frontend')

@section('title', 'Shopping Bag | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="font-cinzel fw-bold mb-1">Your Shopping Bag</h1>
            <p class="text-muted mb-0">Review your selected abayas before proceeding to checkout.</p>
        </div>
        @if(count($cart) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear all items from your shopping bag?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-trash3 me-1"></i> Clear Bag
                </button>
            </form>
        @endif
    </div>

    @if(count($cart) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="surface-card p-3 p-md-4">
                    @foreach($cart as $key => $item)
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 85px; height: 105px; flex-shrink: 0; border-radius: 12px; overflow: hidden; background-color: var(--bg-subtle);">
                                    @if(!empty($item['image']))
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('product.show', $item['id']) }}" class="text-reset text-decoration-none fw-bold fs-6 d-block mb-1">
                                        {{ $item['title'] }}
                                    </a>
                                    <div class="text-muted small mb-2">
                                        Size: <span class="badge bg-secondary-subtle text-body border">{{ $item['size'] }}</span>
                                        @if(!empty($item['fabric']))
                                            <span class="ms-2">• {{ $item['fabric'] }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="fw-bold">Rs. {{ number_format($item['price']) }}</span>
                                        @if(!empty($item['is_on_sale']))
                                            <small class="text-muted text-decoration-line-through ms-1">Rs. {{ number_format($item['original_price']) }}</small>
                                            <span class="badge bg-danger ms-1">{{ $item['discount_percent'] }}% OFF</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3">
                                <!-- Quantity Form -->
                                <div class="d-flex align-items-center gap-1">
                                    <form action="{{ route('cart.update', $key) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-dash"></i></button>
                                    </form>
                                    <span class="px-3 fw-bold">{{ $item['quantity'] }}</span>
                                    <form action="{{ route('cart.update', $key) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus"></i></button>
                                    </form>
                                </div>

                                <div class="text-end" style="min-width: 100px;">
                                    <div class="fw-bold font-cinzel">Rs. {{ number_format($item['price'] * $item['quantity']) }}</div>
                                </div>

                                <form action="{{ route('cart.remove', $key) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-danger" title="Remove">
                                        <i class="bi bi-x-circle fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="surface-card p-4 sticky-top" style="top: 90px;">
                    <h5 class="font-cinzel fw-bold pb-3 border-bottom mb-3">Order Summary</h5>

                    @if($savings > 0)
                        <div class="d-flex justify-content-between mb-2 text-success fw-semibold">
                            <span>Sale Discount Savings</span>
                            <span>- Rs. {{ number_format($savings) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rs. {{ number_format($subtotal) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="{{ $shippingFee == 0 ? 'text-success fw-bold' : '' }}">
                            {{ $shippingFee == 0 ? 'FREE' : 'Rs. ' . number_format($shippingFee) }}
                        </span>
                    </div>

                    <div class="border-top pt-3 mb-4 d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-5">Estimated Total</span>
                        <span class="fs-4 fw-bold font-cinzel text-warning">Rs. {{ number_format($grandTotal) }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout.index') }}" class="btn btn-gold py-3 rounded-pill fw-bold">
                            <i class="bi bi-lock-fill me-2"></i> Proceed to Checkout
                        </a>
                        <a href="{{ route('shop') }}" class="btn btn-outline-secondary py-2 rounded-pill">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="surface-card p-5 text-center">
            <i class="bi bi-bag text-muted" style="font-size: 4rem;"></i>
            <h3 class="font-cinzel fw-bold mt-3">Your Shopping Bag is Empty</h3>
            <p class="text-muted mb-4">Browse our luxury modest collection or flash sale deals to add items.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('shop') }}" class="btn btn-gold px-4 py-2 rounded-pill fw-bold">Shop All Abayas</a>
                <a href="{{ route('sale') }}" class="btn btn-outline-danger px-4 py-2 rounded-pill fw-bold">View Sale Deals</a>
            </div>
        </div>
    @endif
</div>
@endsection
