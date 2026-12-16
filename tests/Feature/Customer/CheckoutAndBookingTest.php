<?php

namespace Tests\Feature\Customer;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_checkout_and_create_booking_with_accurate_totals(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'price_per_unit' => 1000.00,
            'security_deposit' => 500.00,
            'available_quantity' => 5,
            'rental_type' => 'daily',
            'status' => 'active',
        ]);

        $startDate = now()->addDays(1)->toDateString();
        $endDate = now()->addDays(3)->toDateString(); // 2 days

        $this->actingAs($customer)
            ->get(route('customer.checkout.index', $product->slug) . "?start_date={$startDate}&end_date={$endDate}&quantity=2")
            ->assertStatus(200);

        $response = $this->actingAs($customer)->post(route('customer.checkout.process'), [
            'product_id' => $product->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'quantity' => 2,
            'total_amount' => 1, // Tampered amount should be recalculated server-side
            'payment' => 'razorpay',
        ]);

        $response->assertRedirect(route('customer.bookings'))
            ->assertSessionHas('success');

        // 2 days * 2 qty * 1000 = 4000 subtotal
        // deposit = 2 * 500 = 1000
        // platform_fee = 5% of 4000 = 200
        // tax = 18% of 4000 = 720
        // total = 4000 + 1000 + 200 + 720 = 5920
        // vendor_payout = 4000 - 200 = 3800
        $booking = Booking::where('customer_id', $customer->id)->where('product_id', $product->id)->first();
        $this->assertNotNull($booking);
        $this->assertEquals(4000.00, (float) $booking->subtotal);
        $this->assertEquals(1000.00, (float) $booking->security_deposit);
        $this->assertEquals(200.00, (float) $booking->platform_fee);
        $this->assertEquals(720.00, (float) $booking->tax_amount);
        $this->assertEquals(5920.00, (float) $booking->total_amount);
        $this->assertEquals(3800.00, (float) $booking->vendor_payout);
        $this->assertEquals('pending', $booking->status);
    }

    public function test_checkout_rejects_quantity_exceeding_available_stock_and_invalid_dates(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'available_quantity' => 2,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.checkout.process'), [
                'product_id' => $product->id,
                'start_date' => now()->addDays(1)->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
                'quantity' => 5,
                'total_amount' => 2500,
            ])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($customer)
            ->post(route('customer.checkout.process'), [
                'product_id' => $product->id,
                'start_date' => now()->subDays(1)->toDateString(),
                'end_date' => now()->subDays(2)->toDateString(),
                'quantity' => 1,
                'total_amount' => 500,
            ])
            ->assertSessionHasErrors(['start_date', 'end_date']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_vendor_can_progress_booking_lifecycle_and_download_invoice(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        $this->actingAs($vendor)
            ->postJson(route('vendor.bookings.update-status', $booking->id), ['status' => 'confirmed'])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->actingAs($vendor)
            ->postJson(route('vendor.bookings.update-status', $booking->id), ['status' => 'active'])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->actingAs($vendor)
            ->postJson(route('vendor.bookings.update-status', $booking->id), ['status' => 'completed'])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals('completed', $booking->fresh()->status);

        $invoiceResponse = $this->actingAs($vendor)
            ->get(route('vendor.bookings.invoice', $booking->id));

        $invoiceResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $invoiceResponse->headers->get('content-type'));
    }

    public function test_vendor_cannot_jump_booking_from_pending_directly_to_completed(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($vendor)
            ->postJson(route('vendor.bookings.update-status', $booking->id), [
                'status' => 'completed',
            ]);

        $response->assertStatus(500)
            ->assertJson(['success' => false]);

        $this->assertEquals('pending', $booking->fresh()->status);
    }

    public function test_customer_can_review_completed_booking_once_and_cannot_review_pending(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);

        $pendingBooking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        $this->actingAs($customer)
            ->post(route('customer.products.review', $product->id), [
                'rating' => 5,
                'comment' => 'Great equipment, worked really well!',
                'booking_id' => $pendingBooking->id,
            ])
            ->assertSessionHasErrors('error');

        $completedBooking = Booking::factory()->completed()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.products.review', $product->id), [
                'rating' => 5,
                'comment' => 'Excellent quality and timely delivery.',
                'booking_id' => $completedBooking->id,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(1, Review::where('booking_id', $completedBooking->id)->count());

        // Duplicate review on same booking is blocked
        $this->actingAs($customer)
            ->post(route('customer.products.review', $product->id), [
                'rating' => 4,
                'comment' => 'Trying to submit a duplicate review.',
                'booking_id' => $completedBooking->id,
            ])
            ->assertSessionHasErrors('error');

        $this->assertEquals(1, Review::where('booking_id', $completedBooking->id)->count());
    }
}
