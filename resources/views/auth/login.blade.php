@extends('layouts.frontend')

@section('title', 'Customer Login | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="surface-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        @include('partials.logo')
                    </div>
                    <h2 class="font-cinzel fw-bold mb-1">Customer Login</h2>
                    <p class="text-muted small mb-0">Sign in to view your orders and enjoy faster checkout.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small border-0">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberCustomer">
                            <label class="form-check-label" for="rememberCustomer">Remember me</label>
                        </div>
                        <a href="{{ route('admin.login') }}" class="text-decoration-none text-muted">Admin Login &rarr;</a>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill fw-bold mb-3">
                        Sign In
                    </button>

                    <div class="text-center small">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--accent-gold);">Create Customer Account</a>
                    </div>
                </form>

                <!-- Demo Customer Info -->
                <div class="mt-4 p-3 rounded-3 border small" style="background-color: var(--bg-subtle);">
                    <div class="fw-bold mb-1"><i class="bi bi-info-circle text-warning me-1"></i> Demo Customer Credentials</div>
                    <div class="text-muted">Email: <code>customer@alrimsh.com</code> • Password: <code>Customer@123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
