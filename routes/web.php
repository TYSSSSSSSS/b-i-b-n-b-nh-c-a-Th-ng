<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OilShopController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Customer Routes
Route::get('/', [OilShopController::class, 'index'])->name('home');
Route::get('/product/{id}', [OilShopController::class, 'show'])->name('product.show');
Route::get('/category/{slug}', [OilShopController::class, 'category'])->name('category');
Route::get('/about', [OilShopController::class, 'about'])->name('about');
Route::get('/contact', [OilShopController::class, 'contact'])->name('contact');
Route::post('/contact', [OilShopController::class, 'postContact'])->name('contact.post');

// API Routes
Route::get('/api/search-suggestions', [OilShopController::class, 'searchSuggestions']);
Route::get('/api/recent-orders', [OilShopController::class, 'recentOrders']);
Route::get('/api/oil-selector', [OilShopController::class, 'oilSelectorData']);

// Authentication
Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');
Route::get('/register', [AuthController::class, 'getRegister'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::get('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Customer Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/orders', [App\Http\Controllers\ProfileController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{id}', [App\Http\Controllers\ProfileController::class, 'orderDetail'])->name('orders.show');
    Route::get('/favorites', [App\Http\Controllers\ProfileController::class, 'favorites'])->name('favorites');
    Route::get('/favorite/toggle/{id}', [App\Http\Controllers\ProfileController::class, 'toggleFavorite'])->name('favorite.toggle');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Reviews
    Route::post('/product/{id}/review', [OilShopController::class, 'postReview'])->name('product.review');
});

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

// Admin Routes
Route::prefix('admin')->middleware(['is_admin'])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('slides', App\Http\Controllers\Admin\SlideController::class);
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class);
    Route::resource('contacts', App\Http\Controllers\Admin\ContactController::class);
    Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class);
});
