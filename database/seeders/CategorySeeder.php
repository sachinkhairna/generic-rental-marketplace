<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Furniture & Decor', 'slug' => 'furniture-decor'],
            ['name' => 'Electronics & Cameras', 'slug' => 'electronics-cameras'],
            ['name' => 'Event Services', 'slug' => 'event-services'],
            ['name' => 'Fashion & Attire', 'slug' => 'fashion-attire'],
            ['name' => 'Vehicles & Transport', 'slug' => 'vehicles-transport'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ Categories seeded!');
    }
}
