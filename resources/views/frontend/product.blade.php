@extends('layouts.frontend')

@section('title', $abaya->title . ' | Alrimsh Abaya Store')

@section('content')
<div class="container py-5 product-detail-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop', ['category' => $abaya->category_id]) }}" class="text-decoration-none">{{ $abaya->category->name ?? 'Collection' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $abaya->title }}</li>
        </ol>
    </nav>

    <div class="surface-card p-4 p-lg-5 mb-5">
        <div class="row g-5">
            <!-- Left: Product Image -->
            <div class="col-lg-5">
                <div class="position-relative rounded-4 overflow-hidden border" style="background-color: var(--bg-subtle);">
                    @if($abaya->is_on_sale)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger px-3 py-2 rounded-pill fs-6 shadow">
                            <i class="bi bi-lightning-fill me-1"></i> {{ $abaya->discount_percentage }}% OFF
                        </span>
                    @endif

                    @if($abaya->image)
                        <img src="{{ asset('storage/' . $abaya->image) }}" class="img-fluid w-100" style="max-height: 580px; object-fit: cover; object-position: top;" alt="{{ $abaya->title }}">
                    @else
                        <img src="https://placehold.co/550x650/1d1a16/c5a059?text={{ urlencode($abaya->title) }}" class="img-fluid w-100" alt="{{ $abaya->title }}">
                    @endif
                </div>
            </div>

            <!-- Right: Details, Add to Cart & Quick COD Order -->
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-dark text-white rounded-pill px-3 py-2">{{ $abaya->category->name ?? 'Abaya' }}</span>
                    @if($abaya->badge)
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">{{ $abaya->badge }}</span>
                    @endif
                    @if($abaya->stock > 0)
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i> In Stock ({{ $abaya->stock }} available)
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">Out of Stock</span>
                    @endif
                </div>

                <h1 class="font-cinzel fw-bold display-6 mb-3">{{ $abaya->title }}</h1>

                <!-- Price Display -->
                <div class="d-flex align-items-baseline gap-3 mb-3">
                    <span class="fs-2 fw-bold font-cinzel {{ $abaya->is_on_sale ? 'text-danger' : '' }}">
                        Rs. {{ number_format($abaya->effective_price) }}
                    </span>
                    @if($abaya->is_on_sale)
                        <span class="fs-5 text-muted text-decoration-line-through">
                            Rs. {{ number_format($abaya->price) }}
                        </span>
                        <span class="badge bg-danger-subtle text-danger">
                            Save Rs. {{ number_format($abaya->price - $abaya->sale_price) }}
                        </span>
                    @endif
                </div>

                <p class="text-muted mb-4" style="line-height: 1.75;">
                    {{ $abaya->description ?? 'Tailored with precision at Alrimsh Abaya Store using breathable, luxury modest fabrics with complimentary matching hijab.' }}
                </p>

                <!-- Specs Table -->
                <div class="row g-2 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--bg-subtle);">
                            <small class="text-muted d-block">Fabric</small>
                            <strong>{{ $abaya->fabric ?? 'Korean Nida' }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--bg-subtle);">
                            <small class="text-muted d-block">Color</small>
                            <strong>{{ $abaya->color ?? 'Classic Black' }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--bg-subtle);">
                            <small class="text-muted d-block">Payment</small>
                            <strong>COD / Pickup</strong>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Controls -->
                <div class="p-4 rounded-4 border mb-4" style="background-color: var(--bg-subtle);">
                    <div class="row g-3 align-items-end">
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">Select Size</label>
                            <select name="size" class="form-select product-quick-size" id="detailSizeSelect">
                                @foreach($abaya->size_list as $size)
                                    <option value="{{ $size }}">Size {{ $size }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">Quantity</label>
                            <input type="number" class="form-control product-qty-input" value="1" min="1" max="{{ max(1, $abaya->stock) }}">
                        </div>
                        <div class="col-sm-6">
                            <button type="button"
                                    class="btn btn-gold w-100 py-3 rounded-pill fw-bold btn-add-to-cart"
                                    data-product-id="{{ $abaya->id }}"
                                    data-product-title="{{ $abaya->title }}"
                                    {{ $abaya->stock <= 0 ? 'disabled' : '' }}>
                                <i class="bi bi-bag-plus me-2"></i> Add to Shopping Bag
                            </button>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('cart.index') }}" class="btn btn-dark-luxury w-100 py-3 rounded-pill fw-bold">
                                <i class="bi bi-bag-check me-2"></i> View Bag & Checkout
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Direct COD Order Collapse -->
                <div class="border rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-cinzel fw-bold mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i> Quick 1-Step COD Order</h5>
                        <span class="badge bg-secondary-subtle text-body">No Account Required</span>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="abaya_id" value="{{ $abaya->id }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Size *</label>
                                <select name="size" class="form-select" required>
                                    @foreach($abaya->size_list as $size)
                                        <option value="{{ $size }}">Size {{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Quantity *</label>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ max(1, $abaya->stock) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name *</label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', Auth::user()->name ?? '') }}" placeholder="Your full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">WhatsApp / Phone *</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', Auth::user()->phone ?? '') }}" placeholder="0300-1234567" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">City *</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', Auth::user()->city ?? '') }}" placeholder="e.g. Multan" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Complete Delivery Address *</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', Auth::user()->address ?? '') }}" placeholder="House #, Street, Area" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark-luxury w-100 mt-3 py-2 rounded-pill fw-bold" {{ $abaya->stock <= 0 ? 'disabled' : '' }}>
                            Confirm Instant Order (Rs. {{ number_format($abaya->effective_price) }})
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Abayas -->
    @if($relatedProducts->count() > 0)
        <div class="mt-5">
            <h3 class="font-cinzel fw-bold mb-4">You May Also Love</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $rel)
                    <div class="col-12 col-sm-6 col-lg-3">
                        @include('partials.product-card', ['product' => $rel])
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
