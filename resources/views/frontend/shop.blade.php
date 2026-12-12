@extends('layouts.frontend')

@section('title', (request('sale') ? 'Flash Sale & Discounts' : 'Shop All Abayas') . ' | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <!-- Page Banner -->
    <div class="surface-card p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            @if(request('sale'))
                <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-lightning-fill me-1"></i> SPECIAL OFFERS
                </span>
                <h1 class="font-cinzel fw-bold mb-1">Alrimsh Flash Sale Collection</h1>
                <p class="text-muted mb-0">Limited-time markdowns on signature Emirati, Bridal, and Korean Nida abayas.</p>
            @elseif($selectedCategory)
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2">CATEGORY</span>
                <h1 class="font-cinzel fw-bold mb-1">{{ $selectedCategory->name }}</h1>
                <p class="text-muted mb-0">Explore handcrafted modest wear in {{ $selectedCategory->name }}.</p>
            @else
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2">FULL CATALOG</span>
                <h1 class="font-cinzel fw-bold mb-1">Shop All Abayas</h1>
                <p class="text-muted mb-0">Showing {{ $products->total() }} designs from Alrimsh Abaya Store.</p>
            @endif
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Back to Home
        </a>
    </div>

    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <form action="{{ route('shop') }}" method="GET" class="surface-card p-4 sticky-top" style="top: 90px; z-index: 10;">
                <h5 class="font-cinzel fw-bold mb-3 pb-2 border-bottom">Filter Designs</h5>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Title, color, fabric...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->abayas_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                @if($fabrics->count() > 0)
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Fabric</label>
                        <select name="fabric" class="form-select form-select-sm">
                            <option value="">All Fabrics</option>
                            @foreach($fabrics as $fabric)
                                <option value="{{ $fabric }}" {{ request('fabric') == $fabric ? 'selected' : '' }}>
                                    {{ $fabric }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Min Price</label>
                        <input type="number" name="min_price" class="form-control form-control-sm" value="{{ request('min_price') }}" placeholder="1000">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Max Price</label>
                        <input type="number" name="max_price" class="form-control form-control-sm" value="{{ request('max_price') }}" placeholder="20000">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Sort By</label>
                    <select name="sort" class="form-select form-select-sm">
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>Latest Arrivals</option>
                        <option value="sale_first" {{ request('sort') == 'sale_first' ? 'selected' : '' }}>On Sale First</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" id="saleOnlySwitch" name="sale" value="1" {{ request('sale') ? 'checked' : '' }}>
                    <label class="form-check-label small fw-bold text-danger" for="saleOnlySwitch">
                        <i class="bi bi-lightning-fill"></i> On Sale Only
                    </label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-gold btn-sm rounded-pill py-2 fw-bold">Apply Filters</button>
                    <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Clear All</a>
                </div>
            </form>
        </div>

        <!-- Product Results Grid -->
        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-12 col-sm-6 col-md-4">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="surface-card p-5 text-center">
                            <i class="bi bi-bag-x text-muted" style="font-size: 3rem;"></i>
                            <h4 class="mt-3 fw-bold">No matching abayas found</h4>
                            <p class="text-muted">Try adjusting your filters or browse all collections.</p>
                            <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-4">Reset Filters</a>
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
    </div>
</div>
@endsection
