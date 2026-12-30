<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\GeolocationService;
use App\Services\StorefrontCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index(Request $request, StorefrontCacheService $cacheService, GeolocationService $geolocation)
    {
        $data = $cacheService->getHomepageData();

        $geo = $geolocation->resolve($request);
        $nearbyRentalProducts = collect();

        if ($geo['active'] && $geo['lat'] !== null && $geo['lng'] !== null) {
            $nearbyRentalProducts = Product::visibleOnWeb()
                ->forListingMode('rent')
                ->with(['category:id,name,slug', 'vendor:id,name,city_id,latitude,longitude', 'vendor.city:id,name'])
                ->withHaversineDistance($geo['lat'], $geo['lng'], $geo['radius'], true)
                ->take(8)
                ->get();
        }

        $data['geo'] = $geo;
        $data['nearbyRentalProducts'] = $nearbyRentalProducts;

        return view('customer.home', $data);
    }

    /**
     * Full informational landing page for prospective sellers ("Become a Seller").
     */
    public function becomeSeller()
    {
        $plans = Schema::hasTable('subscription_plans')
            ? SubscriptionPlan::active()->ordered()->get()
            : collect();

        $trialPlan = $plans->first(fn ($p) => $p->isTrialPlan());

        $categories = Schema::hasTable('categories')
            ? Category::where('is_active', true)->whereNull('parent_id')->orderBy('id')->take(8)->get()
            : collect();

        $stats = [
            'sellers' => Schema::hasTable('users') ? max(10, User::where('role', 'vendor')->where('status', 'active')->count()) : 10,
            'products' => Schema::hasTable('products') ? max(30, Product::visibleOnWeb()->count()) : 30,
            'categories' => max(8, $categories->count()),
        ];

        return view('customer.become-seller', compact('plans', 'trialPlan', 'categories', 'stats'));
    }

    /**
     * Track advertisement click and redirect to its destination URL.
     */
    public function trackAdClick(Advertisement $advertisement)
    {
        $advertisement->increment('clicks');

        if ($advertisement->product) {
            return redirect()->route('customer.products.show', $advertisement->product->slug ?? $advertisement->product->id);
        }

        if ($advertisement->category) {
            return redirect()->route('customer.categories.show', $advertisement->category->slug ?? $advertisement->category->id);
        }

        return redirect()->route('customer.search', ['location' => 'Surat']);
    }
}
