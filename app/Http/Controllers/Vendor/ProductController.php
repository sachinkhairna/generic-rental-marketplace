<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\PlanQuotaService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    protected $productService;
    protected $quotaService;

    public function __construct(ProductService $productService, PlanQuotaService $quotaService)
    {
        $this->productService = $productService;
        $this->quotaService = $quotaService;
    }

    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $planState = $this->quotaService->getVendorPlanState(auth()->user());
        return view('vendor.products.index', compact('categories', 'planState'));
    }

    public function getData(Request $request)
    {
        try {
            $query = $this->productService->getQueryForVendor(auth()->id());

            // Custom search
            if ($request->filled('product_search')) {
                $query->where('name', 'like', '%' . $request->product_search . '%');
            }

            // Category filter
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // Status filter
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addColumn('product', function ($product) {
                    $imgUrl = $product->first_image_url;

                    $imageHtml = '<img src="' . e($imgUrl) . '" class="h-12 w-12 object-cover rounded-lg border border-gray-200 bg-gray-100" alt="' . e($product->name) . '">';

                    $featured = $product->is_featured
                        ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800 mt-1">Featured</span>'
                        : '';

                    $videoIcon = $product->has_video
                        ? '<span class="ml-2 text-red-500"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></span>'
                        : '';

                    return '
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 relative">
                                ' . $imageHtml . '
                                ' . $videoIcon . '
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">' . e($product->name) . '</div>
                                ' . $featured . '
                            </div>
                        </div>
                    ';
                })
                ->addColumn('category_type', function ($product) {
                    $catName = $product->category ? $product->category->name : 'N/A';
                    $type = ucfirst(str_replace('_', ' ', $product->rental_type));

                    return '
                        <div class="text-sm text-gray-900">' . e($catName) . '</div>
                        <div class="text-xs text-gray-500">' . e($type) . '</div>
                    ';
                })
                ->addColumn('pricing', function ($product) {
                    $depositHtml = $product->security_deposit > 0
                        ? '<div class="text-xs text-gray-500">+ ₹' . number_format($product->security_deposit) . ' deposit</div>'
                        : '';

                    return '
                        <div class="text-sm font-bold text-gray-900">
                            ₹' . number_format($product->price_per_unit) . '
                            <span class="text-xs font-normal text-gray-500">/' . e($product->rental_type) . '</span>
                        </div>
                        ' . $depositHtml . '
                    ';
                })
                ->addColumn('stock', function ($product) {
                    $stockClass = $product->available_quantity > 0 ? 'text-green-600' : 'text-red-600';
                    $stockText = $product->available_quantity > 0 ? 'In Stock' : 'Out of Stock';

                    return '
                        <div class="text-sm ' . $stockClass . ' font-semibold">
                            ' . e($product->available_quantity) . ' units
                        </div>
                        <div class="text-xs text-gray-500">' . $stockText . '</div>
                    ';
                })
                ->addColumn('status', function ($product) {
                    $colors = [
                        'active' => 'bg-green-100 text-green-800',
                        'pending' => 'bg-amber-100 text-amber-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'inactive' => 'bg-gray-100 text-gray-800',
                        'out_of_stock' => 'bg-red-100 text-red-800',
                    ];

                    $class = $colors[$product->status] ?? 'bg-gray-100 text-gray-800';

                    return '
                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $class . '">
                            ' . ucfirst(str_replace('_', ' ', $product->status)) . '
                        </span>
                    ';
                })
                ->addColumn('actions', function ($product) {
                    $editUrl = route('vendor.products.edit', $product->id);
                    $deleteUrl = route('vendor.products.destroy', $product->id);

                    return '
                        <div class="flex items-center justify-end space-x-2">
                            <a href="' . $editUrl . '"
                               class="text-blue-600 hover:text-blue-900 p-1 hover:bg-blue-50 rounded"
                               title="Edit">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>

                            <button type="button"
                                    onclick="confirmDelete(' . $product->id . ', \'' . e($product->name) . '\')"
                                    class="text-red-600 hover:text-red-900 p-1 hover:bg-red-50 rounded"
                                    title="Delete">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>

                            <form id="delete-form-' . $product->id . '"
                                  action="' . $deleteUrl . '"
                                  method="POST"
                                  style="display: none;">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['product', 'category_type', 'pricing', 'stock', 'status', 'actions'])
                ->make(true);

        } catch (\Throwable $e) {
            Log::error('Vendor Product DataTable Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'error' => true,
                'message' => 'An error occurred while loading products.',
            ], 500);
        }
    }

    public function create()
    {
        $planState = $this->quotaService->getVendorPlanState(auth()->user());

        if (!$planState['can_create_product']) {
            $reason = $planState['is_suspended']
                ? 'Your subscription is currently suspended. You cannot add new products.'
                : "You have reached your {$planState['plan_name']} plan limit of {$planState['max_products']} products. Upgrade your plan to add more.";

            return redirect()->route('vendor.products.index')->with('error', $reason);
        }

        $categories = Category::where('is_active', true)->get();
        return view('vendor.products.create', compact('categories', 'planState'));
    }

    public function store(VendorProductRequest $request)
    {
        $planState = $this->quotaService->getVendorPlanState(auth()->user());

        if (!$planState['can_create_product']) {
            $reason = $planState['is_suspended']
                ? 'Your subscription is suspended. Adding products is disabled.'
                : "Product limit ({$planState['max_products']}) reached for your {$planState['plan_name']} plan. Please upgrade.";

            return redirect()->route('vendor.products.index')->with('error', $reason);
        }

        $validated = $request->validated();
        if (!empty($validated['is_featured']) && $planState['featured_count'] >= $planState['max_featured_products']) {
            $validated['is_featured'] = false;
        }
        $validated['listing_type'] = $validated['listing_type'] ?? 'rent';
        $validated['is_property'] = $request->boolean('is_property')
            || Category::where('id', $validated['category_id'])->where('slug', 'property-rent')->exists();
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();

        $this->productService->create($validated, auth()->id());

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product created successfully and sent for admin approval.');
    }

    public function show($id)
    {
        $product = $this->productService->findById($id, auth()->id());
        return view('vendor.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = $this->productService->findById($id, auth()->id());
        $categories = Category::where('is_active', true)->get();
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(VendorProductRequest $request, $id)
    {
        try {
            $validated = $request->validated();
            $validated['is_property'] = $request->boolean('is_property')
                || Category::where('id', $validated['category_id'])->where('slug', 'property-rent')->exists();
            $deleteImages = $request->input('delete_images', []);

            $this->productService->update($id, auth()->id(), $validated, $deleteImages);

            return redirect()->route('vendor.products.index')
                ->with('success', 'Product updated successfully.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['images' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $this->productService->delete($id, auth()->id());
        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted successfully.');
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
}
