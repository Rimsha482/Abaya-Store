@extends('layouts.frontend')

@section('title', 'Boutique & Shop Address | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="surface-card p-4 p-lg-5 mb-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">ABOUT OUR BRAND</span>
                <h1 class="font-cinzel fw-bold display-6 mb-3">Alrimsh Abaya Store</h1>
                <p class="text-muted mb-3" style="line-height: 1.8;">
                    Founded with a vision to celebrate modest elegance, <strong>Alrimsh Abaya Store</strong> crafts signature everyday, bridal, and Emirati-inspired abayas from genuine Korean Nida, Zoom, and Silk fabrics.
                </p>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Every piece is carefully inspected at our Multan boutique for drape, embroidery precision, and breathable comfort—with complimentary hijab matching and custom size tailoring (52 to 58).
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-4 py-2 fw-bold">Explore Catalog</a>
                    <a href="https://wa.me/923000000000" target="_blank" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-whatsapp text-success me-1"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 rounded-4 border" style="background-color: var(--bg-subtle);">
                    <div class="mb-3">
                        @include('partials.logo')
                    </div>
                    <h5 class="font-cinzel fw-bold mb-3">Flagship Boutique Address</h5>

                    <ul class="list-unstyled small mb-0" style="line-height: 2;">
                        <li class="mb-2 d-flex gap-2">
                            <i class="bi bi-geo-alt-fill text-warning mt-1"></i>
                            <span><strong>Shop Address:</strong> Shop #14, Ground Floor, Gulgasht Boutique Plaza, Bosan Road, Multan, Punjab, Pakistan</span>
                        </li>
                        <li class="mb-2 d-flex gap-2">
                            <i class="bi bi-telephone-fill text-warning mt-1"></i>
                            <span><strong>Phone / WhatsApp:</strong> +92 300 0000000</span>
                        </li>
                        <li class="mb-2 d-flex gap-2">
                            <i class="bi bi-envelope-fill text-warning mt-1"></i>
                            <span><strong>Email:</strong> support@alrimshabayas.pk</span>
                        </li>
                        <li class="mb-2 d-flex gap-2">
                            <i class="bi bi-clock-fill text-warning mt-1"></i>
                            <span><strong>Boutique Timings:</strong> Monday – Saturday, 11:00 AM – 10:00 PM</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-truck text-warning mt-1"></i>
                            <span><strong>Nationwide Delivery:</strong> 2–4 working days across Pakistan (Free on orders Rs. 5,000+)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
