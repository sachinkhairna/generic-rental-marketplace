<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\AdvertisementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdvertisementController extends Controller
{
    protected $adService;

    public function __construct(AdvertisementService $adService)
    {
        $this->adService = $adService;
    }

    public function index()
    {
        $ads = $this->adService->getAll();
        return view('admin.advertisements.index', compact('ads'));
    }

    public function create()
    {
        $vendors = User::where('role', 'vendor')->where('status', 'active')->get();
        $categories = Category::where('is_active', true)->get();
        $products = Product::where('status', 'active')->get();
        return view('admin.advertisements.create', compact('vendors', 'categories', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'nullable|exists:users,id', // 👈 Changed to nullable
            'title' => 'required|string|max:255',
            'type' => 'required|in:Homepage Banner,Category Banner,Featured Product,Featured Vendor,Search Promotion,Campaign',
            'target_category_id' => 'nullable|exists:categories,id',
            'target_product_id' => 'nullable|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'amount' => 'nullable|numeric|min:0', // 👈 Changed to nullable
            'status' => 'required|in:draft,pending,active,expired,rejected',
            'image_url' => 'nullable|url',
        ]);

        $this->adService->create($validated);
        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement created successfully.');
    }

    public function edit($id)
    {
        $ad = $this->adService->findById($id);
        $vendors = User::where('role', 'vendor')->where('status', 'active')->get();
        $categories = Category::where('is_active', true)->get();
        $products = Product::where('status', 'active')->get();
        return view('admin.advertisements.edit', compact('ad', 'vendors', 'categories', 'products'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'vendor_id' => 'nullable|exists:users,id', // 👈 Changed to nullable
            'title' => 'required|string|max:255',
            'type' => 'required|in:Homepage Banner,Category Banner,Featured Product,Featured Vendor,Search Promotion,Campaign',
            'target_category_id' => 'nullable|exists:categories,id',
            'target_product_id' => 'nullable|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'amount' => 'nullable|numeric|min:0', // 👈 Changed to nullable
            'status' => 'required|in:draft,pending,active,expired,rejected',
            'image_url' => 'nullable|url',
        ]);

        $this->adService->update($id, $validated);
        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement updated successfully.');
    }

    public function destroy($id)
    {
        $this->adService->delete($id);
        Cache::forget('homepage_data');
        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement deleted successfully.');
    }

    public function approve($id)
    {
        $ad = Advertisement::findOrFail($id);
        $ad->update([
            'status' => 'active',
            'rejection_reason' => null,
        ]);
        Cache::forget('homepage_data');

        return back()->with('success', "Advertisement \"{$ad->title}\" approved and activated.");
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5|max:500',
        ]);

        $ad = Advertisement::findOrFail($id);
        $ad->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);
        Cache::forget('homepage_data');

        return back()->with('success', "Advertisement \"{$ad->title}\" rejected.");
    }
}