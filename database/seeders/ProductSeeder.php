<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = User::where('role', 'vendor')->first();
        $categories = Category::all();

        if (!$vendor || $categories->isEmpty()) {
            $this->command->error('Vendor or Categories not found. Run RoleAndPermissionSeeder and CategorySeeder first.');
            return;
        }

        $products = [
            [
                'vendor_id' => $vendor->id,
                'category_id' => $categories->first()->id,
                'name' => 'Premium Wedding Chairs (500 pcs)',
                'slug' => 'premium-wedding-chairs-500-pcs',
                'description' => 'High-quality plastic chairs with cushion, perfect for weddings and events.',
                'rental_type' => 'event_based',
                'price_per_unit' => 15.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 500,
                'is_featured' => true,
                'status' => 'active',
            ],
            [
                'vendor_id' => $vendor->id,
                'category_id' => $categories->skip(1)->first()->id,
                'name' => 'DSLR Camera with Lens Kit',
                'slug' => 'dslr-camera-with-lens-kit',
                'description' => 'Professional DSLR camera with multiple lenses for photography and videography.',
                'rental_type' => 'daily',
                'price_per_unit' => 1500.00,
                'security_deposit' => 5000.00,
                'available_quantity' => 5,
                'is_featured' => false,
                'status' => 'active',
            ],
            [
                'vendor_id' => $vendor->id,
                'category_id' => $categories->skip(2)->first()->id,
                'name' => 'LED Wall 10x8 ft',
                'slug' => 'led-wall-10x8-ft',
                'description' => 'Large LED display wall for events, concerts, and presentations.',
                'rental_type' => 'event_based',
                'price_per_unit' => 12000.00,
                'security_deposit' => 10000.00,
                'available_quantity' => 2,
                'is_featured' => false,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ Products seeded!');
    }
}
