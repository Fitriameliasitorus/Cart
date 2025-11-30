<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FeedbackController;

// Halaman utama: daftar produk
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// Halaman detail produk
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Cart sudah ada
Route::post('cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('cart', [CartController::class, 'index'])->name('cart.index');

// Checkout
Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Detail pesanan
Route::get('order/{order}', [CheckoutController::class, 'show'])->name('order.show');

// Feedback untuk produk
Route::get('products/{product}/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::get('products/{product}/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('products/{product}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
