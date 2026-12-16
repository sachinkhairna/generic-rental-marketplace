<?php

namespace Tests\Unit\Models;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Review;
use App\Models\VendorQuote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelScopesAndAccessorsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_scopes_and_media_accessors(): void
    {
        $vendor = $this->createVendor();
        $activeFeatured = Product::factory()->featured()->create([
            'vendor_id' => $vendor->id,
            'status' => 'active',
            'images' => ['products/a.jpg', 'products/b.jpg'],
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'video_type' => 'youtube',
        ]);
        $pending = Product::factory()->pending()->create([
            'vendor_id' => $vendor->id,
            'images' => null,
            'video_url' => null,
        ]);

        $this->assertCount(1, Product::active()->get());
        $this->assertCount(1, Product::featured()->get());

        $this->assertStringContainsString('storage/products/a.jpg', $activeFeatured->first_image_url);
        $this->assertCount(2, $activeFeatured->all_images);
        $this->assertTrue($activeFeatured->has_video);
        $this->assertEquals('https://www.youtube.com/embed/dQw4w9WgXcQ', $activeFeatured->video_embed_url);

        // Negative / fallback assertions for null images & video
        $this->assertStringContainsString('images/placeholder.jpg', $pending->first_image_url);
        $this->assertEmpty($pending->all_images);
        $this->assertFalse($pending->has_video);
        $this->assertNull($pending->video_embed_url);
    }

    public function test_vendor_quote_is_valid_accessor(): void
    {
        $validQuote = VendorQuote::factory()->make([
            'status' => 'pending',
            'valid_until' => now()->addDays(5),
        ]);
        $expiredQuote = VendorQuote::factory()->make([
            'status' => 'pending',
            'valid_until' => now()->subDays(1),
        ]);
        $acceptedQuote = VendorQuote::factory()->make([
            'status' => 'accepted',
            'valid_until' => now()->addDays(5),
        ]);

        $this->assertTrue($validQuote->is_valid);
        $this->assertFalse($expiredQuote->is_valid);
        $this->assertFalse($acceptedQuote->is_valid);
    }

    public function test_coupon_formatted_discount_accessor(): void
    {
        $percent = Coupon::factory()->make(['discount_type' => 'percentage', 'discount_value' => 15]);
        $fixed = Coupon::factory()->make(['discount_type' => 'fixed_amount', 'discount_value' => 250]);
        $delivery = Coupon::factory()->make(['discount_type' => 'free_delivery', 'discount_value' => 0]);

        $this->assertEquals('15.00% off', $percent->formatted_discount);
        $this->assertEquals('₹250 off', $fixed->formatted_discount);
        $this->assertEquals('Free Delivery', $delivery->formatted_discount);
    }

    public function test_booking_lead_and_review_scopes(): void
    {
        $vendor1 = $this->createVendor();
        $vendor2 = $this->createVendor();
        $product1 = Product::factory()->create(['vendor_id' => $vendor1->id]);
        $product2 = Product::factory()->create(['vendor_id' => $vendor2->id]);

        $b1 = Booking::factory()->completed()->create(['vendor_id' => $vendor1->id, 'product_id' => $product1->id]);
        $b2 = Booking::factory()->completed()->create(['vendor_id' => $vendor2->id, 'product_id' => $product2->id]);

        Review::factory()->create(['booking_id' => $b1->id, 'product_id' => $product1->id]);
        Review::factory()->create(['booking_id' => $b2->id, 'product_id' => $product2->id]);

        $this->assertCount(1, Booking::forVendor($vendor1->id)->get());
        $this->assertCount(1, Review::forProduct($product1->id)->get());
        $this->assertCount(1, Review::forVendor($vendor1->id)->get());

        Lead::factory()->create(['status' => 'active', 'moderation_status' => 'approved', 'event_date' => now()->addDays(5)]);
        Lead::factory()->create(['status' => 'closed', 'moderation_status' => 'approved', 'event_date' => now()->addDays(5)]);

        $this->assertCount(1, Lead::active()->get());
        $this->assertCount(1, Lead::open()->get());
    }
}
