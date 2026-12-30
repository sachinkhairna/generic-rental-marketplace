<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\WebProductController;
use App\Http\Controllers\Customer\LeadController;
use App\Http\Controllers\Customer\EventController;
use App\Http\Controllers\Customer\EventCalendarController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\Webhook\RazorpayWebhookController;

// ==================== GUEST & AUTH ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
// Locale Switcher (en, hi, mr, gu)
Route::get('/locale/{locale}', function (string $locale) {
    $supported = array_keys(config('locales.supported', ['en' => []]));
    if (!in_array($locale, $supported, true)) {
        $locale = config('locales.default', 'en');
    }

    session(['locale' => $locale]);
    \Illuminate\Support\Facades\Cookie::queue('app_locale', $locale, 60 * 24 * 365);

    return redirect()->back()->with('locale_changed', $locale);
})->name('locale.switch');

// Free Browser Geolocation API session endpoints (zero Google Maps API)
Route::post('/location/coordinates', function (\Illuminate\Http\Request $request, \App\Services\GeolocationService $geoService) {
    $validated = $request->validate([
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'radius' => 'nullable|numeric|min:1|max:500',
    ]);

    $geoService->storeInSession(
        (float) $validated['latitude'],
        (float) $validated['longitude'],
        isset($validated['radius']) ? (float) $validated['radius'] : null
    );

    return response()->json([
        'success' => true,
        'latitude' => round((float) $validated['latitude'], 7),
        'longitude' => round((float) $validated['longitude'], 7),
        'radius' => isset($validated['radius']) ? (float) $validated['radius'] : null,
    ]);
})->name('location.coordinates.store');

Route::post('/location/coordinates/clear', function (\App\Services\GeolocationService $geoService) {
    $geoService->clearSession();

    return response()->json(['success' => true]);
})->name('location.coordinates.clear');

// Global Search
Route::get('/search', [SearchController::class, 'index'])->name('customer.search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('customer.search.suggestions');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== PUBLIC ROUTES ====================
Route::get('/contact-us', function() { return view('customer.contact'); })->name('customer.contact');

Route::get('/categories', function() {
    $categories = \App\Models\Category::where('is_active', true)
        ->whereNull('parent_id')
        ->with(['children' => fn ($q) => $q->where('is_active', true)])
        ->withCount(['products' => fn ($q) => $q->visibleOnWeb()])
        ->orderBy('id')
        ->get();

    return view('customer.categories.index', compact('categories'));
})->name('customer.categories.browse');

Route::get('/', [HomeController::class, 'index'])->name('customer.home');
Route::get('/become-a-seller', [HomeController::class, 'becomeSeller'])->name('customer.become-seller');
Route::get('/become-a-vendor', [HomeController::class, 'becomeSeller'])->name('customer.vendor.register');
Route::get('/ad/click/{advertisement}', [HomeController::class, 'trackAdClick'])->name('customer.ad.click');
Route::get('/properties', [WebProductController::class, 'properties'])->name('customer.properties.index');
Route::get('/categories/{category}', [WebProductController::class, 'category'])->name('customer.categories.show');
Route::get('/products/{product}', [WebProductController::class, 'show'])->name('customer.products.show');
Route::get('/events', [EventController::class, 'index'])->name('customer.events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('customer.events.show');
// Lead / Requirement & Event Calendar Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/event-calendar', [EventCalendarController::class, 'index'])->name('calendar.index');
    Route::get('/post-requirement', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/post-requirement', [LeadController::class, 'store'])->name('leads.store');
   Route::get('/my-requirements', [\App\Http\Controllers\Customer\LeadController::class, 'index'])->name('leads.index');
    Route::get('/my-requirements/{id}', [\App\Http\Controllers\Customer\LeadController::class, 'show'])->name('leads.show');
    Route::post('/my-requirements/{lead}/quotes/{quote}/accept', [\App\Http\Controllers\Customer\LeadController::class, 'acceptQuote'])->name('leads.acceptQuote');
});
Route::get('/page/{slug}', [LegalController::class, 'showPublic'])->name('customer.legal.show');

// Razorpay Webhook (CSRF-exempt in bootstrap/app.php)
Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle'])->name('webhooks.razorpay');

// Public disk media file server (serves storage/app/public assets reliably without symlink or storage.local conflicts)
Route::get('/media/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
    if ($cleanPath === '' || str_contains($cleanPath, '..')) {
        abort(404);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (!$disk->exists($cleanPath)) {
        abort(404);
    }

    return response()->file($disk->path($cleanPath));
})->where('path', '.*')->name('media.serve');

// ==================== LOAD PORTAL ROUTES ====================
// This is the Laravel 11 way to load additional route files
require base_path('routes/customer.php');
require base_path('routes/vendor.php');
require base_path('routes/admin.php');
