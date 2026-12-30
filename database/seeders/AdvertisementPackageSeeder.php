<?php

namespace Database\Seeders;

use App\Models\AdvertisementPackage;
use Illuminate\Database\Seeder;

class AdvertisementPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Featured Product',
                'slug' => 'featured-product',
                'ad_type' => 'Featured Product',
                'icon' => null,
                'tagline' => 'Boost a single product to the top',
                'description' => 'Get your product highlighted in search results and category pages.',
                'price' => 499.00,
                'duration_days' => 7,
                'max_concurrent_slots' => null,
                'requires_admin_approval' => false,
                'features' => [
                    'Top position in search results',
                    'Featured badge on product',
                    'Priority in category listings',
                    'Instant activation after payment',
                ],
                'is_active' => true,
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'name' => 'Category Banner',
                'slug' => 'category-banner',
                'ad_type' => 'Category Banner',
                'icon' => null,
                'tagline' => 'Dominate a target rental category',
                'description' => 'Display your brand banner at the top of specific category pages.',
                'price' => 999.00,
                'duration_days' => 7,
                'max_concurrent_slots' => 5,
                'requires_admin_approval' => true,
                'features' => [
                    'Banner at top of category page',
                    'Clickable to your shop',
                    'Impressions & click tracking',
                    'Mobile responsive design',
                ],
                'is_active' => true,
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'name' => 'Homepage Banner',
                'slug' => 'homepage-banner',
                'ad_type' => 'Homepage Banner',
                'icon' => null,
                'tagline' => 'Maximum marketplace visibility',
                'description' => 'Prime visibility on the homepage hero banner slot for maximum reach.',
                'price' => 2499.00,
                'duration_days' => 7,
                'max_concurrent_slots' => 3,
                'requires_admin_approval' => true,
                'features' => [
                    'Prime homepage placement (max 3 slots)',
                    'High visibility traffic',
                    'Brand awareness boost',
                    'Detailed performance report',
                ],
                'is_active' => true,
                'status' => 'active',
                'sort_order' => 3,
            ],
            [
                'name' => 'Featured Vendor',
                'slug' => 'featured-vendor',
                'ad_type' => 'Featured Vendor',
                'icon' => null,
                'tagline' => 'Highlight your entire rental business',
                'description' => 'Showcase your entire vendor profile as a trusted partner.',
                'price' => 1499.00,
                'duration_days' => 14,
                'max_concurrent_slots' => 10,
                'requires_admin_approval' => false,
                'features' => [
                    'Featured badge on vendor profile',
                    'Priority in vendor search',
                    'Trust indicator for customers',
                    '14-day continuous boost',
                ],
                'is_active' => true,
                'status' => 'active',
                'sort_order' => 4,
            ],
        ];

        foreach ($packages as $package) {
            AdvertisementPackage::updateOrCreate(['slug' => $package['slug']], $package);
        }
    }
}
