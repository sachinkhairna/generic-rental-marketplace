<?php

namespace Tests\Unit\Models;

use App\Models\Booking;
use App\Models\Category;
use App\Models\City;
use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\State;
use App\Models\User;
use App\Models\VendorQuote;
use App\Models\VendorQuoteItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_relationships_and_role_helpers(): void
    {
        $state = State::factory()->create();
        $city = City::factory()->create(['state_id' => $state->id]);
        $admin = $this->createAdmin();
        $vendor = $this->createVendor([
            'state_id' => $state->id,
            'city_id' => $city->id,
            'approved_by' => $admin->id,
        ]);
        $customer = $this->createCustomer();

        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);

        $this->assertTrue($vendor->isVendor());
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($customer->isCustomer());

        $this->assertEquals($state->id, $vendor->state->id);
        $this->assertEquals($city->id, $vendor->city->id);
        $this->assertEquals($admin->id, $vendor->approvedBy->id);
        $this->assertTrue($vendor->products->contains($product));
        $this->assertTrue($vendor->bookings->contains($booking));
    }

    public function test_category_parent_children_and_products_relationships(): void
    {
        $parent = Category::factory()->create(['name' => 'Events']);
        $child = Category::factory()->create(['name' => 'Lighting', 'parent_id' => $parent->id]);
        $product = Product::factory()->create([
            'category_id' => $parent->id,
            'subcategory_id' => $child->id,
        ]);

        $this->assertEquals($parent->id, $child->parent->id);
        $this->assertTrue($parent->children->contains($child));
        $this->assertTrue($parent->products->contains($product));
        $this->assertEquals($parent->id, $product->category->id);
        $this->assertEquals($child->id, $product->subcategory->id);
    }

    public function test_product_bookings_and_liked_by_users_relationships(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);

        $product->likedByUsers()->attach($customer->id);

        $this->assertTrue($product->bookings->contains($booking));
        $this->assertTrue($product->likedByUsers->contains($customer));
        $this->assertEquals(1, $product->likes_count);
        $this->assertEquals($vendor->id, $product->vendor->id);
    }

    public function test_booking_and_review_relationships(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->completed()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);
        $review = Review::factory()->create([
            'booking_id' => $booking->id,
            'product_id' => $product->id,
            'customer_id' => $customer->id,
        ]);

        $this->assertEquals($customer->id, $booking->customer->id);
        $this->assertEquals($vendor->id, $booking->vendor->id);
        $this->assertEquals($product->id, $booking->product->id);

        $this->assertEquals($booking->id, $review->booking->id);
        $this->assertEquals($product->id, $review->product->id);
        $this->assertEquals($customer->id, $review->customer->id);
    }

    public function test_lead_items_and_vendor_quotes_relationships(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $category = Category::factory()->create();
        $lead = Lead::factory()->create(['customer_id' => $customer->id]);
        $leadItem = LeadItem::factory()->create([
            'lead_id' => $lead->id,
            'category_id' => $category->id,
        ]);
        $quote = VendorQuote::factory()->create([
            'lead_id' => $lead->id,
            'vendor_id' => $vendor->id,
            'status' => 'accepted',
        ]);
        $quoteItem = VendorQuoteItem::factory()->create([
            'quote_id' => $quote->id,
            'lead_item_id' => $leadItem->id,
        ]);

        $this->assertEquals($customer->id, $lead->customer->id);
        $this->assertTrue($lead->items->contains($leadItem));
        $this->assertTrue($lead->quotes->contains($quote));
        $this->assertTrue($lead->approvedQuotes()->get()->contains($quote));

        $this->assertEquals($lead->id, $leadItem->lead->id);
        $this->assertEquals($category->id, $leadItem->category->id);
        $this->assertTrue($leadItem->quoteItems->contains($quoteItem));

        $this->assertEquals($lead->id, $quote->lead->id);
        $this->assertEquals($vendor->id, $quote->vendor->id);
        $this->assertTrue($quote->items->contains($quoteItem));
        $this->assertEquals($quote->id, $quoteItem->quote->id);
        $this->assertEquals($leadItem->id, $quoteItem->leadItem->id);
    }
}
