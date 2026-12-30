<?php

namespace Tests\Feature\Marketplace;

use App\Models\Category;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\Product;
use App\Models\VendorQuote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadAndQuoteFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_post_requirement_and_matching_vendor_is_notified(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['is_active' => true]);

        Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Plastic Chairs',
            'status' => 'active',
        ]);

        $response = $this->actingAs($customer)
            ->withSession(['math_num1' => 4, 'math_num2' => 5])
            ->post(route('customer.leads.store'), [
                'title' => 'Wedding Chair Requirement',
                'lead_type' => 'event',
                'event_type' => 'wedding',
                'event_date' => now()->addDays(15)->toDateString(),
                'guest_count' => 200,
                'location' => 'Surat',
                'pincode' => '395007',
                'budget_min' => 5000,
                'budget_max' => 15000,
                'description' => 'Need 200 white plastic chairs for evening reception.',
                'contact_name' => 'Rahul Patel',
                'contact_phone' => '9876543210',
                'contact_email' => 'rahul@example.com',
                'math_answer' => 9,
                'items' => [
                    [
                        'category_id' => $category->id,
                        'item_name' => 'Plastic Chairs',
                        'quantity' => 200,
                        'unit' => 'pieces',
                        'estimated_price' => 10000,
                    ],
                ],
            ]);

        $response->assertRedirect(route('customer.dashboard'))
            ->assertSessionHas('success');

        $lead = Lead::where('customer_id', $customer->id)->where('title', 'Wedding Chair Requirement')->first();
        $this->assertNotNull($lead);
        $this->assertEquals('pending', $lead->moderation_status);
        $this->assertCount(1, $lead->items);

        // Seller is NOT notified until Admin approves the requirement
        $this->assertDatabaseMissing('lead_vendor_matches', [
            'lead_id' => $lead->id,
            'vendor_id' => $vendor->id,
        ]);

        // Admin approves requirement -> Seller is matched and notified
        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->post(route('admin.leads.approve', $lead->id))
            ->assertSessionHas('success');

        $this->assertEquals('approved', $lead->fresh()->moderation_status);
        $this->assertEquals('active', $lead->fresh()->status);
        $this->assertDatabaseHas('lead_vendor_matches', [
            'lead_id' => $lead->id,
            'vendor_id' => $vendor->id,
        ]);
    }

    public function test_matching_vendor_can_submit_quote_and_customer_can_accept_it(): void
    {
        $customer = $this->createCustomer();
        $vendor1 = $this->createVendor();
        $vendor2 = $this->createVendor();
        $category = Category::factory()->create();

        Product::factory()->create([
            'vendor_id' => $vendor1->id,
            'category_id' => $category->id,
            'name' => 'Stage Lighting',
            'status' => 'active',
        ]);

        $lead = Lead::factory()->create(['customer_id' => $customer->id]);
        $leadItem = LeadItem::factory()->create([
            'lead_id' => $lead->id,
            'category_id' => $category->id,
            'item_name' => 'Stage Lighting',
            'quantity' => 5,
        ]);

        // Vendor 1 submits quote
        $this->actingAs($vendor1)
            ->post(route('vendor.leads.submitQuote', $lead->id), [
                'total_amount' => 15000,
                'proposal' => 'Complete LED stage lighting setup with technician.',
                'valid_until' => now()->addDays(7)->toDateString(),
                'quote_items' => [
                    [
                        'lead_item_id' => $leadItem->id,
                        'item_description' => 'LED Par Lights Set',
                        'quantity' => 5,
                        'unit_price' => 3000,
                    ],
                ],
            ])
            ->assertRedirect(route('vendor.leads.index'))
            ->assertSessionHas('success');

        $quote1 = VendorQuote::where('lead_id', $lead->id)->where('vendor_id', $vendor1->id)->first();
        $this->assertNotNull($quote1);

        $quote2 = VendorQuote::factory()->create([
            'lead_id' => $lead->id,
            'vendor_id' => $vendor2->id,
            'status' => 'pending',
        ]);

        // Customer accepts quote1
        $this->actingAs($customer)
            ->post(route('customer.leads.acceptQuote', [$lead->id, $quote1->id]))
            ->assertSessionHas('success');

        $this->assertEquals('accepted', $quote1->fresh()->status);
        $this->assertEquals('rejected', $quote2->fresh()->status);
        $this->assertEquals('closed', $lead->fresh()->status);
    }

    public function test_unmatched_vendor_is_blocked_from_viewing_lead_quote_form(): void
    {
        $customer = $this->createCustomer();
        $unmatchedVendor = $this->createVendor();
        $category = Category::factory()->create();

        $lead = Lead::factory()->create(['customer_id' => $customer->id]);
        LeadItem::factory()->create([
            'lead_id' => $lead->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($unmatchedVendor)
            ->get(route('vendor.leads.show', $lead->id))
            ->assertRedirect(route('vendor.leads.index'))
            ->assertSessionHas('error');
    }
}
