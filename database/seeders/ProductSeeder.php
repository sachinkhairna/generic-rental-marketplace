<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = User::where('role', 'vendor')->first();
        $categories = Category::whereNull('parent_id')->get();

        if (!$vendor || $categories->isEmpty()) {
            $this->command->error('Vendor or Categories not found. Run RoleAndPermissionSeeder and CategorySeeder first.');
            return;
        }

        $furnitureCat = Category::where('slug', 'furniture-decor')->first() ?? $categories->first();
        $cameraCat = Category::where('slug', 'electronics-cameras')->first() ?? $categories->skip(1)->first() ?? $furnitureCat;
        $eventCat = Category::where('slug', 'event-services')->first() ?? $categories->skip(2)->first() ?? $furnitureCat;

        $products = [
            [
                'vendor_id' => $vendor->id,
                'category_id' => $furnitureCat->id,
                'name' => 'Premium Wedding Chairs (500 pcs)',
                'slug' => 'premium-wedding-chairs-500-pcs',
                'description' => 'High-quality plastic chairs with cushion, perfect for weddings and events.',
                'images' => ['https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&h=600&fit=crop'],
                'rental_type' => 'event_based',
                'price_per_unit' => 15.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 500,
                'is_featured' => true,
                'status' => 'active',
            ],
            [
                'vendor_id' => $vendor->id,
                'category_id' => $cameraCat->id,
                'name' => 'DSLR Camera with Lens Kit',
                'slug' => 'dslr-camera-with-lens-kit',
                'description' => 'Professional DSLR camera with multiple lenses for photography and videography.',
                'images' => ['https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&h=600&fit=crop'],
                'rental_type' => 'daily',
                'price_per_unit' => 1500.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 5,
                'is_featured' => false,
                'status' => 'active',
            ],
            [
                'vendor_id' => $vendor->id,
                'category_id' => $eventCat->id,
                'name' => 'LED Wall 10x8 ft',
                'slug' => 'led-wall-10x8-ft',
                'description' => 'Large LED display wall for events, concerts, and presentations.',
                'images' => ['https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=600&fit=crop'],
                'rental_type' => 'event_based',
                'price_per_unit' => 12000.00,
                'security_deposit' => 10000.00,
                'available_quantity' => 2,
                'is_featured' => false,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }

        $this->command->info('✅ Products seeded!');
    }
}
