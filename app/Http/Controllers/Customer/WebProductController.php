<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Booking;
use App\Services\GeolocationService;
use App\Services\StorefrontCacheService;
use Illuminate\Http\Request;

class WebProductController extends Controller
{
     public function category($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $childIds = $category->children()->pluck('id');
        $mode = in_array($request->get('mode'), ['rent', 'buy'], true) ? $request->get('mode') : null;
        $geo = app(GeolocationService::class)->resolve($request);

        $query = Product::visibleOnWeb()
            ->where(function ($q) use ($category, $childIds) {
                $q->where('products.category_id', $category->id)
                  ->orWhereIn('products.subcategory_id', $childIds->push($category->id));
            })
            ->forListingMode($mode)
            ->with(['vendor:id,name,city_id,latitude,longitude', 'vendor.city:id,name', 'vendor.activeSubscription.plan:id,name,slug']);

        if ($request->filled('combo')) {
            $query->where('products.combo_tag', 'like', '%' . $request->combo . '%');
        }

        $this->applyListingFilters($query, $request, $geo);

        $products = $query->paginate(12)->withQueryString();
        $cacheService = app(StorefrontCacheService::class);
        $categoryBanners = $cacheService->getCategoryBanners($category->id);
        $offersBar = $cacheService->getActiveOffersBar();

        return view('customer.products.index', compact('category', 'products', 'categoryBanners', 'offersBar', 'mode', 'geo'));
    }

    public function properties(Request $request)
    {
        $category = Category::where('slug', 'property-rent')->where('is_active', true)->first();
        if (!$category) {
            $category = new Category([
                'name' => 'Property & Real Estate Rentals',
                'slug' => 'property-rent',
                'description' => 'Verified apartments, villas, party plots, and commercial spaces for rent.',
            ]);
        }

        $geo = app(GeolocationService::class)->resolve($request);

        $query = Product::visibleOnWeb()
            ->property()
            ->with(['category:id,name,slug', 'vendor:id,name,city_id,latitude,longitude', 'vendor.city:id,name', 'vendor.activeSubscription.plan:id,name,slug']);

        if ($request->filled('property_type')) {
            $query->where('products.property_type', $request->property_type);
        }
        if ($request->filled('bhk')) {
            $query->where('products.bhk', $request->bhk);
        }
        if ($request->filled('furnishing')) {
            $query->where('products.furnishing', $request->furnishing);
        }
        if ($request->filled('city')) {
            $city = $request->city;
            $query->where(function ($q) use ($city) {
                $q->where('products.property_city', 'LIKE', "%{$city}%")
                  ->orWhere('products.property_locality', 'LIKE', "%{$city}%");
            });
        }

        $this->applyListingFilters($query, $request, $geo);

        $products = $query->paginate(12)->withQueryString();
        $cacheService = app(StorefrontCacheService::class);
        $categoryBanners = $category->id ? $cacheService->getCategoryBanners($category->id) : collect();
        $offersBar = $cacheService->getActiveOffersBar();
        $isPropertyPage = true;

        return view('customer.products.index', compact('category', 'products', 'categoryBanners', 'offersBar', 'isPropertyPage', 'geo'));
    }

    protected function applyListingFilters($query, Request $request, array $geo = []): void
    {
        if ($request->filled('min_price')) {
            $query->where('products.price_per_unit', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('products.price_per_unit', '<=', $request->max_price);
        }

        if ($request->has('rental_type') && is_array($request->rental_type)) {
            $mappedTypes = [];
            foreach ($request->rental_type as $type) {
                $lower = strtolower($type);
                if ($lower === 'event based') $lower = 'event_based';
                $mappedTypes[] = $lower;
            }
            $query->whereIn('products.rental_type', $mappedTypes);
        }

        $hasGeo = !empty($geo['active']) && $geo['lat'] !== null && $geo['lng'] !== null;
        $sortBy = $request->get('sort_by', $hasGeo ? 'nearby' : 'recommended');

        if ($hasGeo) {
            $sortNearestFirst = in_array($sortBy, ['nearby', 'recommended'], true);
            $query->withHaversineDistance(
                (float) $geo['lat'],
                (float) $geo['lng'],
                $geo['radius'] ?? null,
                $sortNearestFirst
            );
        }

        if ($sortBy === 'price_low') {
            $query->orderBy('products.price_per_unit', 'asc');
        } elseif ($sortBy === 'price_high') {
            $query->orderBy('products.price_per_unit', 'desc');
        } elseif ($sortBy === 'newest') {
            $query->orderBy('products.created_at', 'desc');
        } else {
            $query->orderByDesc('products.is_featured')->orderBy('products.created_at', 'desc');
        }
    }


    // 👇 UPDATED: Accepts $identifier and searches by slug OR id
    public function show($identifier)
    {
        // Search by slug first, fallback to ID if slug is numeric (only admin-approved active items)
        $product = Product::visibleOnWeb()
            ->where(function ($q) use ($identifier) {
                $q->where('slug', $identifier);
                if (is_numeric($identifier)) {
                    $q->orWhere('id', $identifier);
                }
            })
            ->with(['category:id,name,slug', 'subcategory:id,name,slug', 'vendor:id,name,phone,city_id', 'vendor.city:id,name'])
            ->firstOrFail();

        // Fetch related products from the same category
        $relatedProducts = Product::visibleOnWeb()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $extra = Product::visibleOnWeb()
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->with(['category:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name'])
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->concat($extra);
        }

        $reviews = Review::where('product_id', $product->id)
            ->approved()
            ->with('customer:id,name')
            ->latest()
            ->get();

        // Calculate average rating (rounded to 1 decimal) and total count
        $averageRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
        $totalReviews = $reviews->count();

        return view('customer.products.show', compact('product', 'relatedProducts',  'reviews',
            'averageRating',
            'totalReviews'));
    }

    public function toggleLike(Request $request, Product $product)
{
    if (!auth()->check()) {
        return response()->json([
            'success' => false,
            'message' => 'Please login to like products'
        ], 401);
    }

    $user = auth()->user();
    $isLiked = $product->likedByUsers()->where('customer_id', $user->id)->exists();

    if ($isLiked) {
        // Unlike
        $product->likedByUsers()->detach($user->id);
        $liked = false;
    } else {
        // Like
        $product->likedByUsers()->attach($user->id);
        $liked = true;
    }

    return response()->json([
        'success' => true,
        'liked' => $liked,
        'likesCount' => $product->likedByUsers()->count()
    ]);
}

public function wishlist()
    {
        $user = auth()->user();

        $products = Product::whereHas('likedByUsers', function ($query) use ($user) {
            $query->where('customer_id', $user->id);
        })
        ->with(['vendor:id,name', 'category:id,name'])
        ->latest()
        ->paginate(12);

        return view('customer.wishlist', compact('products'));
    }
    public function storeReview(Request $request, $productId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|min:10|max:1000',
        'booking_id' => 'required|exists:bookings,id',
    ]);

    // 1. Verify the customer owns this booking, it's for this product, and it's completed
    $booking = Booking::where('id', $request->booking_id)
        ->where('customer_id', auth()->id())
        ->where('product_id', $productId)
        ->where('status', 'completed') // 👈 Crucial: Only allow reviews for completed rentals
        ->first();

    if (!$booking) {
        return back()->withErrors(['error' => 'You can only review completed bookings for this product.']);
    }

    // 2. Prevent duplicate reviews for the same booking
    $existingReview = Review::where('booking_id', $booking->id)->first();
    if ($existingReview) {
        return back()->withErrors(['error' => 'You have already reviewed this booking.']);
    }

    // 3. Create the review (pending admin approval before public display)
    Review::create([
        'product_id' => $productId,
        'customer_id' => auth()->id(),
        'booking_id' => $booking->id,
        'rating' => $request->rating,
        'comment' => $request->comment,
        'status' => 'pending',
    ]);

    return back()->with('success', 'Thank you for your review! It will be published after Admin verification.');
}
}
