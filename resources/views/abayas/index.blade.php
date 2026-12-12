@extends('layouts.app')

@section('content')
<div class="p-4 mb-4 bg-dark text-white rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h2 class="font-cinzel fw-bold mb-1">Alrimsh Abaya Inventory</h2>
        <p class="mb-0 text-light opacity-75">Manage products, stock levels, and seasonal sale pricing.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('abayas.index', ['sale' => 1]) }}" class="btn btn-danger btn-sm fw-bold">
            <i class="bi bi-lightning-fill"></i> On Sale Only
        </a>
        <a href="{{ route('abayas.create') }}" class="btn btn-warning btn-sm fw-bold">
            <i class="bi bi-plus-lg"></i> Add New Abaya
        </a>
    </div>
</div>

<!-- Category Filter Buttons -->
<div class="mb-4 d-flex flex-wrap gap-2 justify-content-center">
    <a href="{{ route('abayas.index') }}" class="btn btn-sm {{ !request('category') && !request('sale') ? 'btn-dark' : 'btn-outline-secondary' }}">
        All Abayas
    </a>
    @foreach($categories as $cat)
    <a href="{{ route('abayas.index', ['category' => $cat->id]) }}"
        class="btn btn-sm {{ request('category') == $cat->id ? 'btn-dark' : 'btn-outline-secondary' }}">
        {{ $cat->name }}
    </a>
    @endforeach
</div>

<!-- Abayas Grid -->
<div class="row g-4">
    @forelse($abayas as $abaya)
    <div class="col-md-4 col-sm-6">
        <div class="card abaya-card h-100 shadow-sm">
            <div class="position-relative">
                @if($abaya->is_on_sale)
                    <span class="position-absolute top-0 start-0 m-2 badge bg-danger">
                        {{ $abaya->discount_percentage }}% OFF SALE
                    </span>
                @endif
                @if($abaya->image)
                    <img src="{{ asset('storage/' . $abaya->image) }}"
                        class="card-img-top"
                        style="height: 360px; width: 100%; object-fit: cover; object-position: top;"
                        alt="{{ $abaya->title }}">
                @else
                    <img src="https://placehold.co/400x500/212529/ffffff?text={{ urlencode($abaya->title) }}"
                        class="card-img-top"
                        style="height: 360px; width: 100%; object-fit: cover;"
                        alt="{{ $abaya->title }}">
                @endif
            </div>

            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary">{{ $abaya->category->name ?? 'General' }}</span>
                    <span class="badge {{ $abaya->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger' }}">
                        Stock: {{ $abaya->stock }}
                    </span>
                </div>
                <h5 class="card-title fw-bold">{{ $abaya->title }}</h5>
                <p class="text-muted small mb-1"><strong>Fabric:</strong> {{ $abaya->fabric ?? 'Korean Nida' }}</p>
                <p class="text-muted small mb-1"><strong>Sizes:</strong> {{ $abaya->sizes }}</p>
                <p class="text-muted small mb-3"><strong>Color:</strong> {{ $abaya->color ?? 'Not specified' }}</p>

                <div class="mt-auto pt-2 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fs-5 fw-bold {{ $abaya->is_on_sale ? 'text-danger' : '' }}">
                                Rs. {{ number_format($abaya->effective_price) }}
                            </span>
                            @if($abaya->is_on_sale)
                                <small class="text-muted text-decoration-line-through ms-1">Rs. {{ number_format($abaya->price) }}</small>
                            @endif
                        </div>
                        <a href="{{ route('abayas.show', $abaya->id) }}" class="btn btn-dark btn-sm">Preview</a>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('abayas.edit', $abaya->id) }}" class="btn btn-outline-primary btn-sm w-50">Edit / Sale</a>

                        <form action="{{ route('abayas.destroy', $abaya->id) }}" method="POST" class="w-50" onsubmit="return confirm('Delete this abaya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <h4>No abayas currently available in this category.</h4>
    </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $abayas->links('pagination::bootstrap-5') }}
</div>
@endsection
