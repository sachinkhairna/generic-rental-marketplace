<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EndToEndAdminApprovalAndPortalFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_home_nav_shows_rent_buy_post_modal_and_become_a_seller(): void
    {
        Category::factory()->create(['name' => 'Fashion & Attire', 'slug' => 'fashion-attire', 'is_active' => true]);

        $this->get(route('customer.home'))
            ->assertStatus(200)
            ->assertSee('RENT')
            ->assertSee('BUY')
            ->assertSee('Become a Seller')
            ->assertSee('Post Your Rent, Buy or Combo Requirement')
            ->assertSee('Sarees, Kurtis, Jewellery')
            ->assertSee('College Fest, Annual Day')
            ->assertSee('Baby Shower (Godh Bharai)');
    }

    public function test_admin_approval_controls_seller_product_and_review_visibility_on_web(): void
    {
        $admin = $this->createAdmin();
        $pendingSeller = $this->createVendor(['status' => 'pending']);
        $category = Category::factory()->create(['slug' => 'designer-sarees', 'is_active' => true]);

        // 1. Product under pending seller is hidden even if marked active
        $saree = Product::factory()->create([
            'vendor_id' => $pendingSeller->id,
            'category_id' => $category->id,
            'name' => 'Banarasi Bridal Silk Saree',
            'listing_type' => 'both',
            'price_per_unit' => 2400,
            'original_price' => 3200,
            'sale_price' => 11900,
            'combo_tag' => 'Baby Shower',
            'status' => 'pending',
        ]);

        $this->get(route('customer.products.show', $saree->slug))->assertStatus(404);
        $this->get(route('customer.search', ['mode' => 'buy']))->assertDontSee('Banarasi Bridal Silk Saree');

        // 2. Admin Seller Approval route works (not shadowed by resource {vendor})
        $this->actingAs($admin)->get(route('admin.vendors.approval'))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.vendors.approve', $pendingSeller->id))->assertSessionHas('success');
        $this->assertEquals('active', $pendingSeller->fresh()->status);

        // Still hidden while product is pending
        $this->get(route('customer.products.show', $saree->slug))->assertStatus(404);

        // 3. Admin approves product -> now visible on Web in both RENT and BUY modes & Combo search
        $this->actingAs($admin)->post(route('admin.products.approve', $saree->id))->assertSessionHas('success');
        $this->get(route('customer.products.show', $saree->slug))
            ->assertStatus(200)
            ->assertSee('Banarasi Bridal Silk Saree')
            ->assertSee('25% OFF')
            ->assertSee('Buy Direct');
        $this->get(route('customer.search', ['mode' => 'buy']))
            ->assertSee('Banarasi Bridal Silk Saree')
            ->assertSee('25% OFF');
        $this->get(route('customer.search', ['combo' => 'Baby Shower']))->assertSee('Banarasi Bridal Silk Saree');

        // 4. Admin suspends seller -> product immediately hidden from web!
        $this->actingAs($admin)->post(route('admin.vendors.toggle-status', $pendingSeller->id))->assertSessionHas('success');
        $this->get(route('customer.products.show', $saree->slug))->assertStatus(404);
        $this->get(route('customer.search', ['mode' => 'rent']))->assertDontSee('Banarasi Bridal Silk Saree');

        // Reactivate seller & verify review moderation
        $this->actingAs($admin)->post(route('admin.vendors.toggle-status', $pendingSeller->id));

        $customer = $this->createCustomer();
        $completedBooking = Booking::factory()->completed()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $pendingSeller->id,
            'product_id' => $saree->id,
        ]);

        $this->actingAs($customer)->post(route('customer.products.review', $saree->id), [
            'booking_id' => $completedBooking->id,
            'rating' => 5,
            'comment' => 'Gorgeous Banarasi saree delivered on time!',
        ])->assertSessionHas('success');

        $review = Review::where('booking_id', $completedBooking->id)->firstOrFail();
        $this->assertEquals('pending', $review->status);
        $this->get(route('customer.products.show', $saree->slug))
            ->assertDontSee('Gorgeous Banarasi saree delivered on time!');

        // Admin approves review -> appears publicly
        $this->actingAs($admin)->post(route('admin.reviews.approve', $review->id))->assertSessionHas('success');
        $this->get(route('customer.products.show', $saree->slug))
            ->assertSee('Gorgeous Banarasi saree delivered on time!');
    }

    public function test_buy_checkout_booking_cancel_and_admin_booking_status_flow(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor();
        $customer = $this->createCustomer();
        $category = Category::factory()->create(['slug' => 'kurtis-anarkali-sets', 'is_active' => true]);

        $kurti = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Chikankari Festive Kurti',
            'listing_type' => 'buy',
            'price_per_unit' => 2500,
            'sale_price' => 2200,
            'security_deposit' => 500,
            'available_quantity' => 5,
            'status' => 'active',
        ]);

        // Customer buys direct (no security deposit, uses sale_price)
        $this->actingAs($customer)->post(route('customer.checkout.process'), [
            'product_id' => $kurti->id,
            'order_type' => 'buy',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'quantity' => 2,
            'payment' => 'razorpay',
        ])->assertRedirect(route('customer.bookings'));

        $booking = Booking::where('customer_id', $customer->id)->where('product_id', $kurti->id)->firstOrFail();
        $this->assertEquals('buy', $booking->order_type);
        $this->assertEquals(0.0, (float) $booking->security_deposit);
        $this->assertEquals(4400.0, (float) $booking->subtotal);

        // Admin status update works without BookingService signature mismatch
        $this->actingAs($admin)->post(route('admin.bookings.update-status', $booking->id), [
            'status' => 'confirmed',
        ])->assertRedirect(route('admin.bookings.show', $booking->id));

        $this->assertEquals('confirmed', $booking->fresh()->status);

        // Seller dashboard, analytics, payouts render live DB figures
        $this->actingAs($vendor)->get(route('vendor.dashboard'))->assertStatus(200);
        $this->actingAs($vendor)->get(route('vendor.analytics.index'))->assertStatus(200);
        $this->actingAs($vendor)->get(route('vendor.payouts.index'))->assertStatus(200);
        $this->actingAs($vendor)->get(route('vendor.promotions.campaigns'))->assertStatus(200);

        // Customer cancel on a pending booking & invoice PDF
        $pendingBooking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $kurti->id,
            'status' => 'pending',
        ]);

        $this->actingAs($customer)
            ->delete(route('customer.bookings.cancel', $pendingBooking->id))
            ->assertSessionHas('success');
        $this->assertEquals('cancelled', $pendingBooking->fresh()->status);

        $this->actingAs($customer)
            ->get(route('customer.bookings.invoice', $booking->id))
            ->assertStatus(200);
    }

    public function test_quick_post_modal_json_and_admin_product_reject_flow(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor();
        $customer = $this->createCustomer();
        $cat = Category::factory()->create(['is_active' => true]);

        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('admin.products.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.products.reject', $product->id), [
            'rejection_reason' => 'Images are missing clear product details.',
        ])->assertSessionHas('success');
        $this->assertEquals('rejected', $product->fresh()->status);

        // Quick POST Modal JSON submission
        $this->actingAs($customer)
            ->withSession(['math_num1' => 3, 'math_num2' => 6])
            ->postJson(route('customer.leads.store'), [
                'title' => 'College Annual Fest DJ & Stage Combo',
                'lead_type' => 'event',
                'location' => 'Surat',
                'description' => 'Looking for concert DJ sound and P3 LED wall for 2-day campus fest.',
                'contact_name' => 'Diya Patel',
                'contact_phone' => '9876501234',
                'math_answer' => 9,
                'items' => [
                    [
                        'category_id' => $cat->id,
                        'item_name' => 'College Program Combo',
                        'quantity' => 1,
                    ],
                ],
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $lead = Lead::where('title', 'College Annual Fest DJ & Stage Combo')->firstOrFail();
        $this->assertEquals('pending', $lead->moderation_status);
    }
}
