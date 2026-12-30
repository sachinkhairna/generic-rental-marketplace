<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['customer:id,name', 'product:id,name', 'booking:id,booking_number']);

        // 1. Search by Product Name or Customer Name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($outer) use ($search) {
                $outer->whereHas('product', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', '%' . $search . '%'));
            });
        }

        // 2. Filter by Rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // 3. Filter by Moderation Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        \App\Services\StorefrontCacheService::flush();

        return back()->with('success', 'Review approved and visible on product page.');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        \App\Services\StorefrontCacheService::flush();

        return back()->with('success', 'Review rejected and hidden from public.');
    }

    public function destroy(Review $review)
    {
        // Optional: Add logic here to notify the customer that their review was removed
        
        $review->delete();
        
        return back()->with('success', 'Review has been permanently deleted.');
    }
}