<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Services\GeolocationService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(protected GeolocationService $geolocation)
    {
    }

    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $location = $request->get('location', '');
        $categorySlug = $request->get('category', '');
        $mode = in_array($request->get('mode'), ['rent', 'buy'], true) ? $request->get('mode') : '';
        $combo = $request->get('combo', '');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $rentalType = $request->get('rental_type');

        $geo = $this->geolocation->resolve($request);
        $hasGeo = $geo['active'] && $geo['lat'] !== null && $geo['lng'] !== null;
        $radius = $geo['radius'];
        $defaultSort = $hasGeo ? 'nearby' : 'relevance';
        $sortBy = $request->get('sort_by', $defaultSort);

        // Base query for Admin-approved products from active non-suspended sellers
        $productsQuery = Product::visibleOnWeb()
            ->forListingMode($mode ?: null)
            ->with(['vendor:id,name,city_id,latitude,longitude', 'category:id,name,slug', 'subcategory:id,name,slug', 'vendor.city:id,name']);

        // Search by keyword
        if ($query) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('products.name', 'LIKE', "%{$query}%")
                  ->orWhere('products.description', 'LIKE', "%{$query}%")
                  ->orWhere('products.combo_tag', 'LIKE', "%{$query}%")
                  ->orWhereHas('category', function ($catQ) use ($query) {
                      $catQ->where('name', 'LIKE', "%{$query}%");
                  })
                  ->orWhereHas('subcategory', function ($subQ) use ($query) {
                      $subQ->where('name', 'LIKE', "%{$query}%");
                  });
            });
        }

        // Filter by category or subcategory slug
        if ($categorySlug) {
            $productsQuery->where(function ($outer) use ($categorySlug) {
                $outer->whereHas('category', fn ($q) => $q->where('slug', $categorySlug))
                      ->orWhereHas('subcategory', fn ($q) => $q->where('slug', $categorySlug));
            });
        }

        // Filter by combo program tag (College Program, Baby Shower, etc.)
        if ($combo) {
            $productsQuery->where('products.combo_tag', 'LIKE', "%{$combo}%");
        }

        // Filter by city name if text location supplied
        if ($location) {
            $productsQuery->whereHas('vendor.city', function ($q) use ($location) {
                $q->where('name', 'LIKE', "%{$location}%");
            });
        }

        // Price filter
        if ($minPrice) {
            $productsQuery->where('products.price_per_unit', '>=', $minPrice);
        }
        if ($maxPrice) {
            $productsQuery->where('products.price_per_unit', '<=', $maxPrice);
        }

        // Rental type filter
        if ($rentalType) {
            $productsQuery->where('products.rental_type', $rentalType);
        }

        // Free MySQL Haversine distance calculation + optional radius filter + nearby-on-top sort
        if ($hasGeo) {
            $sortNearestFirst = in_array($sortBy, ['nearby', 'relevance'], true);
            $productsQuery->withHaversineDistance(
                $geo['lat'],
                $geo['lng'],
                $radius,
                $sortNearestFirst
            );
        }

        // Sorting
        switch ($sortBy) {
            case 'price_low':
                $productsQuery->orderBy('products.price_per_unit', 'asc');
                break;
            case 'price_high':
                $productsQuery->orderBy('products.price_per_unit', 'desc');
                break;
            case 'newest':
                $productsQuery->orderBy('products.created_at', 'desc');
                break;
            case 'nearby':
                if (!$hasGeo) {
                    $productsQuery->orderBy('products.created_at', 'desc');
                } else {
                    $productsQuery->orderByDesc('products.is_featured')->orderBy('products.created_at', 'desc');
                }
                break;
            default:
                $productsQuery->orderByDesc('products.is_featured')->orderBy('products.created_at', 'desc');
        }

        $products = $productsQuery->paginate(12)->withQueryString();

        // Get categories for filter
        $categories = Category::where('is_active', true)->get();

        return view('customer.search.index', compact(
            'products',
            'query',
            'location',
            'categories',
            'categorySlug',
            'mode',
            'combo',
            'minPrice',
            'maxPrice',
            'rentalType',
            'sortBy',
            'geo',
            'radius'
        ));
    }

    // For autocomplete suggestions
    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::visibleOnWeb()
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get(['id', 'name', 'slug']);

        $categories = Category::where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(3)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'products' => $products,
            'categories' => $categories
        ]);
    }
}