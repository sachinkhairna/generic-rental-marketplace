<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ProfileController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\BookingController;
use App\Http\Controllers\Vendor\CustomerController;
use App\Http\Controllers\Vendor\SubscriptionController;
use App\Http\Controllers\Vendor\AnalyticsController;
use App\Http\Controllers\Vendor\LeadController;
use App\Http\Controllers\Vendor\PayoutController;
use App\Http\Controllers\Vendor\VendorPromotionController;

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {

    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Products
    Route::get('products/data', [ProductController::class, 'getData'])->name('products.data');
    Route::resource('products', ProductController::class)->names('products');

    // Bookings
    Route::get('bookings/data', [BookingController::class, 'getData'])->name('bookings.data');
    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/update-status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::get('bookings/{booking}/contact', [BookingController::class, 'contactCustomer'])->name('bookings.contact');
    Route::post('bookings/{booking}/send-message', [BookingController::class, 'sendMessage'])->name('bookings.send-message');
    Route::get('bookings/{booking}/map', [BookingController::class, 'viewOnMap'])->name('bookings.map');
    Route::get('bookings/{booking}/invoice', [BookingController::class, 'downloadInvoice'])->name('bookings.invoice');

    // Customers (CRM)
    Route::get('customers/data', [CustomerController::class, 'getData'])->name('customers.data');
    Route::resource('customers', CustomerController::class);

    // Business Operations
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('/subscription/trial', [SubscriptionController::class, 'activateTrial'])->name('subscription.trial');
    Route::get('/subscription/checkout/{plan}', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/subscription/apply-coupon', [SubscriptionController::class, 'applyCoupon'])->name('subscription.apply-coupon');
    Route::post('/subscription/create-order', [SubscriptionController::class, 'createOrder'])->name('subscription.create-order');
    Route::post('/subscription/verify', [SubscriptionController::class, 'verifyPayment'])->name('subscription.verify');
    Route::post('/subscription/process', [SubscriptionController::class, 'process'])->name('subscription.process');
    Route::get('/subscription/success', [SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
    Route::get('/payouts/transactions', [PayoutController::class, 'transactions'])->name('payouts.transactions');
    Route::get('/settings', function () { return view('vendor.settings.index'); })->name('settings.index');

    // Promotions & Ads
    Route::get('/promotions', [VendorPromotionController::class, 'index'])->name('promotions.index');
    Route::get('/promotions/ads', [VendorPromotionController::class, 'ads'])->name('promotions.ads');
    Route::get('/promotions/purchase/{package}', [VendorPromotionController::class, 'purchase'])->name('promotions.purchase');
    Route::post('/promotions/apply-coupon', [VendorPromotionController::class, 'applyCoupon'])->name('promotions.apply-coupon');
    Route::post('/promotions/create-order', [VendorPromotionController::class, 'createOrder'])->name('promotions.create-order');
    Route::post('/promotions/verify', [VendorPromotionController::class, 'verifyPayment'])->name('promotions.verify');
    Route::post('/promotions/checkout', [VendorPromotionController::class, 'checkout'])->name('promotions.checkout');
    Route::get('/promotions/success', [VendorPromotionController::class, 'success'])->name('promotions.success');
    Route::get('/promotions/campaigns', [VendorPromotionController::class, 'campaigns'])->name('promotions.campaigns');

     Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::post('/leads/{lead}/quote', [LeadController::class, 'submitQuote'])->name('leads.submitQuote');
});
