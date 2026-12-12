<div class="product-card h-100">
    <!-- Product Image Container -->
    <div class="product-img-wrapper">
        <!-- Top-Left Badges -->
        <div class="product-badge-group">
            @if($product->is_on_sale)
                <span class="product-badge-sale">
                    <i class="bi bi-lightning-fill me-1"></i> {{ $product->discount_percentage }}% OFF
                </span>
            @endif
            <span class="product-badge-cat">
                {{ $product->category->name ?? 'Abaya' }}
            </span>
            @if(!empty($product->fabric))
                <span class="product-badge-fabric">
                    {{ $product->fabric }}
                </span>
            @endif
        </div>

        @if(!empty($product->badge) && !$product->is_on_sale)
            <span class="product-badge-featured">
                {{ $product->badge }}
            </span>
        @endif

        <a href="{{ route('product.show', $product->id) }}" class="d-block w-100 h-100">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" loading="lazy">
            @else
                <img src="https://placehold.co/400x520/1d1b18/c5a059?text={{ urlencode($product->title) }}" alt="{{ $product->title }}" loading="lazy">
            @endif
        </a>
    </div>

    <!-- Product Body -->
    <div class="product-card-body">
        <h5 class="product-title">
            <a href="{{ route('product.show', $product->id) }}" class="text-reset text-decoration-none" title="{{ $product->title }}">
                {{ $product->title }}
            </a>
        </h5>

        <div class="product-meta d-flex justify-content-between align-items-center">
            <span class="text-truncate me-2">
                <i class="bi bi-palette me-1"></i>{{ $product->color ?? 'Classic Black' }}
            </span>
            <span class="badge bg-secondary-subtle text-body border">
                Sizes: {{ $product->sizes ?? '52-58' }}
            </span>
        </div>

        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <div>
                <span class="product-price {{ $product->is_on_sale ? 'text-danger' : '' }}">
                    Rs. {{ number_format($product->effective_price) }}
                </span>
                @if($product->is_on_sale)
                    <span class="text-muted text-decoration-line-through small ms-1">
                        Rs. {{ number_format($product->price) }}
                    </span>
                @endif
            </div>

            @if($product->stock > 5)
                <span class="text-success small fw-semibold"><i class="bi bi-check2"></i> In Stock</span>
            @elseif($product->stock > 0)
                <span class="text-warning small fw-semibold"><i class="bi bi-exclamation-circle"></i> Only {{ $product->stock }} left</span>
            @else
                <span class="text-danger small fw-semibold">Out of Stock</span>
            @endif
        </div>

        <!-- Quick Size Selector -->
        <div class="mb-2">
            <select class="form-select form-select-sm product-quick-size" aria-label="Select size for {{ $product->title }}">
                @foreach($product->size_list as $sz)
                    <option value="{{ $sz }}">Size {{ $sz }}</option>
                @endforeach
            </select>
        </div>

        <!-- Buttons: View Details & Add to Cart -->
        <div class="product-action-btns">
            <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold py-2">
                <i class="bi bi-eye me-1"></i> Details
            </a>

            <button type="button"
                    class="btn btn-gold btn-sm rounded-pill fw-semibold py-2 btn-add-to-cart"
                    data-product-id="{{ $product->id }}"
                    data-product-title="{{ $product->title }}"
                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                <i class="bi bi-bag-plus me-1"></i> {{ $product->stock > 0 ? 'Add to Cart' : 'Sold Out' }}
            </button>
        </div>
    </div>
</div>
