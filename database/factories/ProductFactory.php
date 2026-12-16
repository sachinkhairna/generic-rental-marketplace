<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'vendor_id' => User::factory()->vendor(),
            'category_id' => Category::factory(),
            'subcategory_id' => null,
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 99999),
            'description' => fake()->paragraph(),
            'images' => ['products/sample.jpg'],
            'video_url' => null,
            'video_type' => null,
            'rental_type' => fake()->randomElement(['hourly', 'daily', 'weekly', 'monthly', 'event_based']),
            'price_per_unit' => 500.00,
            'security_deposit' => 1000.00,
            'available_quantity' => 5,
            'is_featured' => false,
            'status' => 'active',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
