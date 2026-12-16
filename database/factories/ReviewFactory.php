<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'customer_id' => User::factory()->customer(),
            'booking_id' => Booking::factory()->completed(),
            'rating' => 5,
            'comment' => fake()->sentence(8),
        ];
    }
}
