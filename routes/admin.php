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
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\CommissionSettingController;
use App\Http\Controllers\Admin\SubscriptionManagementController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Vendors (approval routes placed before resource wildcard {vendor})
    Route::get('vendors/approval', [VendorController::class, 'approval'])->name('vendors.approval');
    Route::post('vendors/{vendor}/approve', [VendorController::class, 'approve'])->name('vendors.approve');
    Route::post('vendors/{vendor}/reject', [VendorController::class, 'reject'])->name('vendors.reject');
    Route::post('vendors/{vendor}/toggle-status', [VendorController::class, 'toggleStatus'])->name('vendors.toggle-status');
    Route::resource('vendors', VendorController::class)->except(['destroy']);
    Route::delete('vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');

    // Categories
    Route::get('categories/data', [CategoryController::class, 'getData'])->name('categories.data');
    Route::resource('categories', CategoryController::class);
    Route::get('/categories/{id}/subcategories', [CategoryController::class, 'subcategories'])->name('categories.subcategories');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/moderation', [ProductController::class, 'moderation'])->name('products.moderation');
    Route::post('/products/{id}/approve', [ProductController::class, 'approve'])->name('products.approve');
    Route::post('/products/{id}/reject', [ProductController::class, 'reject'])->name('products.reject');
    Route::post('/products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');

    // Customer Requirements / Leads Moderation
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::post('/leads/{lead}/approve', [LeadController::class, 'approve'])->name('leads.approve');
    Route::post('/leads/{lead}/reject', [LeadController::class, 'reject'])->name('leads.reject');

    // Bookings
    Route::resource('bookings', BookingController::class)->except(['create', 'edit', 'store', 'update', 'destroy']);
    Route::post('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');

    // Campaigns & Ads
    Route::resource('campaigns', CampaignController::class)->except(['show']);
    Route::resource('advertisements', AdvertisementController::class);
    Route::post('advertisements/{id}/approve', [AdvertisementController::class, 'approve'])->name('advertisements.approve');
    Route::post('advertisements/{id}/reject', [AdvertisementController::class, 'reject'])->name('advertisements.reject');

    // Master Plans & Monetization (Subscription Plans + Ad Packages)
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
    Route::post('/plans/subscriptions', [PlanController::class, 'storeSubscriptionPlan'])->name('plans.subscriptions.store');
    Route::put('/plans/subscriptions/{plan}', [PlanController::class, 'updateSubscriptionPlan'])->name('plans.subscriptions.update');
    Route::patch('/plans/subscriptions/{plan}/toggle-status', [PlanController::class, 'toggleSubscriptionPlanStatus'])->name('plans.subscriptions.toggle');
    Route::delete('/plans/subscriptions/{plan}', [PlanController::class, 'destroySubscriptionPlan'])->name('plans.subscriptions.destroy');

    Route::post('/plans/ad-packages', [PlanController::class, 'storeAdPackage'])->name('plans.ad-packages.store');
    Route::put('/plans/ad-packages/{package}', [PlanController::class, 'updateAdPackage'])->name('plans.ad-packages.update');
    Route::patch('/plans/ad-packages/{package}/toggle-status', [PlanController::class, 'toggleAdPackageStatus'])->name('plans.ad-packages.toggle');
    Route::delete('/plans/ad-packages/{package}', [PlanController::class, 'destroyAdPackage'])->name('plans.ad-packages.destroy');

    // Commission Settings & Special Case Overrides (Festival / Big Vendor / Emergency / Inactive Plan)
    Route::get('/commission-settings', [CommissionSettingController::class, 'index'])->name('commission.index');
    Route::post('/commission-settings/defaults', [CommissionSettingController::class, 'updateDefaults'])->name('commission.defaults');
    Route::post('/commission-settings/festival', [CommissionSettingController::class, 'updateFestivalOverride'])->name('commission.festival');
    Route::post('/commission-settings/emergency', [CommissionSettingController::class, 'updateEmergencyOverride'])->name('commission.emergency');
    Route::post('/commission-settings/vendor-override', [CommissionSettingController::class, 'storeVendorOverride'])->name('commission.vendor.store');
    Route::delete('/commission-settings/vendor-override/{vendor}', [CommissionSettingController::class, 'destroyVendorOverride'])->name('commission.vendor.destroy');

    // Vendor Subscriptions & Razorpay Transactions
    Route::get('/subscriptions', [SubscriptionManagementController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscriptions/assign', [SubscriptionManagementController::class, 'assignPlan'])->name('subscriptions.assign');
    Route::post('/subscriptions/{subscription}/extend', [SubscriptionManagementController::class, 'extend'])->name('subscriptions.extend');
    Route::patch('/subscriptions/{subscription}/toggle-status', [SubscriptionManagementController::class, 'toggleStatus'])->name('subscriptions.toggle');
    Route::get('/transactions', [SubscriptionManagementController::class, 'transactions'])->name('transactions.index');

    // Growth & Marketing
    Route::get('/growth/coupons', [GrowthController::class, 'coupons'])->name('growth.coupons');
    Route::get('/growth/coupons/create', [GrowthController::class, 'createCoupon'])->name('growth.coupons.create');
    Route::post('/growth/coupons', [GrowthController::class, 'storeCoupon'])->name('growth.coupons.store');
    Route::get('/growth/coupons/{id}/edit', [GrowthController::class, 'editCoupon'])->name('growth.coupons.edit');
    Route::put('/growth/coupons/{id}', [GrowthController::class, 'updateCoupon'])->name('growth.coupons.update');
    Route::patch('/growth/coupons/{id}/toggle', [GrowthController::class, 'toggleCouponStatus'])->name('growth.coupons.toggle');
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
    Route::post('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });
