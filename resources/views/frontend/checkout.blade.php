@extends('layouts.frontend')

@section('title', 'Checkout | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="font-cinzel fw-bold mb-1">Checkout</h1>
        <p class="text-muted mb-0">Complete your delivery details for Alrimsh Abaya Store.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Left: Shipping & Payment Info -->
            <div class="col-lg-7">
                <div class="surface-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h5 class="font-cinzel fw-bold mb-0">1. Delivery Details</h5>
                        @guest
                            <a href="{{ route('login') }}" class="small text-decoration-none">Already registered? Sign In</a>
                        @endguest
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Full Name *</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', Auth::user()->name ?? '') }}" placeholder="e.g. Rimsha Razzaq" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">WhatsApp / Mobile Number *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', Auth::user()->phone ?? '') }}" placeholder="0300-1234567" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">City *</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', Auth::user()->city ?? '') }}" placeholder="e.g. Multan, Lahore, Karachi" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Payment Method *</label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-select" required>
                                <option value="COD" {{ old('payment_method') == 'COD' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                                <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer / JazzCash / Easypaisa</option>
                                <option value="Boutique Pickup" {{ old('payment_method') == 'Boutique Pickup' ? 'selected' : '' }}>Self Pickup from Multan Boutique (Free)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Complete Street Address *</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="House #, Street, Sector / Mohalla, Landmark" required>{{ old('address', Auth::user()->address ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Order Notes / Stitching Request (Optional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any length customization or delivery instructions...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Boutique Address Box -->
                <div class="surface-card p-4">
                    <h6 class="font-cinzel fw-bold mb-2"><i class="bi bi-shop text-warning me-2"></i> Alrimsh Abaya Store Pickup Address</h6>
                    <p class="small text-muted mb-0">
                        Shop #14, Ground Floor, Gulgasht Boutique Plaza, Bosan Road, Multan, Pakistan • Mon – Sat (11:00 AM – 10:00 PM)
                    </p>
                </div>
            </div>

            <!-- Right: Cart Summary -->
            <div class="col-lg-5">
                <div class="surface-card p-4 sticky-top" style="top: 90px;">
                    <h5 class="font-cinzel fw-bold pb-3 border-bottom mb-3">2. Order Summary</h5>

                    <div class="mb-3" style="max-height: 300px; overflow-y: auto;">
                        @foreach($cart as $item)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="pe-2">
                                    <div class="fw-semibold small">{{ $item['title'] }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">
                                        Size {{ $item['size'] }} &times; {{ $item['quantity'] }}
                                    </div>
                                </div>
                                <div class="fw-bold small">
                                    Rs. {{ number_format($item['price'] * $item['quantity']) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($savings > 0)
                        <div class="d-flex justify-content-between mb-2 text-success small fw-semibold">
                            <span>Sale Savings</span>
                            <span>- Rs. {{ number_format($savings) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rs. {{ number_format($subtotal) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Delivery Fee</span>
                        <span class="{{ $shippingFee == 0 ? 'text-success fw-bold' : '' }}">
                            {{ $shippingFee == 0 ? 'FREE' : 'Rs. ' . number_format($shippingFee) }}
                        </span>
                    </div>

                    <div class="border-top pt-3 mb-4 d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-5">Total Payable</span>
                        <span class="fs-4 fw-bold font-cinzel text-warning">Rs. {{ number_format($grandTotal) }}</span>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-3 rounded-pill fw-bold fs-6">
                        <i class="bi bi-check-circle-fill me-2"></i> Place Order Now
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
