<?php

namespace Tests\Feature\Security;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_and_remember_token_are_hidden_from_user_serialization(): void
    {
        $user = $this->createCustomer();
        $array = $user->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('remember_token', $array);
    }

    public function test_vendor_cannot_mass_assign_active_status_or_other_vendor_id_on_product_create(): void
    {
        Storage::fake('public');
        $vendorA = $this->createVendor();
        $vendorB = $this->createVendor();
        $category = Category::factory()->create();

        $this->actingAs($vendorA)->post(route('vendor.products.store'), [
            'name' => 'Mass Assignment Test Product',
            'category_id' => $category->id,
            'rental_type' => 'daily',
            'price_per_unit' => 1000,
            'available_quantity' => 2,
            'description' => 'Testing mass assignment protection.',
            'images' => [UploadedFile::fake()->image('item.jpg')],
            'vendor_id' => $vendorB->id,
            'status' => 'active',
        ])->assertRedirect(route('vendor.products.index'));

        $product = Product::where('name', 'Mass Assignment Test Product')->first();
        $this->assertNotNull($product);
        $this->assertEquals($vendorA->id, $product->vendor_id);
        $this->assertEquals('pending', $product->status);
    }

    public function test_search_handles_sql_injection_and_xss_payloads_safely(): void
    {
        $vendor = $this->createVendor();
        $category = Category::factory()->create();
        Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Legit Camera',
            'status' => 'active',
        ]);

        // SQLi payload should not return unauthorized data or crash
        $sqliResponse = $this->get(route('customer.search', ['q' => "' OR 1=1 --"]));
        $sqliResponse->assertStatus(200)
            ->assertDontSee('Legit Camera');

        // XSS payload should be escaped
        $xssPayload = '<script>alert("xss")</script>';
        $xssResponse = $this->get(route('customer.search', ['q' => $xssPayload]));
        $xssResponse->assertStatus(200);
        $this->assertStringNotContainsString($xssPayload, $xssResponse->getContent());
    }

    public function test_lead_submission_rejects_wrong_math_captcha_and_filled_honeypot(): void
    {
        $customer = $this->createCustomer();
        $category = Category::factory()->create();

        // Wrong math answer
        $this->actingAs($customer)
            ->withSession(['math_num1' => 2, 'math_num2' => 3])
            ->post(route('customer.leads.store'), [
                'title' => 'Bot Test Requirement',
                'lead_type' => 'event',
                'location' => 'Surat',
                'description' => 'Testing bot protection math captcha failure.',
                'contact_name' => 'Tester',
                'contact_phone' => '9876543210',
                'math_answer' => 99,
                'items' => [
                    [
                        'category_id' => $category->id,
                        'item_name' => 'Chairs',
                        'quantity' => 10,
                    ],
                ],
            ])
            ->assertSessionHasErrors('math_answer');

        // Filled honeypot field
        $honeypotResponse = $this->actingAs($customer)
            ->withSession(['math_num1' => 2, 'math_num2' => 3])
            ->post(route('customer.leads.store'), [
                'title' => 'Honeypot Bot Requirement',
                'lead_type' => 'event',
                'location' => 'Surat',
                'description' => 'Testing honeypot field rejection for bots.',
                'contact_name' => 'Bot',
                'contact_phone' => '9876543210',
                'website_url' => 'https://spam.example.com',
                'math_answer' => 5,
                'items' => [
                    [
                        'category_id' => $category->id,
                        'item_name' => 'Chairs',
                        'quantity' => 10,
                    ],
                ],
            ]);

        $this->assertNotEquals(302, $honeypotResponse->getStatusCode() === 302 && !session('errors') ? 302 : 200);
        $this->assertDatabaseMissing('leads', ['title' => 'Honeypot Bot Requirement']);
    }

    public function test_csrf_protection_middleware_is_applied_to_web_routes(): void
    {
        $this->get(route('login'))->assertStatus(200);

        $loginRoute = app('router')->getRoutes()->getByName('login');
        $this->assertNotNull($loginRoute);

        $middlewares = app('router')->gatherRouteMiddleware($loginRoute);
        $hasCsrfMiddleware = collect($middlewares)->contains(
            fn ($m) => str_contains((string) $m, 'VerifyCsrfToken') || str_contains((string) $m, 'ValidateCsrfToken')
        );

        $this->assertTrue($hasCsrfMiddleware, 'Expected CSRF protection middleware on web login route.');
    }
}
