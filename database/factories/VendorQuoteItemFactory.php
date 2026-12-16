<?php

namespace Database\Factories;

use App\Models\LeadItem;
use App\Models\VendorQuote;
use App\Models\VendorQuoteItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VendorQuoteItem>
 */
class VendorQuoteItemFactory extends Factory
{
    protected $model = VendorQuoteItem::class;

    public function definition(): array
    {
        return [
            'quote_id' => VendorQuote::factory(),
            'lead_item_id' => LeadItem::factory(),
            'item_description' => fake()->sentence(3),
            'quantity' => 10,
            'unit_price' => 100.00,
            'total_price' => 1000.00,
            'notes' => null,
        ];
    }
}
