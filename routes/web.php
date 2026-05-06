<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OilShopController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Fix Database Limits
Route::get('/fix-db-price', function() {
    try {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE products MODIFY price DECIMAL(15,2) NOT NULL, MODIFY discount_price DECIMAL(15,2) NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE order_details MODIFY price DECIMAL(15,2) NOT NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE orders MODIFY total_amount DECIMAL(15,2) NOT NULL');
        return "Đã nâng cấp cấu trúc Database thành công! Giờ bạn có thể nhập giá hàng chục tỷ.";
    } catch (\Exception $e) {
        return "Lỗi: " . $e->getMessage();
    }
});

// Customer Routes
Route::get('/update-data', function() {
    // Step 1: Temporarily rename all slugs to avoid conflicts
    $categories = \App\Models\Category::all();
    foreach ($categories as $c) {
        $c->slug = 'temp-' . $c->id . '-' . time();
        $c->save();
    }

    // Step 2: Apply the final priority names and slugs
    $updates = [
        1 => ['name' => 'Đồ chơi xe', 'slug' => 'do-choi-xe'],
        2 => ['name' => 'Phụ tùng máy', 'slug' => 'phu-tung-may'],
        3 => ['name' => 'Hệ thống phanh', 'slug' => 'he-thong-phanh'],
        4 => ['name' => 'Nhông sên dĩa', 'slug' => 'nhong-sen-dia'],
        5 => ['name' => 'Dầu nhớt & Phụ gia', 'slug' => 'dau-nhot-phu-gia']
    ];
    foreach ($updates as $id => $data) {
        $c = \App\Models\Category::find($id);
        if ($c) {
            $c->name = $data['name'];
            $c->slug = $data['slug'];
            $c->save();
        }
    }

    // Step 3: Add sample accessory products to Category ID 1
    $accessories = [
        [
            'name' => 'Heo dầu Brembo Billet 2 Pis',
            'price' => 5500000,
            'discount_price' => 5200000,
            'image' => 'https://images.unsplash.com/photo-1589133096052-7a0808269784?q=80&w=640&auto=format&fit=crop',
            'description' => 'Heo dầu Brembo Billet chính hãng, lực phanh mạnh mẽ, tản nhiệt tốt.',
            'is_featured' => true
        ],
        [
            'name' => 'Phuộc Ohlins HO 110 cho SH',
            'price' => 15000000,
            'discount_price' => 14500000,
            'image' => 'https://images.unsplash.com/photo-1599812189611-69b939347b2b?q=80&w=640&auto=format&fit=crop',
            'description' => 'Phuộc Ohlins chính hãng Thụy Điển, êm ái trên mọi cung đường.',
            'is_new' => true
        ],
        [
            'name' => 'Tay thắng CRG Carbon',
            'price' => 2500000,
            'discount_price' => 2200000,
            'image' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=640&auto=format&fit=crop',
            'description' => 'Tay thắng CRG sợi carbon siêu nhẹ, cảm giác bóp phanh êm ái.',
            'is_sale' => true
        ]
    ];

    foreach ($accessories as $item) {
        \App\Models\Product::updateOrCreate(
            ['name' => $item['name']],
            array_merge($item, [
                'category_id' => 1,
                'slug' => \Illuminate\Support\Str::slug($item['name']),
                'stock' => 10,
                'details' => 'Sản phẩm chính hãng bảo hành 12 tháng.'
            ])
        );
    }

    return "Data updated successfully! Accessories are now primary, slugs fixed, and products added.";
});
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

// Forgot Password
Route::get('/input-email', [AuthController::class, 'getInputEmail'])->name('getInputEmail');
Route::post('/input-email', [AuthController::class, 'postInputEmail'])->name('postInputEmail');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/buy/{id}', [CartController::class, 'buyNow'])->name('cart.buyNow');
Route::get('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::get('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/cart/checkout-selection', [CartController::class, 'checkoutSelection'])->name('cart.checkout.selection');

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
