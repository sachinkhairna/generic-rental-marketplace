<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Category;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\SubscriptionPlan;
use App\Models\VendorSubscription;
use App\Services\CommissionResolverService;
use App\Services\PlanQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommissionOverridesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_configure_festival_big_vendor_emergency_and_inactive_overrides(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor(['name' => 'Grand Wedding Partner']);
        $bigVendor = $this->createVendor(['name' => 'Big Enterprise Decor']);

        // Create active plan for normal vendor (10% rate)
        $basicPlan = SubscriptionPlan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 499,
            'billing_cycle' => 'monthly',
            'duration_days' => 30,
            'commission_rate' => 10.00,
            'status' => 'active',
            'is_active' => true,
        ]);

        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'plan_id' => $basicPlan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(29),
        ]);

        $resolver = app(CommissionResolverService::class);
        $quota = app(PlanQuotaService::class);

        // Admin Commission page loads cleanly
        $this->actingAs($admin)->get(route('admin.commission.index'))
            ->assertStatus(200)
            ->assertSee('Emergency Commission Override')
            ->assertSee('Festival Commission Offer')
            ->assertSee('Big Vendor Custom Commission Deals');

        // 1. Default Inactive Subscription Settings (e.g., 18% + ₹25 flat charge for unsubscribed bigVendor before custom deal)
        $this->actingAs($admin)->post(route('admin.commission.defaults'), [
            'default_buyer_fee_rate' => 5,
            'inactive_sub_commission_rate' => 18,
            'inactive_sub_flat_fee' => 25,
            'apply_seller_commission_at_checkout' => 1,
        ])->assertRedirect();

        $unsubscribedResolved = $resolver->resolveForVendor($bigVendor->fresh());
        $this->assertEquals(18.00, $unsubscribedResolved['commission_rate']);
        $this->assertEquals(25.00, $unsubscribedResolved['flat_platform_charge']);
        $this->assertEquals('inactive_fallback', $unsubscribedResolved['source']);

        // Active plan vendor keeps plan rate (10%, 0 flat fee)
        $subscribedResolved = $resolver->resolveForVendor($vendor->fresh());
        $this->assertEquals(10.00, $subscribedResolved['commission_rate']);
        $this->assertEquals('plan', $subscribedResolved['source']);

        // 2. Festival Offer: Diwali 5% across all vendors
        $this->actingAs($admin)->post(route('admin.commission.festival'), [
            'festival_offer_enabled' => 1,
            'festival_offer_name' => 'Diwali Special 5%',
            'festival_commission_rate' => 5,
            'festival_override_custom_vendors' => 0,
        ])->assertRedirect();

        $festResolved = $resolver->resolveForVendor($vendor->fresh());
        $this->assertEquals(5.00, $festResolved['commission_rate']);
        $this->assertEquals('festival', $festResolved['source']);
        $this->assertTrue($festResolved['is_override']);
        $this->assertEquals(5.00, $quota->getVendorPlanState($vendor->fresh())['commission_rate']);

        // 3. Big Vendor Deal: Custom 3% overrides plan & non-forced Festival
        $this->actingAs($admin)->post(route('admin.commission.vendor.store'), [
            'vendor_id' => $bigVendor->id,
            'custom_commission_rate' => 3,
            'custom_commission_note' => 'Annual VIP Volume Deal',
        ])->assertRedirect();

        $bigResolved = $resolver->resolveForVendor($bigVendor->fresh());
        $this->assertEquals(3.00, $bigResolved['commission_rate']);
        $this->assertEquals('vendor_custom', $bigResolved['source']);
        $this->assertEquals(0.0, $bigResolved['flat_platform_charge']);

        // 4. Emergency Global Override (Highest priority — overrides Big Vendor 3% AND Festival 5%)
        $this->actingAs($admin)->post(route('admin.commission.emergency'), [
            'emergency_override_enabled' => 1,
            'emergency_commission_rate' => 2.5,
            'emergency_reason' => 'Sudden flash platform rate change',
        ])->assertRedirect();

        $emergencyBig = $resolver->resolveForVendor($bigVendor->fresh());
        $emergencyNormal = $resolver->resolveForVendor($vendor->fresh());
        $this->assertEquals(2.50, $emergencyBig['commission_rate']);
        $this->assertEquals('emergency', $emergencyBig['source']);
        $this->assertEquals(2.50, $emergencyNormal['commission_rate']);
        $this->assertEquals('emergency', $emergencyNormal['source']);

        // Disable Emergency -> Big Vendor returns to 3%, Normal vendor returns to Festival 5%
        $this->actingAs($admin)->post(route('admin.commission.emergency'), [
            'emergency_override_enabled' => 0,
        ])->assertRedirect();

        $this->assertEquals(3.00, $resolver->resolveForVendor($bigVendor->fresh())['commission_rate']);
        $this->assertEquals(5.00, $resolver->resolveForVendor($vendor->fresh())['commission_rate']);

        // Removing Big Vendor Override drops vendor back to Festival 5%
        $this->actingAs($admin)->delete(route('admin.commission.vendor.destroy', $bigVendor->id))
            ->assertRedirect();
        $this->assertEquals(5.00, $resolver->resolveForVendor($bigVendor->fresh())['commission_rate']);
    }

    public function test_checkout_applies_commission_override_to_vendor_payout(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();
        $bigVendor = $this->createVendor(['name' => 'Big Partner 3%']);
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'vendor_id' => $bigVendor->id,
            'category_id' => $category->id,
            'price_per_unit' => 1000.00,
            'security_deposit' => 0,
            'available_quantity' => 5,
            'rental_type' => 'daily',
            'status' => 'active',
        ]);

        // Set Big Vendor custom 3% commission
        $this->actingAs($admin)->post(route('admin.commission.vendor.store'), [
            'vendor_id' => $bigVendor->id,
            'custom_commission_rate' => 3,
            'custom_commission_note' => 'Big Vendor 3%',
        ])->assertRedirect();

        // Customer rents for 1 day @ ₹1000 -> vendor payout deducts 3% (₹30) = ₹970
        $this->actingAs($customer)->post(route('customer.checkout.process'), [
            'product_id' => $product->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'payment' => 'wallet',
        ])->assertRedirect(route('customer.bookings'));

        $booking = Booking::where('vendor_id', $bigVendor->id)->firstOrFail();
        $this->assertEquals(1000.00, (float) $booking->subtotal);
        $this->assertEquals(3.00, (float) $booking->commission_rate_applied);
        $this->assertEquals('vendor_custom', $booking->commission_source);
        $this->assertEquals(970.00, (float) $booking->vendor_payout);
    }
}
