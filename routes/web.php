<?php

use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [StorefrontController::class, 'product'])->name('product');

Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart');
Route::post('/cart/add', [StorefrontController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [StorefrontController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove/{key}', [StorefrontController::class, 'removeCartItem'])->name('cart.remove');

Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StorefrontController::class, 'processCheckout'])->name('checkout.process');

Route::get('/payment-proof/{orderNumber}', [StorefrontController::class, 'paymentProof'])->name('payment.proof');
Route::post('/payment-proof/{orderNumber}', [StorefrontController::class, 'submitPaymentProof'])->name('payment.proof.submit');

Route::get('/track', [StorefrontController::class, 'track'])->name('track');
Route::get('/custom-order', [StorefrontController::class, 'customOrder'])->name('custom.order');
