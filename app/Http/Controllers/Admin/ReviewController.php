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
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })->orWhereHas('customer', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        // 2. Filter by Rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Review $review)
    {
        // Optional: Add logic here to notify the customer that their review was removed
        
        $review->delete();
        
        return back()->with('success', 'Review has been permanently deleted.');
    }
}