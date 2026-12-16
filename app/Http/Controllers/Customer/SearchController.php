<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $location = $request->get('location', '');
        $categorySlug = $request->get('category', '');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $rentalType = $request->get('rental_type');
        $sortBy = $request->get('sort_by', 'relevance');

        // Base query for products
        $productsQuery = Product::where('status', 'active')
            ->with(['vendor:id,name,city_id', 'category:id,name,slug', 'vendor.city:id,name']);

        // Search by keyword
        if ($query) {
            $productsQuery->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhereHas('category', function($catQ) use ($query) {
                      $catQ->where('name', 'LIKE', "%{$query}%");
                  });
            });
        }

        // Filter by category
        if ($categorySlug) {
            $productsQuery->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Filter by location (vendor city) - UPDATED TO USE RELATIONSHIP
        if ($location) {
            $productsQuery->whereHas('vendor.city', function($q) use ($location) {
                $q->where('name', 'LIKE', "%{$location}%");
            });
        }

        // Price filter
        if ($minPrice) {
            $productsQuery->where('price_per_unit', '>=', $minPrice);
        }
        if ($maxPrice) {
            $productsQuery->where('price_per_unit', '<=', $maxPrice);
        }

        // Rental type filter
        if ($rentalType) {
            $productsQuery->where('rental_type', $rentalType);
        }

        // Sorting
        switch ($sortBy) {
            case 'price_low':
                $productsQuery->orderBy('price_per_unit', 'asc');
                break;
            case 'price_high':
                $productsQuery->orderBy('price_per_unit', 'desc');
                break;
            case 'newest':
                $productsQuery->latest();
                break;
            case 'rating':
                $productsQuery->latest();
                break;
            default:
                $productsQuery->latest();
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
            'minPrice',
            'maxPrice',
            'rentalType',
            'sortBy'
        ));
    }

    // For autocomplete suggestions
    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::where('status', 'active')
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