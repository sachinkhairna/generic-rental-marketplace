<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_moderation_queue_and_approve_pending_product(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor();
        $product = Product::factory()->pending()->create([
            'vendor_id' => $vendor->id,
            'name' => 'Pending Sound System',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.moderation'))
            ->assertStatus(200)
            ->assertSee('Pending Sound System');

        $this->actingAs($admin)
            ->post(route('admin.products.approve', $product->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'active',
        ]);
    }

    public function test_approving_nonexistent_product_returns_404(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.products.approve', 999999))
            ->assertStatus(404);
    }
}
