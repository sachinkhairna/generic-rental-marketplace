<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\User;
use App\Models\VendorQuote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VendorQuote>
 */
class VendorQuoteFactory extends Factory
{
    protected $model = VendorQuote::class;

    public function definition(): array
    {
        return [
            'lead_id' => Lead::factory(),
            'vendor_id' => User::factory()->vendor(),
            'total_amount' => 12000.00,
            'proposal' => fake()->paragraph(),
            'includes' => 'Delivery and setup included',
            'valid_until' => now()->addDays(7)->toDateString(),
            'status' => 'pending',
            'match_score' => 80,
        ];
    }
}
