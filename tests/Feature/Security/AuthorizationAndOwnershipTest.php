<?php

namespace Tests\Feature\Security;

use App\Models\Booking;
use App\Models\Lead;
use App\Models\Product;
use App\Models\VendorQuote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationAndOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_all_protected_portals(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('vendor.dashboard'))->assertRedirect(route('login'));
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
        $this->get(route('customer.leads.create'))->assertRedirect(route('login'));
    }

    public function test_role_middleware_enforces_strict_portal_isolation(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $admin = $this->createAdmin();

        // Customer blocked from Admin & Vendor
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($customer)->get(route('vendor.dashboard'))->assertStatus(403);
        $this->actingAs($customer)->get(route('customer.dashboard'))->assertStatus(200);

        // Vendor blocked from Admin & Customer
        $this->actingAs($vendor)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($vendor)->get(route('customer.dashboard'))->assertStatus(403);
        $this->actingAs($vendor)->get(route('vendor.dashboard'))->assertStatus(200);

        // Admin blocked from Vendor & Customer
        $this->actingAs($admin)->get(route('vendor.dashboard'))->assertStatus(403);
        $this->actingAs($admin)->get(route('customer.dashboard'))->assertStatus(403);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
    }

    public function test_vendor_cannot_edit_update_or_delete_another_vendors_product(): void
    {
        $vendorA = $this->createVendor();
        $vendorB = $this->createVendor();
        $productA = Product::factory()->create(['vendor_id' => $vendorA->id]);

        $this->actingAs($vendorB)
            ->get(route('vendor.products.edit', $productA->id))
            ->assertStatus(404);

        $this->actingAs($vendorB)
            ->put(route('vendor.products.update', $productA->id), [
                'name' => 'Hijacked Product',
                'category_id' => $productA->category_id,
                'rental_type' => 'daily',
                'price_per_unit' => 10,
                'available_quantity' => 1,
                'description' => 'Hijacked',
            ])
            ->assertStatus(302)
            ->assertSessionHasErrors('images');

        $this->actingAs($vendorB)
            ->delete(route('vendor.products.destroy', $productA->id))
            ->assertStatus(404);

        $this->assertDatabaseHas('products', [
            'id' => $productA->id,
            'name' => $productA->name,
            'deleted_at' => null,
        ]);
    }

    public function test_vendor_cannot_update_status_of_another_vendors_booking(): void
    {
        $customer = $this->createCustomer();
        $vendorA = $this->createVendor();
        $vendorB = $this->createVendor();
        $productA = Product::factory()->create(['vendor_id' => $vendorA->id]);
        $bookingA = Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendorA->id,
            'product_id' => $productA->id,
            'status' => 'pending',
        ]);

        $this->actingAs($vendorB)
            ->postJson(route('vendor.bookings.update-status', $bookingA->id), [
                'status' => 'confirmed',
            ])
            ->assertJson(['success' => false]);

        $this->assertEquals('pending', $bookingA->fresh()->status);
    }

    public function test_customer_cannot_view_another_customers_booking_or_lead(): void
    {
        $customerA = $this->createCustomer();
        $customerB = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);

        $bookingA = Booking::factory()->create([
            'customer_id' => $customerA->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);

        $leadA = Lead::factory()->create(['customer_id' => $customerA->id]);
        $quote = VendorQuote::factory()->create([
            'lead_id' => $leadA->id,
            'vendor_id' => $vendor->id,
        ]);

        $this->actingAs($customerB)
            ->get(route('customer.bookings.show', $bookingA->id))
            ->assertStatus(404);

        $this->actingAs($customerB)
            ->get(route('customer.leads.show', $leadA->id))
            ->assertStatus(404);

        $this->actingAs($customerB)
            ->post(route('customer.leads.acceptQuote', [$leadA->id, $quote->id]))
            ->assertStatus(404);
    }
}
