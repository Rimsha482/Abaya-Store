<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Alrimsh Abaya Store</title>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('alrimsh_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .font-cinzel { font-family: 'Cinzel', serif; letter-spacing: 1px; }
        .abaya-card { transition: transform 0.2s; border-radius: 14px; overflow: hidden; }
        .abaya-card:hover { transform: translateY(-4px); }
    </style>
</head>
<body>

    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning border-opacity-25 sticky-top py-2">
        <div class="container">
            <a class="navbar-brand py-0" href="{{ route('admin.dashboard') }}">
                @include('partials.logo', ['light' => true, 'compact' => true])
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNavbarNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active text-warning fw-bold' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('abayas.*') ? 'active text-warning fw-bold' : '' }}" href="{{ route('abayas.index') }}">
                            <i class="bi bi-box-seam me-1"></i> Abayas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active text-warning fw-bold' : '' }}" href="{{ route('categories.index') }}">
                            <i class="bi bi-tags me-1"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('orders.*') ? 'active text-warning fw-bold' : '' }}" href="{{ route('orders.index') }}">
                            <i class="bi bi-receipt me-1"></i> Orders
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <button type="button" class="btn btn-outline-light btn-sm rounded-pill theme-toggle-btn" title="Toggle Dark Mode">
                            <i class="bi bi-moon-stars theme-icon"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-warning btn-sm" href="{{ route('abayas.create') }}">
                            <i class="bi bi-plus-lg"></i> Add Abaya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-shop me-1"></i> View Storefront
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5 border-top border-secondary">
        <p class="mb-0 small">
            &copy; {{ date('Y') }} <strong>Alrimsh Abaya Store</strong> — Admin Portal | Gulgasht Boutique Plaza, Multan
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function syncThemeIcons(theme) {
                document.querySelectorAll('.theme-icon').forEach(icon => {
                    if (theme === 'dark') {
                        icon.classList.remove('bi-moon-stars');
                        icon.classList.add('bi-sun-fill', 'text-warning');
                    } else {
                        icon.classList.remove('bi-sun-fill', 'text-warning');
                        icon.classList.add('bi-moon-stars');
                    }
                });
            }
            syncThemeIcons(document.documentElement.getAttribute('data-bs-theme') || 'light');

            document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const active = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                    const next = active === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('alrimsh_theme', next);
                    syncThemeIcons(next);
                });
            });
        });
    </script>
</body>
</html>
