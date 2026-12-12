<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Alrimsh Abaya Store | Luxury & Modest Haute Couture')</title>

    <!-- Prevent Theme Flash on Load -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('alrimsh_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CDN CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root,
        [data-bs-theme="light"] {
            --primary-dark: #141210;
            --accent-gold: #c5a059;
            --accent-gold-hover: #a8833e;
            --accent-light-gold: #fdf7eb;
            --bg-body: #f8f7f4;
            --bg-surface: #ffffff;
            --bg-subtle: #f4f1ea;
            --border-color: #e6e0d5;
            --text-main: #1f2328;
            --text-muted-custom: #6c757d;
            --card-shadow: 0 6px 24px rgba(18, 16, 14, 0.05);
            --card-shadow-hover: 0 16px 36px rgba(18, 16, 14, 0.11);
        }

        [data-bs-theme="dark"] {
            --primary-dark: #0e0d0c;
            --accent-gold: #d4af63;
            --accent-gold-hover: #e3c17a;
            --accent-light-gold: rgba(212, 175, 99, 0.14);
            --bg-body: #111111;
            --bg-surface: #1a1917;
            --bg-subtle: #23211e;
            --border-color: #2f2c27;
            --text-main: #f3f0ea;
            --text-muted-custom: #a9a296;
            --card-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
            --card-shadow-hover: 0 16px 36px rgba(0, 0, 0, 0.55);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .font-cinzel {
            font-family: 'Cinzel', serif;
            letter-spacing: 1px;
        }

        .brand-title-text {
            color: var(--text-main);
        }

        /* Announcement Bar */
        .top-announcement {
            background-color: #12100e;
            color: #e2d9cc;
            font-size: 0.8rem;
            letter-spacing: 0.6px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(197, 160, 89, 0.25);
        }

        .top-announcement a {
            color: var(--accent-gold);
            text-decoration: none;
            font-weight: 600;
        }

        /* Navbar */
        .store-navbar {
            background-color: var(--bg-surface);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 0;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.92rem;
            color: var(--text-main);
            padding: 8px 12px !important;
            transition: color 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent-gold) !important;
        }

        .dropdown-menu-custom {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.14);
            padding: 8px 0;
            min-width: 245px;
        }

        .dropdown-menu-custom .dropdown-item {
            font-size: 0.88rem;
            padding: 8px 18px;
            font-weight: 500;
            color: var(--text-main);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown-menu-custom .dropdown-item:hover {
            background-color: var(--accent-light-gold);
            color: var(--accent-gold);
        }

        /* Search Bar */
        .search-form {
            position: relative;
            max-width: 260px;
            width: 100%;
        }

        .search-form .form-control {
            border-radius: 30px;
            padding-left: 16px;
            padding-right: 40px;
            border: 1px solid var(--border-color);
            background-color: var(--bg-subtle);
            color: var(--text-main);
            font-size: 0.86rem;
            height: 39px;
        }

        .search-form .form-control:focus {
            background-color: var(--bg-surface);
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.18);
        }

        .search-form .search-btn {
            position: absolute;
            right: 4px;
            top: 4px;
            width: 31px;
            height: 31px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: var(--text-muted-custom);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Circular Icon Buttons (Theme Toggle, Account, Cart) */
        .icon-circle-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-subtle);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            font-size: 1.08rem;
            transition: all 0.25s ease;
            position: relative;
            text-decoration: none;
        }

        .icon-circle-btn:hover {
            background-color: var(--accent-light-gold);
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--accent-gold);
            color: #ffffff;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
            line-height: 1;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25);
        }

        /* Buttons */
        .btn-gold {
            background-color: var(--accent-gold);
            color: #ffffff;
            border: none;
            font-weight: 600;
            letter-spacing: 0.4px;
            transition: all 0.25s ease;
        }

        .btn-gold:hover {
            background-color: var(--accent-gold-hover);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.35);
        }

        .btn-dark-luxury {
            background-color: #161412;
            color: #ffffff;
            border: 1px solid #353029;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .btn-dark-luxury:hover {
            background-color: #2c2823;
            color: #ffffff;
        }

        /* Shared Product Card Styling */
        .product-card {
            background: var(--bg-surface);
            border-radius: 18px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: var(--card-shadow);
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(197, 160, 89, 0.55);
        }

        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 360px;
            background-color: var(--bg-subtle);
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img-wrapper img {
            transform: scale(1.06);
        }

        .product-badge-group {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            z-index: 2;
        }

        .product-badge-sale {
            background: linear-gradient(135deg, #dc3545, #b02a37);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.35);
        }

        .product-badge-cat {
            background: rgba(18, 18, 18, 0.85);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .product-badge-fabric {
            background: rgba(197, 160, 89, 0.92);
            color: #ffffff;
            font-size: 0.69rem;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
        }

        .product-badge-featured {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--accent-gold);
            color: #111;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            z-index: 2;
        }

        .product-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 6px;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.7rem;
        }

        .product-meta {
            font-size: 0.8rem;
            color: var(--text-muted-custom);
            margin-bottom: 10px;
        }

        .product-price {
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .product-action-btns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px dashed var(--border-color);
        }

        /* Surfaces */
        .surface-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }

        /* Footer */
        .site-footer {
            background-color: #11100e;
            color: #bdb9b1;
            margin-top: auto;
            border-top: 3px solid var(--accent-gold);
        }

        .site-footer h5,
        .site-footer h6 {
            color: #ffffff;
            font-family: 'Cinzel', serif;
            letter-spacing: 1px;
            margin-bottom: 1.15rem;
        }

        .site-footer a {
            color: #a39e95;
            text-decoration: none;
            font-size: 0.89rem;
            transition: color 0.2s ease, transform 0.2s ease;
            display: inline-block;
        }

        .site-footer a:hover {
            color: var(--accent-gold);
            transform: translateX(3px);
        }

        .site-footer .footer-links li {
            margin-bottom: 0.6rem;
        }

        .footer-social-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff !important;
            margin-right: 8px;
            transition: all 0.3s ease;
        }

        .footer-social-icon:hover {
            background-color: var(--accent-gold);
            transform: translateY(-3px) !important;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 18px 0;
            font-size: 0.84rem;
        }

        .toast-container-custom {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1090;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $navCategories = $categories ?? \App\Models\Category::withCount('abayas')->get();
        $navCart = session('cart', []);
        $navCartCount = $cartCount ?? array_sum(array_column($navCart, 'quantity'));
    @endphp

    <!-- Top Announcement Bar -->
    <div class="top-announcement">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="d-none d-lg-inline" style="color: #b5ada0;">
                <i class="bi bi-geo-alt-fill text-warning me-1"></i> Gulgasht Boutique Plaza, Bosan Road, Multan
            </span>
            <span class="mx-auto mx-lg-0 text-center">
                ✨ Free Express Shipping over <strong class="text-white">Rs. 5,000</strong> |
                <a href="{{ route('sale') }}" class="ms-1"><i class="bi bi-lightning-fill"></i> Flash Sale Up to 30% OFF</a>
            </span>
            <span class="d-none d-md-inline">
                <a href="https://wa.me/923000000000?text=Assalam-o-Alaikum%20Alrimsh%20Abaya%20Store" target="_blank">
                    <i class="bi bi-whatsapp me-1"></i> +92 300 0000000
                </a>
            </span>
        </div>
    </div>

    <!-- Main Sticky Navbar -->
    <nav class="navbar navbar-expand-xl store-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand py-0" href="{{ route('home') }}">
                @include('partials.logo')
            </a>

            <!-- Mobile Right Controls -->
            <div class="d-flex align-items-center gap-2 d-xl-none">
                <button type="button" class="icon-circle-btn theme-toggle-btn" title="Toggle Dark/Light Mode" aria-label="Toggle Dark Mode">
                    <i class="bi bi-moon-stars theme-icon"></i>
                </button>

                <button type="button" class="icon-circle-btn" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas" title="Shopping Bag">
                    <i class="bi bi-bag"></i>
                    <span class="cart-badge cart-count-badge">{{ $navCartCount }}</span>
                </button>

                <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#storeNavbarCollapse" aria-controls="storeNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-1"></i>
                </button>
            </div>

            <!-- Collapsible Menu -->
            <div class="collapse navbar-collapse" id="storeNavbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 ms-xl-4 align-items-xl-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') && !request('category') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop') ? 'active fw-bold' : '' }}" href="{{ route('shop') }}">
                            Shop All
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('sale') ? 'active fw-bold' : '' }}" href="{{ route('sale') }}">
                            <span class="badge bg-danger rounded-pill me-1">SALE</span> Offers
                        </a>
                    </li>

                    <!-- Dynamic Categories Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request('category') ? 'active fw-bold' : '' }}" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="categoriesDropdown">
                            <li>
                                <a class="dropdown-item fw-bold border-bottom pb-2" href="{{ route('shop') }}">
                                    <span>All Abayas</span>
                                    <span class="badge bg-dark text-white rounded-pill">View All</span>
                                </a>
                            </li>
                            @forelse($navCategories as $cat)
                                <li>
                                    <a class="dropdown-item {{ request('category') == $cat->id ? 'fw-bold text-warning' : '' }}" href="{{ route('shop', ['category' => $cat->id]) }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="badge bg-secondary-subtle text-body rounded-pill">{{ $cat->abayas_count ?? 0 }}</span>
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted">No categories yet</span></li>
                            @endforelse
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('track.order') ? 'active fw-bold' : '' }}" href="{{ route('track.order') }}">
                            Track Order
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}" href="{{ route('about') }}">
                            Boutique
                        </a>
                    </li>
                </ul>

                <!-- Right Controls: Search, Theme Toggle, Account, Cart -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-xl-0">
                    <form action="{{ route('shop') }}" method="GET" class="search-form me-1">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search abayas, fabric..."
                               value="{{ request('search') }}"
                               aria-label="Search abayas">
                        <button type="submit" class="search-btn" title="Search">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <!-- Desktop Dark Mode Toggle -->
                    <button type="button" class="icon-circle-btn d-none d-xl-inline-flex theme-toggle-btn" title="Toggle Dark / Light Mode" aria-label="Toggle Dark Mode">
                        <i class="bi bi-moon-stars theme-icon"></i>
                    </button>

                    <!-- Customer / Admin Account Menu -->
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-6"></i>
                            <span class="small fw-semibold">
                                @auth
                                    {{ Str::words(Auth::user()->name, 1, '') }}
                                @else
                                    Account
                                @endauth
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                            @auth
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold small">{{ Auth::user()->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Customer Account' }}
                                    </div>
                                </li>
                                @if(Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <span><i class="bi bi-speedometer2 me-2 text-warning"></i> Admin Dashboard</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('abayas.index') }}">
                                            <span><i class="bi bi-box-seam me-2"></i> Manage Inventory</span>
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('my.orders') }}">
                                        <span><i class="bi bi-bag-check me-2"></i> My Orders</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <span><i class="bi bi-box-arrow-right me-2"></i> Logout</span>
                                        </button>
                                    </form>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        <span><i class="bi bi-box-arrow-in-right me-2 text-warning"></i> Customer Login</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('register') }}">
                                        <span><i class="bi bi-person-plus me-2"></i> Create Account</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.login') }}">
                                        <span><i class="bi bi-shield-lock me-2 text-muted"></i> Admin Portal</span>
                                    </a>
                                </li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Desktop Cart Icon -->
                    <button type="button" class="icon-circle-btn d-none d-xl-inline-flex" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas" title="Shopping Bag">
                        <i class="bi bi-bag"></i>
                        <span class="cart-badge cart-count-badge">{{ $navCartCount }}</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Global Flash Alerts -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Offcanvas Shopping Bag Drawer -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title font-cinzel fw-bold" id="cartOffcanvasLabel">
                <i class="bi bi-bag-heart me-2 text-warning"></i> Your Shopping Bag
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column" id="cartDrawerBody">
            @include('partials.cart-drawer-body', ['cart' => $navCart])
        </div>
    </div>

    <!-- Live Toast Notification -->
    <div class="toast-container toast-container-custom">
        <div id="cartToast" class="toast align-items-center text-bg-dark border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-warning fs-5 me-2"></i>
                    <span id="toastMessage">Added to your bag!</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Footer with Alrimsh Branding & Full Shop Address -->
    <footer class="site-footer pt-5">
        <div class="container pb-4">
            <div class="row g-4 justify-content-between">
                <!-- Col 1: Brand & Bio -->
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        @include('partials.logo', ['light' => true])
                    </div>
                    <p class="small pe-lg-4 mb-3" style="line-height: 1.75; color: #b5afa4;">
                        <strong>Alrimsh Abaya Store</strong> is your destination for luxury, hand-tailored modest wear crafted with authentic Korean Nida, Dubai silk, and fine Emirati crepe—designed with dignity and timeless elegance.
                    </p>
                    <div class="d-flex align-items-center">
                        <a href="#" class="footer-social-icon" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="footer-social-icon" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://wa.me/923000000000" target="_blank" class="footer-social-icon" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="footer-social-icon" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <!-- Col 2: Customer & Account Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6>Shop & Account</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('shop') }}">Shop All Abayas</a></li>
                        <li><a href="{{ route('sale') }}">Flash Sale Offers</a></li>
                        <li><a href="{{ route('cart.index') }}">Shopping Bag</a></li>
                        <li><a href="{{ route('track.order') }}">Track Order</a></li>
                        <li><a href="{{ route('login') }}">Customer Login</a></li>
                        <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
                    </ul>
                </div>

                <!-- Col 3: Categories -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6>Collections</h6>
                    <ul class="list-unstyled footer-links">
                        @foreach($navCategories->take(6) as $cat)
                            <li>
                                <a href="{{ route('shop', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Col 4: Physical Shop Address & Hours -->
                <div class="col-lg-3 col-md-6">
                    <h6>Visit Our Boutique</h6>
                    <ul class="list-unstyled small" style="color: #b5afa4; line-height: 1.8;">
                        <li class="mb-2 d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-warning mt-1"></i>
                            <span>
                                <strong class="text-white">Alrimsh Abaya Store</strong><br>
                                Shop #14, Ground Floor, Gulgasht Boutique Plaza, Bosan Road, Multan, Pakistan
                            </span>
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-telephone-fill text-warning"></i>
                            <span>+92 300 0000000</span>
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill text-warning"></i>
                            <span>support@alrimshabayas.pk</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-fill text-warning"></i>
                            <span>Mon – Sat: 11:00 AM – 10:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <p class="mb-0 text-center text-md-start" style="color: #938e85;">
                    &copy; {{ date('Y') }} <strong>Alrimsh Abaya Store</strong>. All Rights Reserved.
                </p>
                <div class="d-flex align-items-center gap-3 small">
                    <span><i class="bi bi-shield-check text-warning me-1"></i> Cash on Delivery</span>
                    <span><i class="bi bi-arrow-repeat text-warning me-1"></i> 7-Day Easy Exchange</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Global Dark Mode & Live Cart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // 1. Dark Mode Management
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

            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            syncThemeIcons(currentTheme);

            document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const active = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                    const next = active === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('alrimsh_theme', next);
                    syncThemeIcons(next);
                });
            });

            // 2. Helper to show Toast
            function showToast(msg) {
                const toastEl = document.getElementById('cartToast');
                document.getElementById('toastMessage').textContent = msg;
                bootstrap.Toast.getOrCreateInstance(toastEl).show();
            }

            // 3. Helper to update cart UI across page
            function updateCartUI(data) {
                document.querySelectorAll('.cart-count-badge').forEach(badge => {
                    badge.textContent = data.cartCount ?? 0;
                });
                const drawerBody = document.getElementById('cartDrawerBody');
                if (drawerBody && data.cartHtml) {
                    drawerBody.innerHTML = data.cartHtml;
                }
            }

            // 4. Add to Cart Click Handler (Event Delegation)
            document.addEventListener('click', function (e) {
                const addBtn = e.target.closest('.btn-add-to-cart');
                if (addBtn) {
                    e.preventDefault();
                    const productId = addBtn.getAttribute('data-product-id');
                    const card = addBtn.closest('.product-card') || addBtn.closest('.product-detail-container');
                    const sizeSelect = card ? card.querySelector('.product-quick-size, input[name="size"]:checked, select[name="size"]') : null;
                    const qtyInput = card ? card.querySelector('.product-qty-input') : null;
                    const size = sizeSelect ? sizeSelect.value : '52';
                    const quantity = qtyInput ? parseInt(qtyInput.value || '1', 10) : 1;

                    const originalHtml = addBtn.innerHTML;
                    addBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Adding...';
                    addBtn.disabled = true;

                    fetch(`/cart/add/${productId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ size: size, quantity: quantity })
                    })
                    .then(res => res.json().then(data => ({ ok: res.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok || !data.success) {
                            showToast(data.message || 'Could not add item.');
                            return;
                        }
                        updateCartUI(data);
                        showToast(data.message);
                    })
                    .catch(err => console.error(err))
                    .finally(() => {
                        addBtn.innerHTML = originalHtml;
                        addBtn.disabled = false;
                    });
                }

                // Cart Drawer Quantity +/- Handler
                const qtyBtn = e.target.closest('.btn-cart-qty');
                if (qtyBtn) {
                    const key = qtyBtn.getAttribute('data-key');
                    const action = qtyBtn.getAttribute('data-action');
                    fetch(`/cart/update/${encodeURIComponent(key)}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ action: action })
                    })
                    .then(res => res.json())
                    .then(data => updateCartUI(data))
                    .catch(err => console.error(err));
                }

                // Cart Drawer Remove Handler
                const removeBtn = e.target.closest('.btn-cart-remove');
                if (removeBtn) {
                    const key = removeBtn.getAttribute('data-key');
                    fetch(`/cart/remove/${encodeURIComponent(key)}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        updateCartUI(data);
                        showToast(data.message || 'Item removed.');
                    })
                    .catch(err => console.error(err));
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
