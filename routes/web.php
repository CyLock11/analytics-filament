<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/productos');

Route::get('/productos', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/productos/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/carrito', [CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/carrito/{slug}', [CartController::class, 'add'])
        ->name('cart.add');
    Route::patch('/carrito/articulos/{cartItemId}', [CartController::class, 'update'])
        ->name('cart.update');
    Route::delete('/carrito/articulos/{cartItemId}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'create'])
        ->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/pedidos', [OrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])
        ->name('orders.show');
});

require __DIR__ . '/auth.php';