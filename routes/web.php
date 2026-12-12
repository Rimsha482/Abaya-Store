<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbayaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Customer Storefront Routes - Alrimsh Abaya Store
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/shop', [FrontendController::class, 'shop'])->name('shop');
Route::get('/sale', [FrontendController::class, 'sale'])->name('sale');
Route::get('/product/{abaya}', [FrontendController::class, 'show'])->name('product.show');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/track-order', [FrontendController::class, 'trackOrder'])->name('track.order');

// Shopping Cart Routes
Route::get('/cart', [FrontendController::class, 'cart'])->name('cart.index');
Route::post('/cart/add/{id}', [FrontendController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{key}', [FrontendController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove/{key}', [FrontendController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [FrontendController::class, 'clearCart'])->name('cart.clear');

// Checkout & Order Placement
Route::get('/checkout', [FrontendController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [FrontendController::class, 'placeOrder'])->name('checkout.place');
Route::get('/order-confirmation/{order}', [FrontendController::class, 'orderConfirmation'])->name('order.confirmation');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Customer & Admin)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Authenticated Customer Account Routes
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [FrontendController::class, 'myOrders'])->name('my.orders');
});

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard.alias');

    // Existing Admin CRUD Routes (Preserved)
    Route::resource('abayas', AbayaController::class)->except(['show']);
    Route::resource('categories', CategoryController::class);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

// Public Abaya Show Route (kept after abayas/create so wildcard never shadows create)
Route::get('/abayas/{abaya}', [AbayaController::class, 'show'])->name('abayas.show');
