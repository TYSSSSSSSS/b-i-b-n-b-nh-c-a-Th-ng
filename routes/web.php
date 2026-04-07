<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function() {
    return redirect()->route('foods.index');
})->name('home');
Route::resource('foods', App\Http\Controllers\FoodController::class)->only(['index', 'show']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('foods', App\Http\Controllers\Admin\FoodController::class);
});

Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/buy-now/{id}', [App\Http\Controllers\CartController::class, 'buyNow'])->name('cart.buyNow');
Route::patch('/cart/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
