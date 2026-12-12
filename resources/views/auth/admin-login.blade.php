@extends('layouts.frontend')

@section('title', 'Admin Portal Login | Alrimsh Abaya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="surface-card p-4 p-md-5 border-warning">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        @include('partials.logo')
                    </div>
                    <span class="badge bg-dark text-warning rounded-pill px-3 py-2 mb-2">
                        <i class="bi bi-shield-lock-fill me-1"></i> STAFF & ADMIN ACCESS
                    </span>
                    <h2 class="font-cinzel fw-bold mb-1">Admin Portal Login</h2>
                    <p class="text-muted small mb-0">Manage abayas, sale prices, categories, and customer orders.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small border-0">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Admin Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@alrimsh.com" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter admin password" required>
                    </div>

                    <div class="form-check mb-4 small">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberAdmin">
                        <label class="form-check-label" for="rememberAdmin">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn btn-dark-luxury w-100 py-2 rounded-pill fw-bold mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Access Admin Dashboard
                    </button>

                    <div class="text-center small">
                        <a href="{{ route('login') }}" class="text-decoration-none text-muted">&larr; Switch to Customer Login</a>
                    </div>
                </form>

                <!-- Demo Admin Info -->
                <div class="mt-4 p-3 rounded-3 border small" style="background-color: var(--bg-subtle);">
                    <div class="fw-bold mb-1"><i class="bi bi-key text-warning me-1"></i> Admin Credentials</div>
                    <div class="text-muted">Email: <code>admin@alrimsh.com</code> • Password: <code>Admin@123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
