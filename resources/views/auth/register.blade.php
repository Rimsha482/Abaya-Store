@extends('layouts.frontend')

@section('title', 'Create Account | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="surface-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        @include('partials.logo')
                    </div>
                    <h2 class="font-cinzel fw-bold mb-1">Create Customer Account</h2>
                    <p class="text-muted small mb-0">Join Alrimsh Abaya Store for order tracking and exclusive sale alerts.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small border-0">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Ayesha Khan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Phone / WhatsApp *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0300-1234567" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">City *</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="e.g. Multan" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Delivery Address *</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="House #, Street, Area" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Confirm Password *</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill fw-bold mt-4 mb-3">
                        Register Account
                    </button>

                    <div class="text-center small">
                        Already have an account?
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--accent-gold);">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
