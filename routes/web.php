<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\WebProductController;
use App\Http\Controllers\Customer\LeadController;
use App\Http\Controllers\Customer\EventController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Customer\SearchController;

// ==================== GUEST & AUTH ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/become-a-vendor', [AuthController::class, 'showRegister'])->name('customer.vendor.register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
// Global Search
Route::get('/search', [SearchController::class, 'index'])->name('customer.search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('customer.search.suggestions');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== PUBLIC ROUTES ====================
Route::get('/contact-us', function() { return view('customer.contact'); })->name('customer.contact');

Route::get('/categories', function() {
    $categories = [
        ['id' => 1, 'name' => 'Wedding & Events', 'icon' => '', 'count' => 450, 'description' => 'Chairs, tables, decor, and more'],
        ['id' => 2, 'name' => 'Electronics', 'icon' => '', 'count' => 280, 'description' => 'Cameras, projectors, sound systems'],
        ['id' => 3, 'name' => 'Furniture', 'icon' => '', 'count' => 220, 'description' => 'Sofas, tables, beds, chairs'],
        ['id' => 4, 'name' => 'Fashion', 'icon' => '👗', 'count' => 180, 'description' => 'Lehengas, sherwanis, jewelry'],
        ['id' => 5, 'name' => 'Vehicles', 'icon' => '🚗', 'count' => 95, 'description' => 'Cars, bikes, tempos'],
        ['id' => 6, 'name' => 'Sports', 'icon' => '⚽', 'count' => 65, 'description' => 'Cricket kits, gym equipment'],
    ];
    return view('customer.categories.index', compact('categories'));
})->name('customer.categories.browse');

Route::get('/', [HomeController::class, 'index'])->name('customer.home');
Route::get('/categories/{category}', [WebProductController::class, 'category'])->name('customer.categories.show');
Route::get('/products/{product}', [WebProductController::class, 'show'])->name('customer.products.show');
Route::get('/events', [EventController::class, 'index'])->name('customer.events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('customer.events.show');
// Lead / Requirement Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/post-requirement', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/post-requirement', [LeadController::class, 'store'])->name('leads.store');
   Route::get('/my-requirements', [\App\Http\Controllers\Customer\LeadController::class, 'index'])->name('leads.index');
    Route::get('/my-requirements/{id}', [\App\Http\Controllers\Customer\LeadController::class, 'show'])->name('leads.show');
    Route::post('/my-requirements/{lead}/quotes/{quote}/accept', [\App\Http\Controllers\Customer\LeadController::class, 'acceptQuote'])->name('leads.acceptQuote');
});
Route::get('/page/{slug}', [LegalController::class, 'showPublic'])->name('customer.legal.show');

// ==================== LOAD PORTAL ROUTES ====================
// This is the Laravel 11 way to load additional route files
require base_path('routes/customer.php');
require base_path('routes/vendor.php');
require base_path('routes/admin.php');
