<?php

namespace Tests\Feature\Admin;

use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_coupon(): void
    {
        $admin = $this->createAdmin();

        // Create
        $this->actingAs($admin)
            ->post(route('admin.growth.coupons.store'), [
                'code' => 'FESTIVE20',
                'name' => 'Festive Offer',
                'type' => 'Festival',
                'applicable_to' => 'all',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'min_order_amount' => 1000,
                'max_discount_amount' => 500,
                'usage_limit' => 50,
                'start_date' => now()->toDateString(),
                'expiry_date' => now()->addDays(15)->toDateString(),
                'status' => 'active',
                'description' => 'Festival discount',
            ])
            ->assertRedirect(route('admin.growth.coupons'))
            ->assertSessionHas('success');

        $coupon = Coupon::where('code', 'FESTIVE20')->first();
        $this->assertNotNull($coupon);

        // Read
        $this->actingAs($admin)
            ->get(route('admin.growth.coupons'))
            ->assertStatus(200)
            ->assertSee('FESTIVE20');

        // Update
        $this->actingAs($admin)
            ->put(route('admin.growth.coupons.update', $coupon->id), [
                'code' => 'FESTIVE25',
                'name' => 'Festive Offer Updated',
                'type' => 'Festival',
                'applicable_to' => 'customer_booking',
                'discount_type' => 'percentage',
                'discount_value' => 25,
                'min_order_amount' => 1200,
                'max_discount_amount' => 600,
                'usage_limit' => 40,
                'start_date' => now()->toDateString(),
                'expiry_date' => now()->addDays(20)->toDateString(),
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.growth.coupons'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'code' => 'FESTIVE25',
            'discount_value' => 25.00,
        ]);

        // Delete (soft delete)
        $this->actingAs($admin)
            ->delete(route('admin.growth.coupons.destroy', $coupon->id))
            ->assertRedirect(route('admin.growth.coupons'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('coupons', ['id' => $coupon->id]);
    }

    public function test_admin_cannot_create_coupon_with_duplicate_code(): void
    {
        $admin = $this->createAdmin();
        Coupon::factory()->create(['code' => 'UNIQUE10']);

        $this->actingAs($admin)
            ->post(route('admin.growth.coupons.store'), [
                'code' => 'UNIQUE10',
                'name' => 'Duplicate Code',
                'type' => 'Custom',
                'discount_type' => 'fixed_amount',
                'discount_value' => 100,
                'min_order_amount' => 500,
                'start_date' => now()->toDateString(),
                'expiry_date' => now()->addDays(10)->toDateString(),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('code');
    }
}
