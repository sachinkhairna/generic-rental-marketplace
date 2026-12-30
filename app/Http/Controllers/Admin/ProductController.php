<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\StorefrontCacheService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Show all products across sellers for central Admin approval & status control
     */
    public function index(Request $request)
    {
        $query = Product::with(['vendor:id,name,status', 'category:id,name'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhereHas('vendor', fn ($vq) => $vq->where('name', 'like', "%{$s}%"));
            });
        }

        $products = $query->paginate(20)->withQueryString();
        $pendingCount = Product::where('status', 'pending')->count();

        return view('admin.products.index', compact('products', 'pendingCount'));
    }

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
        $product->update([
            'status' => 'active',
            'rejection_reason' => null,
        ]);
        StorefrontCacheService::flush();

        return back()->with('success', 'Product approved and published on web!');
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
        StorefrontCacheService::flush();

        return back()->with('success', 'Product rejected successfully.');
    }

    /**
     * Suspend / reactivate an existing product from web visibility
     */
    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        $product->update(['status' => $newStatus]);
        StorefrontCacheService::flush();

        $label = $newStatus === 'active' ? 'activated on web' : 'hidden from web';
        return back()->with('success', "Product \"{$product->name}\" has been {$label}.");
    }
}
