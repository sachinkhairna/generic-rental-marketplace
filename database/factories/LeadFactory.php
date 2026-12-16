<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lead>
 */
class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'title' => fake()->sentence(4),
            'lead_type' => 'event',
            'event_type' => 'wedding',
            'event_date' => now()->addDays(14)->toDateString(),
            'guest_count' => 150,
            'location' => 'Surat',
            'pincode' => '395007',
            'budget_min' => 5000.00,
            'budget_max' => 25000.00,
            'description' => fake()->paragraph(2),
            'status' => 'active',
            'moderation_status' => 'approved',
            'contact_name' => fake()->name(),
            'contact_phone' => fake()->numerify('98########'),
            'contact_email' => fake()->safeEmail(),
        ];
    }
}
