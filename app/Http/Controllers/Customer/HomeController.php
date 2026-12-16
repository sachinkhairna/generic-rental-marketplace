<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Campaign;
use App\Models\Advertisement;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Cache homepage data for 1 hour to ensure blazing fast load times
        $data = Cache::remember('homepage_data', 3600, function () {
            return [
                'banners' => Advertisement::where('type', 'hero_banner')
                    //->where('is_active', true)
                    //->orderBy('sort_order')
                    ->take(3)
                    ->get(['id', 'title', 'image_url']),

                'categories' => Category::where('is_active', true)
                    ->withCount('products')
                    //->orderBy('sort_order')
                    ->take(8)
                    ->get(['id', 'name', 'icon', 'slug']),

                'featuredProducts' => Product::where('is_featured', true)
                   // ->where('status', 'active')
                    ->with(['category:id,name'])
                    ->orderBy('created_at', 'desc')
                    ->take(6)
                    ->get(['id', 'name', 'price_per_unit', 'rental_type', 'images', 'category_id']),

                'activeCampaign' => Campaign::
                //where('is_active', true)
                    where('end_date', '>=', now())
                    ->first(['id', 'name', 'description', 'banner_image', 'discount_value']),
            ];
        });

        return view('customer.home', $data);
    }
}
