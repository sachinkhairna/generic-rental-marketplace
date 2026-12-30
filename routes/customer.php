<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\WebDashboardController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Vendor\ProductController; // Assuming review/like is here based on your code
use App\Http\Controllers\Customer\WebProductController;
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [WebDashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [WebDashboardController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{booking}', [WebDashboardController::class, 'showBooking'])->name('bookings.show');
    Route::delete('/bookings/{booking}/cancel', [WebDashboardController::class, 'cancelBooking'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/invoice', [WebDashboardController::class, 'downloadInvoice'])->name('bookings.invoice');
    Route::get('/wallet', [WebDashboardController::class, 'wallet'])->name('wallet');

    // Booking & Checkout Flow
    Route::get('/checkout/{product}', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.apply-coupon');
    Route::post('/checkout/razorpay/create-order', [CheckoutController::class, 'createOrder'])->name('checkout.create-order');
    Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'verifyPayment'])->name('checkout.verify');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Interactions
    Route::post('/products/{product}/review', [WebProductController::class, 'storeReview'])->name('products.review');
    Route::post('/products/{product}/like', [WebProductController::class, 'toggleLike'])->name('products.like');
    Route::get('/wishlist', [WebProductController::class, 'wishlist'])->name('wishlist');
});
