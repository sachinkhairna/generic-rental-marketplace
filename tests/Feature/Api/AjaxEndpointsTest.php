<?php

namespace Tests\Feature\Api;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjaxEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_suggestions_returns_active_products_and_categories(): void
    {
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['name' => 'Camera Gear', 'is_active' => true]);
        Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Camera Tripod Pro',
            'status' => 'active',
        ]);
        Product::factory()->pending()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Camera Hidden Pending',
        ]);

        $response = $this->getJson(route('customer.search.suggestions', ['q' => 'Camera']));

        $response->assertStatus(200)
            ->assertJsonStructure(['products', 'categories'])
            ->assertJsonFragment(['name' => 'Camera Tripod Pro'])
            ->assertJsonFragment(['name' => 'Camera Gear'])
            ->assertJsonMissing(['name' => 'Camera Hidden Pending']);
    }

    public function test_search_suggestions_returns_empty_for_short_query(): void
    {
        $this->getJson(route('customer.search.suggestions', ['q' => 'a']))
            ->assertStatus(200)
            ->assertExactJson([]);
    }

    public function test_customer_can_toggle_product_like_via_json(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);

        // Like
        $this->actingAs($customer)
            ->postJson(route('customer.products.like', $product->id))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => true,
                'likesCount' => 1,
            ]);

        // Unlike
        $this->actingAs($customer)
            ->postJson(route('customer.products.like', $product->id))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => false,
                'likesCount' => 0,
            ]);
    }

    public function test_vendor_products_and_bookings_datatable_endpoints_return_scoped_json(): void
    {
        $vendor1 = $this->createVendor();
        $vendor2 = $this->createVendor();
        $customer = $this->createCustomer();

        $p1 = Product::factory()->create(['vendor_id' => $vendor1->id, 'name' => 'Vendor1 Projector']);
        Product::factory()->create(['vendor_id' => $vendor2->id, 'name' => 'Vendor2 Projector']);

        Booking::factory()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor1->id,
            'product_id' => $p1->id,
            'booking_number' => 'BK-V1-0001',
        ]);

        $prodJson = $this->actingAs($vendor1)
            ->getJson(route('vendor.products.data'))
            ->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->assertStringContainsString('Vendor1 Projector', $prodJson->getContent());
        $this->assertStringNotContainsString('Vendor2 Projector', $prodJson->getContent());

        $bookingJson = $this->actingAs($vendor1)
            ->getJson(route('vendor.bookings.data'))
            ->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->assertStringContainsString('BK-V1-0001', $bookingJson->getContent());
    }

    public function test_admin_categories_datatable_endpoint_returns_json_and_blocks_non_admins(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();
        Category::factory()->create(['name' => 'Event Furniture']);

        $this->actingAs($customer)
            ->getJson(route('admin.categories.data'))
            ->assertStatus(403);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.categories.data'))
            ->assertStatus(200)
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->assertStringContainsString('Event Furniture', $response->getContent());
    }
}
