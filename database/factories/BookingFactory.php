<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $pricePerUnit = 500.00;
        $quantity = 1;
        $subtotal = 500.00;
        $securityDeposit = 1000.00;
        $platformFee = 25.00;
        $taxAmount = 90.00;
        $totalAmount = $subtotal + $securityDeposit + $platformFee + $taxAmount;
        $vendorPayout = $subtotal - $platformFee;

        return [
            'booking_number' => 'BK-' . strtoupper(fake()->unique()->bothify('########')),
            'customer_id' => User::factory()->customer(),
            'vendor_id' => User::factory()->vendor(),
            'product_id' => Product::factory(),
            'rental_type' => 'daily',
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'quantity' => $quantity,
            'price_per_unit' => $pricePerUnit,
            'subtotal' => $subtotal,
            'security_deposit' => $securityDeposit,
            'delivery_charge' => 0.00,
            'platform_fee' => $platformFee,
            'tax_amount' => $taxAmount,
            'discount_amount' => 0.00,
            'total_amount' => $totalAmount,
            'vendor_payout' => $vendorPayout,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'delivery_address' => fake()->address(),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);
    }
}
