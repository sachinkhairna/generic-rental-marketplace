<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\GrowthController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReviewController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Vendors
    Route::resource('vendors', VendorController::class)->except(['destroy']);
    Route::delete('vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::get('vendors/approval', [VendorController::class, 'approval'])->name('vendors.approval');
    Route::post('vendors/{vendor}/approve', [VendorController::class, 'approve'])->name('vendors.approve');
    Route::post('vendors/{vendor}/reject', [VendorController::class, 'reject'])->name('vendors.reject');

    // Categories
    Route::get('categories/data', [CategoryController::class, 'getData'])->name('categories.data');
    Route::resource('categories', CategoryController::class);
    Route::get('/categories/{id}/subcategories', [CategoryController::class, 'subcategories'])->name('categories.subcategories');

    // Products
    Route::get('/products/moderation', [ProductController::class, 'moderation'])->name('products.moderation');
    Route::post('/products/{id}/approve', [ProductController::class, 'approve'])->name('products.approve');

    // Bookings
    Route::resource('bookings', BookingController::class)->except(['create', 'edit', 'store', 'update', 'destroy']);
    Route::post('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');

    // Campaigns & Ads
    Route::resource('campaigns', CampaignController::class)->except(['show']);
    Route::resource('advertisements', AdvertisementController::class);

    // Growth & Marketing
    Route::get('/growth/coupons', [GrowthController::class, 'coupons'])->name('growth.coupons');
    Route::get('/growth/coupons/create', [GrowthController::class, 'createCoupon'])->name('growth.coupons.create');
    Route::post('/growth/coupons', [GrowthController::class, 'storeCoupon'])->name('growth.coupons.store');
    Route::get('/growth/coupons/{id}/edit', [GrowthController::class, 'editCoupon'])->name('growth.coupons.edit');
    Route::put('/growth/coupons/{id}', [GrowthController::class, 'updateCoupon'])->name('growth.coupons.update');
    Route::delete('/growth/coupons/{id}', [GrowthController::class, 'destroyCoupon'])->name('growth.coupons.destroy');
    Route::get('/growth/referrals', [GrowthController::class, 'referrals'])->name('growth.referrals');

    Route::get('/growth/loyalty', [GrowthController::class, 'loyalty'])->name('growth.loyalty');
    Route::get('/growth/loyalty/create', [GrowthController::class, 'createLoyalty'])->name('growth.loyalty.create');
    Route::post('/growth/loyalty', [GrowthController::class, 'storeLoyalty'])->name('growth.loyalty.store');
    Route::get('/growth/loyalty/{id}/edit', [GrowthController::class, 'editLoyalty'])->name('growth.loyalty.edit');
    Route::put('/growth/loyalty/{id}', [GrowthController::class, 'updateLoyalty'])->name('growth.loyalty.update');
    Route::delete('/growth/loyalty/{id}', [GrowthController::class, 'destroyLoyalty'])->name('growth.loyalty.destroy');

    // Legal & CMS
    Route::get('/legal/pages', [LegalController::class, 'pages'])->name('legal.pages');
    Route::get('/legal/pages/create', [LegalController::class, 'create'])->name('legal.create');
    Route::post('/legal/pages', [LegalController::class, 'store'])->name('legal.store');
    Route::get('/legal/pages/{id}/edit', [LegalController::class, 'edit'])->name('legal.edit');
    Route::put('/legal/pages/{id}', [LegalController::class, 'update'])->name('legal.update');
    Route::get('/legal/pages/{id}', [LegalController::class, 'show'])->name('legal.show');
    Route::delete('/legal/pages/{id}', [LegalController::class, 'destroy'])->name('legal.destroy');

    // Trust & Moderation
    Route::get('/moderation/trust', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/trust/{id}', [ModerationController::class, 'show'])->name('moderation.show');
    Route::post('/moderation/trust/{id}/resolve', [ModerationController::class, 'resolve'])->name('moderation.resolve');
    Route::post('/moderation/trust/{id}/dismiss', [ModerationController::class, 'dismiss'])->name('moderation.dismiss');

    // Reviews Management
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });
