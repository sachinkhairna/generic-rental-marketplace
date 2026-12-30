<?php

namespace App\Services;

use App\Models\Advertisement;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\City;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Review;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class StorefrontCacheService
{
    public const VERSION_KEY = 'storefront.cache_version';

    /**
     * Current cache version token (allows instant O(1) invalidation across all cache drivers).
     */
    public function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }

    /**
     * Invalidate all storefront Cache::forever payloads immediately on catalog/plan/ad/campaign changes.
     */
    public static function flush(): void
    {
        Cache::forget('homepage_data');

        $current = (int) Cache::get(self::VERSION_KEY, 1);
        Cache::forever(self::VERSION_KEY, $current + 1);
    }

    /**
     * Get the complete homepage payload cached forever.
     */
    public function getHomepageData(): array
    {
        $v = $this->version();

        return Cache::rememberForever("storefront.homepage.v{$v}", function () {
            $today = now()->toDateString();

            // 1. Active Subscription Plans (for Vendor Acquisition + Plan Priority)
            $vendorPlans = Schema::hasTable('subscription_plans')
                ? SubscriptionPlan::active()->ordered()->get()
                : collect();

            // 2. Plan-Weighted Active Advertisement Banners
            $rankedAds = $this->fetchRankedAdvertisements($today);
            $heroBanners = $rankedAds->whereIn('type', ['Homepage Banner', 'hero_banner'])->values()->take(4);
            $planPromoBanners = $rankedAds->values()->take(6);

            // Keep backward compatibility with $banners
            $banners = $heroBanners->isNotEmpty() ? $heroBanners : $planPromoBanners->take(3);

            // 3. Categories (Parent categories with visible approved product counts)
            $categories = Schema::hasTable('categories')
                ? Category::where('is_active', true)
                    ->whereNull('parent_id')
                    ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('id')])
                    ->withCount(['products' => fn ($q) => $q->visibleOnWeb()])
                    ->orderBy('id')
                    ->take(10)
                    ->get(['id', 'name', 'icon', 'image', 'slug', 'description'])
                : collect();

            // 4. Featured Products weighted by vendor plan & active featured ads
            $featuredProducts = $this->fetchFeaturedProducts($rankedAds);

            // 5. Ladies Fashion Spotlight (Saree, Kurti, Jewellery, Lehenga)
            $fashionProducts = Schema::hasTable('products')
                ? Product::visibleOnWeb()
                    ->where(function ($q) {
                        $q->whereHas('category', fn ($c) => $c->where('slug', 'fashion-attire'))
                          ->orWhereHas('subcategory', fn ($c) => $c->whereIn('slug', ['designer-sarees', 'kurtis-anarkali-sets', 'bridal-jewellery-sets', 'bridal-lehengas']));
                    })
                    ->with(['category:id,name,slug', 'subcategory:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name', 'vendor.activeSubscription.plan:id,name,slug,badge_color'])
                    ->orderByDesc('is_featured')
                    ->latest()
                    ->take(8)
                    ->get()
                : collect();

            // 6. Program & Event Rental Combos (College Program, Baby Shower, Wedding Combo)
            $comboProducts = Schema::hasTable('products')
                ? Product::visibleOnWeb()
                    ->whereNotNull('combo_tag')
                    ->where('combo_tag', '!=', '')
                    ->with(['category:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name', 'vendor.activeSubscription.plan:id,name,slug,badge_color'])
                    ->orderByDesc('is_featured')
                    ->latest()
                    ->take(6)
                    ->get()
                : collect();

            // 7. Property Rent Listings
            $propertyListings = Schema::hasTable('products')
                ? Product::visibleOnWeb()
                    ->property()
                    ->with(['category:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name', 'vendor.activeSubscription.plan:id,name,slug,badge_color'])
                    ->orderByDesc('is_featured')
                    ->latest()
                    ->take(6)
                    ->get()
                : collect();

            // 8. Active Campaigns & Festival Offers
            $allCampaigns = Schema::hasTable('campaigns')
                ? Campaign::where('status', 'active')
                    ->whereDate('end_date', '>=', $today)
                    ->orderByRaw("CASE WHEN type IN ('Festival', 'Seasonal') THEN 0 ELSE 1 END")
                    ->orderBy('end_date')
                    ->get()
                : collect();

            $activeCampaign = $allCampaigns->first();
            $festivalCampaigns = $allCampaigns->take(4);

            // 9. Festival & Customer Coupons
            $festivalCoupons = Schema::hasTable('coupons')
                ? Coupon::active()
                    ->forContext(CouponValidationService::CONTEXT_BOOKING)
                    ->orderByDesc('discount_value')
                    ->take(4)
                    ->get()
                : collect();

            // 10. Live Marketplace Stats (Admin-approved only)
            $stats = [
                'products' => Schema::hasTable('products') ? Product::visibleOnWeb()->count() : 0,
                'vendors' => Schema::hasTable('users') ? User::where('role', 'vendor')->where('status', 'active')->count() : 0,
                'categories' => Schema::hasTable('categories') ? Category::where('is_active', true)->count() : 0,
                'cities' => Schema::hasTable('products')
                    ? Product::visibleOnWeb()->whereNotNull('property_city')->distinct('property_city')->count('property_city') + 1
                    : 1,
            ];

            return [
                'banners' => $banners,
                'heroBanners' => $heroBanners,
                'planPromoBanners' => $planPromoBanners,
                'categories' => $categories,
                'featuredProducts' => $featuredProducts,
                'fashionProducts' => $fashionProducts,
                'comboProducts' => $comboProducts,
                'propertyListings' => $propertyListings,
                'activeCampaign' => $activeCampaign,
                'festivalCampaigns' => $festivalCampaigns,
                'festivalCoupons' => $festivalCoupons,
                'vendorPlans' => $vendorPlans,
                'stats' => $stats,
            ];
        });
    }

    /**
     * Get cached navigation categories & subcategories for RENT and BUY header dropdowns.
     */
    public function getNavCategories(): Collection
    {
        if (!Schema::hasTable('categories')) {
            return collect();
        }

        $v = $this->version();

        return Cache::rememberForever("storefront.nav_categories.v{$v}", function () {
            return Category::where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('id')])
                ->withCount(['products' => fn ($q) => $q->visibleOnWeb()])
                ->orderBy('id')
                ->get(['id', 'name', 'slug', 'icon', 'image']);
        });
    }

    /**
     * Get cached plan-weighted banners for a specific Category page.
     */
    public function getCategoryBanners(int $categoryId): Collection
    {
        $v = $this->version();

        return Cache::rememberForever("storefront.category_ads.{$categoryId}.v{$v}", function () use ($categoryId) {
            $today = now()->toDateString();

            return $this->fetchRankedAdvertisements($today)
                ->filter(fn ($ad) => (int) $ad->target_category_id === $categoryId || $ad->type === 'Homepage Banner')
                ->take(3)
                ->values();
        });
    }

    /**
     * Get cached active festival campaigns & coupons for category/search/property portals.
     */
    public function getActiveOffersBar(): array
    {
        $v = $this->version();

        return Cache::rememberForever("storefront.offers_bar.v{$v}", function () {
            $today = now()->toDateString();

            return [
                'campaign' => Schema::hasTable('campaigns')
                    ? Campaign::where('status', 'active')->whereDate('end_date', '>=', $today)->orderBy('end_date')->first()
                    : null,
                'coupons' => Schema::hasTable('coupons')
                    ? Coupon::active()->forContext(CouponValidationService::CONTEXT_BOOKING)->take(3)->get()
                    : collect(),
            ];
        });
    }

    /**
     * Rank active advertisements using Business Logic based on Vendor Subscription Plan + Ad Package Tier.
     */
    protected function fetchRankedAdvertisements(string $today): Collection
    {
        if (!Schema::hasTable('advertisements')) {
            return collect();
        }

        $ads = Advertisement::where('status', 'active')
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            })
            ->with([
                'vendor:id,name,status,city_id',
                'vendor.city:id,name',
                'vendor.activeSubscription.plan:id,name,slug,badge_color,commission_rate,max_featured_products',
                'package:id,name,slug,ad_type,icon',
                'category:id,name,slug',
                'product:id,name,slug,price_per_unit,rental_type,images',
            ])
            ->get();

        return $ads->filter(function (Advertisement $ad) {
            // Platform/owner ads always pass
            if (!$ad->vendor_id) {
                return true;
            }
            if (!$ad->vendor || $ad->vendor->status !== 'active') {
                return false;
            }
            // Exclude vendors whose subscription is explicitly suspended
            $latestSubStatus = VendorSubscription::where('vendor_id', $ad->vendor_id)->latest('id')->value('status');
            return $latestSubStatus !== 'suspended';
        })->map(function (Advertisement $ad) {
            $plan = $ad->vendor?->activeSubscription?->plan;
            $planSlug = $plan?->slug ?? ($ad->vendor_id ? 'free' : 'platform');

            $planWeight = match ($planSlug) {
                'premium' => 400,
                'pro' => 300,
                'basic' => 200,
                '3-day-free-trial' => 150,
                'platform' => 450,
                default => 100,
            };

            $packageWeight = match ($ad->type) {
                'Homepage Banner', 'hero_banner' => 120,
                'Featured Vendor' => 90,
                'Category Banner' => 70,
                'Featured Product' => 50,
                default => 30,
            };

            $planBadge = match ($planSlug) {
                'premium' => 'Premium Partner',
                'pro' => 'Pro Plan',
                'basic' => 'Basic Verified',
                '3-day-free-trial' => 'Trial Spotlight',
                'platform' => 'Official Spotlight',
                default => 'Verified Vendor',
            };

            $targetUrl = route('customer.search', ['location' => 'Surat']);
            if ($ad->product) {
                $targetUrl = route('customer.products.show', $ad->product->slug ?? $ad->product->id);
            } elseif ($ad->category) {
                $targetUrl = route('customer.categories.show', $ad->category->slug ?? $ad->category->id);
            }

            $ad->setAttribute('priority_score', $planWeight + $packageWeight);
            $ad->setAttribute('plan_slug', $planSlug);
            $ad->setAttribute('plan_badge', $planBadge);
            $ad->setAttribute('plan_name', $plan?->name ?? ($ad->vendor_id ? 'Standard' : 'Platform'));
            $ad->setAttribute('target_url', route('customer.ad.click', $ad->id));
            $ad->setAttribute('resolved_destination_url', $targetUrl);

            return $ad;
        })->sortByDesc('priority_score')->values();
    }

    /**
     * Fetch featured products prioritized by vendor subscription plan & active ad boosts.
     */
    protected function fetchFeaturedProducts(Collection $rankedAds): Collection
    {
        if (!Schema::hasTable('products')) {
            return collect();
        }

        $boostedProductIds = $rankedAds->pluck('target_product_id')->filter()->unique()->all();

        $products = Product::visibleOnWeb()
            ->where(function ($q) use ($boostedProductIds) {
                $q->where('is_featured', true);
                if (!empty($boostedProductIds)) {
                    $q->orWhereIn('id', $boostedProductIds);
                }
            })
            ->with([
                'category:id,name,slug',
                'vendor:id,name,city_id',
                'vendor.city:id,name',
                'vendor.activeSubscription.plan:id,name,slug,badge_color',
            ])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(18)
            ->get();

        return $products->sortByDesc(function (Product $product) use ($boostedProductIds) {
            $planSlug = $product->vendor?->activeSubscription?->plan?->slug ?? 'free';
            $planScore = match ($planSlug) {
                'premium' => 400,
                'pro' => 300,
                'basic' => 200,
                '3-day-free-trial' => 150,
                default => 100,
            };
            $adBoost = in_array($product->id, $boostedProductIds, true) ? 100 : 0;

            return $planScore + $adBoost + ($product->is_featured ? 50 : 0);
        })->take(6)->values();
    }

    public static function registerInvalidationHooks(): void
    {
        $flush = static fn () => self::flush();

        foreach ([
            Product::class,
            Category::class,
            Advertisement::class,
            Campaign::class,
            SubscriptionPlan::class,
            VendorSubscription::class,
            Coupon::class,
            User::class,
            Review::class,
        ] as $modelClass) {
            if (class_exists($modelClass)) {
                $modelClass::saved($flush);
                $modelClass::deleted($flush);
            }
        }
    }
}
