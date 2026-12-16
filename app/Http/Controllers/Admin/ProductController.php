<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Show pending products for moderation
     */
    public function moderation()
    {
        // Fetch products with status 'pending', eager loading vendor and category relationships
        $products = Product::with(['vendor', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.products.moderation', compact('products'));
    }

    /**
     * Approve a product
     */
    public function approve($id)
    {
        $product = Product::findOrFail($id);

        // Update status to active
        $product->update(['status' => 'active']);

        return back()->with('success', 'Product approved successfully!');
    }

    /**
     * Reject a product with reason
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $product = Product::findOrFail($id);

        // Update status and save rejection reason
        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Product rejected successfully.');
    }
}
