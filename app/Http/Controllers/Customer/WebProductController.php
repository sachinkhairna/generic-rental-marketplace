<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class WebProductController extends Controller
{
     public function category($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $query = Product::where('category_id', $category->id)
            ->where('status', 'active')
            ->with(['vendor:id,name']);

        // 1. Price Range Filter
        if ($request->filled('min_price')) {
            $query->where('price_per_unit', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_unit', '<=', $request->max_price);
        }

        // 2. Rental Type Filter
        if ($request->has('rental_type') && is_array($request->rental_type)) {
            $mappedTypes = [];
            foreach ($request->rental_type as $type) {
                $lower = strtolower($type);
                if ($lower === 'event based') $lower = 'event_based';
                $mappedTypes[] = $lower;
            }
            $query->whereIn('rental_type', $mappedTypes);
        }

        // 3. Sorting
        $sortBy = $request->get('sort_by', 'recommended');
        if ($sortBy === 'price_low') {
            $query->orderBy('price_per_unit', 'asc');
        } elseif ($sortBy === 'price_high') {
            $query->orderBy('price_per_unit', 'desc');
        } elseif ($sortBy === 'newest') {
            $query->latest();
        } else {
            $query->latest(); // Default 'recommended'
        }

        // Note: Rating filter is kept in UI for future use.
        // To implement it, add a `rating` column to products table and use:
        // if ($request->filled('min_rating')) { $query->where('rating', '>=', $request->min_rating); }

        $products = $query->paginate(12)->withQueryString(); // withQueryString keeps filters on page 2, 3, etc.

        return view('customer.products.index', compact('category', 'products'));
    }


    // 👇 UPDATED: Accepts $identifier and searches by slug OR id
    public function show($identifier)
    {
        // Search by slug first, fallback to ID if slug is numeric
        $product = Product::where('slug', $identifier)
            ->orWhere('id', $identifier)
            ->where('status', 'active')
            ->with(['category:id,name,slug', 'vendor:id,name,phone'])
            ->firstOrFail(); // This will throw 404 if truly not found

        // Fetch related products from the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with(['vendor:id,name'])
            ->inRandomOrder()
            ->take(4)
            ->get();

     $reviews = Review::where('product_id', $product->id)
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

    // 3. Create the review
    Review::create([
        'product_id' => $productId,
        'customer_id' => auth()->id(),
        'booking_id' => $booking->id,
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return back()->with('success', 'Thank you for your review! Your feedback helps our community.');
}
}
