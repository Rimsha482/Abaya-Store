@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('abayas.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Collection</a>
</div>

<div class="card shadow-sm p-4">
    <div class="row g-4">
        <!-- Left Side: Abaya Image -->
        <div class="col-md-6">
            @if($abaya->image)
                <img src="{{ asset('storage/' . $abaya->image) }}" class="img-fluid rounded w-100" style="max-height: 550px; object-fit: cover; object-position: top;" alt="{{ $abaya->title }}">
            @else
                <img src="https://placehold.co/500x550/212529/ffffff?text={{ urlencode($abaya->title) }}" class="img-fluid rounded w-100" alt="No Image">
            @endif
        </div>

        <!-- Right Side: Details & Working Order Form -->
        <div class="col-md-6">
            <span class="badge bg-secondary mb-2">{{ $abaya->category->name }}</span>
            <h2 class="fw-bold">{{ $abaya->title }}</h2>
            <h3 class="text-success fw-bold my-3">Rs. {{ number_format($abaya->price) }}</h3>
            
            <p class="text-muted">{{ $abaya->description ?? 'Elegant and comfortable modest wear crafted with high-quality fabric.' }}</p>
            
            <ul class="list-unstyled bg-light p-3 rounded">
                <li class="mb-1"><strong>Fabric:</strong> {{ $abaya->fabric ?? 'Korean Nida' }}</li>
                <li class="mb-1"><strong>Available Sizes:</strong> {{ $abaya->sizes }}</li>
                <li><strong>Payment Method:</strong> Cash on Delivery (COD)</li>
            </ul>

            <hr class="my-4">
            <h5 class="fw-bold mb-3">Place Quick Order</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Connected Order Form -->
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="abaya_id" value="{{ $abaya->id }}">

                <div class="mb-3">
                    <label class="form-label fw-bold">Select Size *</label>
                    <select name="size" class="form-select" required>
                        @foreach(explode(',', $abaya->sizes) as $size)
                            <option value="{{ trim($size) }}">Size {{ trim($size) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Your Full Name *</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">WhatsApp / Mobile Number *</label>
                    <input type="text" name="phone" class="form-control" placeholder="e.g. 0300-1234567" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Complete Delivery Address *</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="House #, Street, Area, and City" required></textarea>
                </div>

                <button type="submit" class="btn btn-dark w-100 btn-lg">Confirm Order (Rs. {{ number_format($abaya->price) }})</button>
            </form>
        </div>
    </div>
</div>
@endsection