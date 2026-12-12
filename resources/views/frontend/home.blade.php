@extends('layouts.frontend')

@section('title', 'Alrimsh Abaya Store | Luxury & Modest Haute Couture')

@push('styles')
<style>
    /* Hero Banner */
    .hero-section {
        background: linear-gradient(135deg, #161412 0%, #26221d 55%, #191613 100%);
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 32px 32px;
        padding: 75px 0 95px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 580px;
        height: 580px;
        background: radial-gradient(circle, rgba(197, 160, 89, 0.22) 0%, rgba(0, 0, 0, 0) 70%);
        pointer-events: none;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(197, 160, 89, 0.16);
        border: 1px solid rgba(197, 160, 89, 0.45);
        color: var(--accent-gold);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 6px 16px;
        border-radius: 50px;
        margin-bottom: 18px;
    }

    .hero-title {
        font-family: 'Cinzel', serif;
        font-weight: 700;
        font-size: clamp(2.1rem, 4.8vw, 3.6rem);
        line-height: 1.15;
        margin-bottom: 18px;
    }

    .hero-title span {
        color: var(--accent-gold);
    }

    .hero-subtitle {
        color: #d6d0c7;
        font-size: 1.06rem;
        line-height: 1.75;
        max-width: 560px;
        margin-bottom: 28px;
    }

    .hero-visual-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(197, 160, 89, 0.35);
        border-radius: 22px;
        padding: 14px;
        backdrop-filter: blur(8px);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.45);
    }

    .hero-visual-img {
        width: 100%;
        height: 430px;
        object-fit: cover;
        object-position: top;
        border-radius: 14px;
    }

    /* Trust Strip */
    .trust-bar {
        background: var(--bg-surface);
        border-radius: 18px;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color);
        margin-top: -45px;
        position: relative;
        z-index: 10;
        padding: 22px 24px;
    }

    .trust-item-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--accent-light-gold);
        color: var(--accent-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* Section Headings */
    .section-title {
        font-family: 'Cinzel', serif;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    /* Flash Sale Strip */
    .sale-showcase-box {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.08) 0%, rgba(197, 160, 89, 0.1) 100%);
        border: 1px solid rgba(220, 53, 69, 0.25);
        border-radius: 24px;
        padding: 32px 24px;
    }

    /* Category Cards */
    .category-card {
        background: var(--bg-surface);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        padding: 20px 14px;
        text-align: center;
        transition: all 0.3s ease;
        text-decoration: none;
        display: block;
        color: inherit;
        height: 100%;
        box-shadow: var(--card-shadow);
    }

    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--card-shadow-hover);
        border-color: var(--accent-gold);
    }

    .category-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: var(--accent-light-gold);
        color: var(--accent-gold);
        font-size: 1.4rem;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .category-card:hover .category-icon {
        background: var(--accent-gold);
        color: #ffffff;
    }

    /* Filter Pills */
    .filter-pills {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .filter-pill {
        white-space: nowrap;
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.86rem;
        font-weight: 600;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        color: var(--text-main);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .filter-pill:hover,
    .filter-pill.active {
        background: var(--accent-gold);
        color: #ffffff;
        border-color: var(--accent-gold);
    }

    .luxury-banner {
        background: linear-gradient(135deg, #211e1a 0%, #141210 100%);
        border: 1px solid rgba(197, 160, 89, 0.38);
        border-radius: 24px;
        padding: 44px 32px;
        color: #ffffff;
    }
</style>
@endpush

@section('content')

<!-- 1. Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="bi bi-stars me-2"></i> Alrimsh Abaya Store • Multan & Nationwide
                </div>
                <h1 class="hero-title">
                    Timeless Grace, <br>
                    <span>Pure Modesty.</span>
                </h1>
                <p class="hero-subtitle">
                    Discover handcrafted luxury abayas tailored from authentic Korean Nida, Emirati crepe, and pure silks at <strong>Alrimsh Abaya Store</strong>. Effortless elegance delivered straight to your doorstep.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#products-section" class="btn btn-gold px-4 py-3 rounded-pill fs-6 fw-bold shadow-sm">
                        <i class="bi bi-bag-heart me-2"></i> Shop Collection
                    </a>
                    <a href="{{ route('sale') }}" class="btn btn-danger px-4 py-3 rounded-pill fs-6 fw-bold">
                        <i class="bi bi-lightning-fill me-1"></i> Flash Sale Deals
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light px-4 py-3 rounded-pill fs-6 fw-bold">
                        <i class="bi bi-geo-alt me-1"></i> Visit Boutique
                    </a>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-4 pt-3 border-top border-secondary border-opacity-25 small text-light">
                    <span><i class="bi bi-check-circle-fill text-warning me-2"></i> Authentic Korean Nida</span>
                    <span><i class="bi bi-shield-check text-warning me-2"></i> Cash on Delivery</span>
                    <span><i class="bi bi-scissors text-warning me-2"></i> Sizes 52 – 58</span>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual-card position-relative">
                    @php
                        $heroAbaya = $saleProducts->first() ?? $products->firstWhere('image', '!=', null) ?? $products->first();
                    @endphp
                    <div class="position-absolute top-0 end-0 m-3 z-3">
                        @if($heroAbaya && $heroAbaya->is_on_sale)
                            <span class="badge bg-danger fw-bold px-3 py-2 rounded-pill shadow">
                                {{ $heroAbaya->discount_percentage }}% OFF SALE
                            </span>
                        @else
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill shadow">
                                ★ Signature Collection
                            </span>
                        @endif
                    </div>

                    @if($heroAbaya && $heroAbaya->image)
                        <img src="{{ asset('storage/' . $heroAbaya->image) }}" alt="{{ $heroAbaya->title }}" class="hero-visual-img">
                    @else
                        <img src="https://placehold.co/600x700/1d1a16/c5a059?text=Alrimsh+Abaya+Store" alt="Alrimsh Abaya Store" class="hero-visual-img">
                    @endif

                    @if($heroAbaya)
                        <div class="mt-3 d-flex justify-content-between align-items-center px-2">
                            <div>
                                <h6 class="text-white mb-0 font-cinzel">{{ $heroAbaya->title }}</h6>
                                <small style="color: #b5ada0;">{{ $heroAbaya->fabric ?? 'Original Korean Nida' }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fs-5 fw-bold text-warning font-cinzel">
                                    Rs. {{ number_format($heroAbaya->effective_price) }}
                                </span>
                                @if($heroAbaya->is_on_sale)
                                    <small class="d-block text-decoration-line-through text-secondary">
                                        Rs. {{ number_format($heroAbaya->price) }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Trust Highlights Strip -->
<div class="container mb-5">
    <div class="trust-bar">
        <div class="row g-4 align-items-center">
            <div class="col-md-3 col-sm-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-item-icon"><i class="bi bi-truck"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Free Delivery 5,000+</h6>
                        <small class="text-muted">Nationwide across Pakistan</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-item-icon"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Cash on Delivery</h6>
                        <small class="text-muted">Pay safely at your door</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-item-icon"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Premium Korean Nida</h6>
                        <small class="text-muted">Hand-inspected stitching</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-item-icon"><i class="bi bi-shop"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Multan Flagship Shop</h6>
                        <small class="text-muted">Gulgasht Boutique Plaza</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Flash Sale Showcase -->
@if($saleProducts->count() > 0 && !request('category') && !request('search'))
<section class="container my-5">
    <div class="sale-showcase-box">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-lightning-fill me-1"></i> LIMITED TIME OFFERS
                </span>
                <h2 class="section-title fs-2 mb-0">Seasonal Sale & Flash Deals</h2>
            </div>
            <a href="{{ route('sale') }}" class="btn btn-danger rounded-pill px-4 fw-semibold">
                View All Sale Abayas <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($saleProducts as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 4. Dynamic Categories Section -->
<section id="categories-section" class="py-4 my-2">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-muted" style="letter-spacing: 2px;">Curated Styles</span>
                <h2 class="section-title fs-2 mb-0">Browse By Category</h2>
            </div>
            <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mt-2 mt-md-0">
                All Collections ({{ $categories->sum('abayas_count') }})
            </a>
        </div>

        <div class="row g-3 g-md-4">
            @php
                $catIcons = ['bi-gem', 'bi-stars', 'bi-flower1', 'bi-heart', 'bi-brightness-high', 'bi-moon-stars', 'bi-palette', 'bi-award'];
            @endphp
            @forelse($categories->take(8) as $index => $cat)
                @php
                    $icon = $catIcons[$index % count($catIcons)];
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('shop', ['category' => $cat->id]) }}" class="category-card">
                        <div class="category-icon">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <h6 class="fw-bold mb-1 fs-6">{{ $cat->name }}</h6>
                        <span class="text-muted small">
                            {{ $cat->abayas_count ?? 0 }} {{ Str::plural('Abaya', $cat->abayas_count ?? 0) }}
                        </span>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">No categories available currently.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- 5. Latest Products Grid -->
<section id="products-section" class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="text-uppercase fw-bold small text-muted" style="letter-spacing: 2px;">Alrimsh Boutique</span>
                <h2 class="section-title fs-2 mb-1">
                    @if(request('search'))
                        Results for "{{ request('search') }}"
                    @elseif($selectedCategory)
                        {{ $selectedCategory->name }}
                    @else
                        Latest Abaya Collection
                    @endif
                </h2>
                <p class="text-muted small mb-0">Showing {{ $products->total() }} handcrafted designs</p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(request('category') || request('search') || request('sale'))
                    <a href="{{ route('home') }}" class="btn btn-outline-danger btn-sm rounded-pill">
                        <i class="bi bi-x-circle me-1"></i> Reset Filters
                    </a>
                @endif
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sort-down me-1"></i> Sort Products
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => null]) }}">Latest Arrivals</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'sale_first']) }}">On Sale First</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}">Price: Low to High</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}">Price: High to Low</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="filter-pills mb-4">
            <a href="{{ route('home') }}#products-section" class="filter-pill {{ !request('category') && !request('sale') ? 'active' : '' }}">
                All Designs
            </a>
            <a href="{{ route('home', ['sale' => 1]) }}#products-section" class="filter-pill {{ request('sale') ? 'active' : '' }}">
                <i class="bi bi-lightning-fill text-danger me-1"></i> On Sale
            </a>
            @foreach($categories as $c)
                <a href="{{ route('home', ['category' => $c->id]) }}#products-section" class="filter-pill {{ request('category') == $c->id ? 'active' : '' }}">
                    {{ $c->name }}
                </a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12 py-5 text-center">
                    <div class="surface-card p-5">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                        <h4 class="mt-3 fw-bold">No Abayas Found</h4>
                        <p class="text-muted">Try resetting filters or exploring our full catalog.</p>
                        <a href="{{ route('home') }}" class="btn btn-gold rounded-pill px-4 mt-2">View All Abayas</a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($products->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>

<!-- 6. Visit Boutique & Shop Address Section -->
<section class="container py-4 my-3">
    <div class="luxury-banner">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-geo-alt-fill me-1"></i> Flagship Boutique Address
                </span>
                <h3 class="font-cinzel fw-bold mb-2">
                    Visit Alrimsh Abaya Store in Multan
                </h3>
                <p class="text-light opacity-75 mb-3">
                    Experience our fabrics in person or request bespoke bridal measurements and custom stone-work embroidery tailored exclusively for you.
                </p>
                <div class="d-flex flex-column gap-1 small text-light">
                    <span><i class="bi bi-shop text-warning me-2"></i> <strong>Address:</strong> Shop #14, Ground Floor, Gulgasht Boutique Plaza, Bosan Road, Multan</span>
                    <span><i class="bi bi-clock text-warning me-2"></i> <strong>Hours:</strong> Monday – Saturday | 11:00 AM – 10:00 PM</span>
                    <span><i class="bi bi-telephone text-warning me-2"></i> <strong>Phone / WhatsApp:</strong> +92 300 0000000</span>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('about') }}" class="btn btn-outline-light px-4 py-3 rounded-pill fw-bold">
                    <i class="bi bi-info-circle me-1"></i> Boutique Info
                </a>
                <a href="https://wa.me/923000000000?text=Assalam-o-Alaikum%2C%20I%20want%20to%20inquire%20about%20a%20custom%20abaya" target="_blank" class="btn btn-gold px-4 py-3 rounded-pill fw-bold">
                    <i class="bi bi-whatsapp me-2"></i> WhatsApp Stylist
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
