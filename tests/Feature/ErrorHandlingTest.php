<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_public_resources_return_404(): void
    {
        $this->get('/ererer')
            ->assertStatus(404)
            ->assertSee('There’s nothing down this road')
            ->assertSee('Browse rentals')
            ->assertSee('RENT')
            ->assertSee('Become a Seller')
            ->assertSee('Quick Links');

        $this->get('/products/non-existent-product-slug')
            ->assertStatus(404)
            ->assertSee('There’s nothing down this road')
            ->assertSee('Quick Links');

        $this->get('/categories/non-existent-category')
            ->assertStatus(404)
            ->assertSee('There’s nothing down this road');

        $this->get('/page/non-existent-legal-page')
            ->assertStatus(404)
            ->assertSee('There’s nothing down this road');
    }

    public function test_valid_public_legal_page_returns_200(): void
    {
        $this->get(route('customer.legal.show', 'about-us'))
            ->assertStatus(200)
            ->assertSee('About Us');
    }

    public function test_invalid_http_methods_return_405(): void
    {
        $this->get('/logout')->assertStatus(405);
        $this->delete('/login')->assertStatus(405);
    }

    public function test_missing_admin_and_vendor_resources_return_404(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor();

        $this->actingAs($admin)
            ->get(route('admin.categories.show', 999999))
            ->assertStatus(404);

        $this->actingAs($admin)
            ->get(route('admin.vendors.show', 999999))
            ->assertStatus(404);

        $this->actingAs($vendor)
            ->get(route('vendor.products.edit', 999999))
            ->assertStatus(404);
    }
}
