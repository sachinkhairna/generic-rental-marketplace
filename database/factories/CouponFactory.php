<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('RENT##??')),
            'name' => fake()->words(3, true),
            'type' => 'Custom',
            'discount_type' => 'percentage',
            'discount_value' => 15.00,
            'min_order_amount' => 500.00,
            'max_discount_amount' => 1000.00,
            'usage_limit' => 100,
            'usage_count' => 0,
            'start_date' => now()->toDateString(),
            'expiry_date' => now()->addDays(30)->toDateString(),
            'status' => 'active',
            'description' => fake()->sentence(),
        ];
    }
}
