@php
    $cartItems = $cart ?? session('cart', []);
    $subtotal = 0;
    $savings = 0;
    foreach ($cartItems as $item) {
        $qty = (int) ($item['quantity'] ?? 1);
        $price = (float) ($item['price'] ?? 0);
        $orig = (float) ($item['original_price'] ?? $price);
        $subtotal += $price * $qty;
        $savings += max(0, ($orig - $price) * $qty);
    }
    $freeShippingTarget = 5000;
    $remainingForFree = max(0, $freeShippingTarget - $subtotal);
    $progressPercent = $subtotal >= $freeShippingTarget ? 100 : min(100, round(($subtotal / $freeShippingTarget) * 100));
@endphp

@if(count($cartItems) > 0)
    <!-- Free Shipping Progress Bar -->
    <div class="p-3 rounded-3 mb-3 border" style="background-color: var(--bg-subtle);">
        <div class="d-flex justify-content-between align-items-center small mb-1">
            @if($remainingForFree == 0)
                <span class="text-success fw-semibold"><i class="bi bi-truck me-1"></i> You unlocked FREE Express Shipping!</span>
            @else
                <span>Add <strong>Rs. {{ number_format($remainingForFree) }}</strong> more for Free Shipping</span>
            @endif
            <span class="fw-bold">{{ $progressPercent }}%</span>
        </div>
        <div class="progress" style="height: 6px;">
            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $progressPercent }}%"></div>
        </div>
    </div>

    <div class="cart-items-list flex-grow-1 overflow-y-auto mb-3 pe-1">
        @foreach($cartItems as $itemKey => $item)
            <div class="d-flex align-items-start gap-3 py-3 border-bottom">
                <div style="width: 70px; height: 88px; flex-shrink: 0; border-radius: 10px; overflow: hidden; background-color: var(--bg-subtle);">
                    @if(!empty($item['image']))
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif
                </div>

                <div class="flex-grow-1 min-w-0">
                    <h6 class="mb-1 fw-bold fs-6 text-truncate">{{ $item['title'] }}</h6>
                    <div class="text-muted small mb-2">
                        Size: <span class="badge bg-secondary-subtle text-body border">{{ $item['size'] }}</span>
                        @if(!empty($item['color']))
                            <span class="ms-1">• {{ $item['color'] }}</span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold">Rs. {{ number_format($item['price']) }}</span>
                            @if(!empty($item['is_on_sale']))
                                <small class="text-muted text-decoration-line-through ms-1">Rs. {{ number_format($item['original_price']) }}</small>
                            @endif
                        </div>

                        <!-- Quantity Stepper -->
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-cart-qty" data-key="{{ $itemKey }}" data-action="decrease" title="Decrease">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="btn btn-outline-secondary disabled fw-bold text-body px-2" style="opacity: 1;">
                                {{ $item['quantity'] }}
                            </span>
                            <button type="button" class="btn btn-outline-secondary btn-cart-qty" data-key="{{ $itemKey }}" data-action="increase" title="Increase">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-2 text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none btn-cart-remove" data-key="{{ $itemKey }}">
                            <i class="bi bi-trash3 me-1"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="cart-summary border-top pt-3">
        @if($savings > 0)
            <div class="d-flex justify-content-between mb-1 text-success small fw-semibold">
                <span><i class="bi bi-tag-fill me-1"></i> Sale Savings</span>
                <span>- Rs. {{ number_format($savings) }}</span>
            </div>
        @endif
        <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Subtotal</span>
            <strong class="fs-5 font-cinzel">Rs. {{ number_format($subtotal) }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-3 small text-muted">
            <span>Shipping</span>
            <span class="{{ $remainingForFree == 0 ? 'text-success fw-bold' : '' }}">
                {{ $remainingForFree == 0 ? 'FREE' : 'Rs. 250' }}
            </span>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('checkout.index') }}" class="btn btn-gold py-2 fw-bold">
                <i class="bi bi-bag-check me-2"></i> Proceed to Checkout
            </a>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm">
                View Full Shopping Bag
            </a>
        </div>
    </div>
@else
    <div class="text-center py-5 my-auto">
        <div class="mb-3">
            <i class="bi bi-bag-x text-muted" style="font-size: 3.5rem;"></i>
        </div>
        <h5 class="fw-bold">Your shopping bag is empty</h5>
        <p class="text-muted small mb-4">Explore Alrimsh Abaya Store's luxury modest collection and seasonal sale offers.</p>
        <a href="{{ route('shop') }}" class="btn btn-gold px-4 py-2 rounded-pill" data-bs-dismiss="offcanvas">
            Browse Abayas
        </a>
    </div>
@endif
