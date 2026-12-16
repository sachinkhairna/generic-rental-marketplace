<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VendorPromotionController extends Controller
{
    public function index()
    {
        $stats = [
            'total_spent' => 4500,
            'active_ads' => 2,
            'total_impressions' => 12500,
            'total_clicks' => 340,
        ];

        $activeAds = [
            ['id' => 1, 'title' => 'Featured: Premium Wedding Chairs', 'type' => 'Featured Product', 'status' => 'active', 'ends_at' => '2026-09-01', 'impressions' => 8500, 'clicks' => 210],
            ['id' => 2, 'title' => 'Surat Wedding Category Banner', 'type' => 'Category Banner', 'status' => 'active', 'ends_at' => '2026-08-28', 'impressions' => 4000, 'clicks' => 130],
        ];

        return view('vendor.promotions.index', compact('stats', 'activeAds'));
    }

    public function ads()
{
    $packages = [
        [
            'id' => 'featured-product',  // ✅ हे add करा - हे purchase() method शी match व्हायला हवे
            'name' => 'Featured Product',
            'price' => 499,
            'duration' => '7 Days',
            'description' => 'Get your product highlighted in search results and category pages.',
            'icon' => '⭐'
        ],
        [
            'id' => 'category-banner',  // ✅ हे add करा
            'name' => 'Category Banner',
            'price' => 999,
            'duration' => '7 Days',
            'description' => 'Display your brand banner at the top of specific category pages.',
            'icon' => '🖼️'
        ],
        [
            'id' => 'homepage-banner',  // ✅ हे add करा
            'name' => 'Homepage Banner',
            'price' => 2499,
            'duration' => '7 Days',
            'description' => 'Prime visibility on the homepage for maximum reach.',
            'icon' => '🏠'
        ],
        [
            'id' => 'featured-vendor',  // ✅ हे add करा
            'name' => 'Featured Vendor',
            'price' => 1499,
            'duration' => '14 Days',
            'description' => 'Showcase your entire vendor profile as a trusted partner.',
            'icon' => '🏆'
        ],
    ];

    $myAds = [
        ['id' => 1, 'title' => 'Premium Wedding Chairs', 'type' => 'Featured Product', 'status' => 'active', 'ends_at' => '2026-09-01', 'spent' => 499],
        ['id' => 2, 'title' => 'Surat Wedding Banner', 'type' => 'Category Banner', 'status' => 'expired', 'ends_at' => '2026-08-15', 'spent' => 999],
    ];

    return view('vendor.promotions.ads', compact('packages', 'myAds'));
}

    public function campaigns()
    {
        $availableCampaigns = [
            ['id' => 1, 'name' => 'Navratri Rental Sale', 'description' => 'Boost your Garba and Navratri related rentals with a platform-wide campaign.', 'fee' => 499, 'starts' => '2026-09-20', 'ends' => '2026-10-10', 'vendors_joined' => 45],
            ['id' => 2, 'name' => 'Diwali Dhamaka', 'description' => 'Special discounts and featured placements for Diwali season.', 'fee' => 999, 'starts' => '2026-10-15', 'ends' => '2026-11-05', 'vendors_joined' => 120],
            ['id' => 3, 'name' => 'Winter Wedding Expo', 'description' => 'Target customers planning winter weddings. Premium visibility.', 'fee' => 2999, 'starts' => '2026-11-01', 'ends' => '2026-12-31', 'vendors_joined' => 30],
        ];

        $myCampaigns = [
            ['id' => 1, 'name' => 'Summer Event Festival', 'status' => 'completed', 'spent' => 999, 'leads_generated' => 15],
        ];

        return view('vendor.promotions.campaigns', compact('availableCampaigns', 'myCampaigns'));
    }
    public function purchase($package)
    {
        $packages = [
            'featured-product' => [
                'id' => 'featured-product',
                'name' => 'Featured Product',
                'price' => 499,
                'duration' => 7,
                'duration_unit' => 'Days',
                'description' => 'Get your product highlighted in search results and category pages.',
                'features' => [
                    'Top position in search results',
                    'Featured badge on product',
                    'Priority in category listings',
                    'Up to 3x more views',
                    'Analytics dashboard access',
                ],
                'icon' => '⭐',
            ],
            'category-banner' => [
                'id' => 'category-banner',
                'name' => 'Category Banner',
                'price' => 999,
                'duration' => 7,
                'duration_unit' => 'Days',
                'description' => 'Display your brand banner at the top of specific category pages.',
                'features' => [
                    'Banner at top of category page',
                    'Clickable to your shop',
                    'Impressions tracking',
                    'Click-through analytics',
                    'Mobile responsive design',
                ],
                'icon' => '🖼️',
            ],
            'homepage-banner' => [
                'id' => 'homepage-banner',
                'name' => 'Homepage Banner',
                'price' => 2499,
                'duration' => 7,
                'duration_unit' => 'Days',
                'description' => 'Prime visibility on the homepage for maximum reach.',
                'features' => [
                    'Prime homepage placement',
                    'Rotating banner slot',
                    'High visibility traffic',
                    'Brand awareness boost',
                    'Detailed performance report',
                ],
                'icon' => '🏠',
            ],
            'featured-vendor' => [
                'id' => 'featured-vendor',
                'name' => 'Featured Vendor',
                'price' => 1499,
                'duration' => 14,
                'duration_unit' => 'Days',
                'description' => 'Showcase your entire vendor profile as a trusted partner.',
                'features' => [
                    'Featured badge on profile',
                    'Priority in vendor search',
                    'Trust indicator for customers',
                    'Enhanced profile visibility',
                    'Premium support access',
                ],
                'icon' => '🏆',
            ],
        ];

        if (!isset($packages[$package])) {
            return redirect()->route('vendor.promotions.ads')
                ->with('error', 'Invalid package selected.');
        }

        $selectedPackage = $packages[$package];

        // Get vendor's products for selection (if applicable)
        $vendorProducts = []; // Dummy data - replace with actual query
        if ($package === 'featured-product') {
            $vendorProducts = [
                ['id' => 1, 'name' => 'Premium Wedding Chairs'],
                ['id' => 2, 'name' => 'DSLR Camera Kit'],
                ['id' => 3, 'name' => 'LED Wall 10x8 ft'],
            ];
        }

        return view('vendor.promotions.purchase', compact('selectedPackage', 'vendorProducts'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'package_id' => 'required|in:featured-product,category-banner,homepage-banner,featured-vendor',
            'product_id' => 'required_if:package_id,featured-product|exists:products,id',
            'category_id' => 'required_if:package_id,category-banner|exists:categories,id',
            'payment_method' => 'required|in:wallet,upi,card,netbanking',
        ]);

        // Get package details
        $packages = [
            'featured-product' => ['name' => 'Featured Product', 'price' => 499, 'duration' => 7],
            'category-banner' => ['name' => 'Category Banner', 'price' => 999, 'duration' => 7],
            'homepage-banner' => ['name' => 'Homepage Banner', 'price' => 2499, 'duration' => 7],
            'featured-vendor' => ['name' => 'Featured Vendor', 'price' => 1499, 'duration' => 14],
        ];

        $package = $packages[$request->package_id];

        // In real implementation:
        // 1. Create ad record in database
        // 2. Process payment
        // 3. Activate ad
        // 4. Send confirmation email

        // For now, redirect to success
        return redirect()->route('vendor.promotions.success', [
            'package' => $request->package_id,
            'amount' => $package['price'],
        ]);
    }

    public function success(Request $request)
    {
        $package = $request->get('package', 'featured-product');
        $amount = $request->get('amount', 499);

        $packageNames = [
            'featured-product' => 'Featured Product',
            'category-banner' => 'Category Banner',
            'homepage-banner' => 'Homepage Banner',
            'featured-vendor' => 'Featured Vendor',
        ];

        return view('vendor.promotions.success', [
            'packageName' => $packageNames[$package] ?? 'Ad Package',
            'amount' => $amount,
            'transactionId' => 'TXN' . strtoupper(uniqid()),
        ]);
    }
}
