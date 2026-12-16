<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Lead;
use App\Models\LeadItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeadItem>
 */
class LeadItemFactory extends Factory
{
    protected $model = LeadItem::class;

    public function definition(): array
    {
        return [
            'lead_id' => Lead::factory(),
            'category_id' => Category::factory(),
            'subcategory_id' => null,
            'item_name' => fake()->words(2, true),
            'quantity' => 10,
            'unit' => 'pieces',
            'specifications' => fake()->sentence(),
            'estimated_price' => 1500.00,
        ];
    }
}
