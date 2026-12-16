<?php

namespace Tests\Feature\Validation;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_product_create_validates_required_fields_and_images(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();

        $this->actingAs($vendor)
            ->post(route('vendor.products.store'), [])
            ->assertSessionHasErrors([
                'name',
                'category_id',
                'rental_type',
                'price_per_unit',
                'available_quantity',
                'description',
                'images',
            ]);
    }

    public function test_vendor_product_rejects_invalid_image_types_and_more_than_five_images(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();
        $category = Category::factory()->create();

        $tooManyImages = array_map(
            fn ($i) => UploadedFile::fake()->image("img{$i}.jpg"),
            range(1, 6)
        );

        $this->actingAs($vendor)
            ->post(route('vendor.products.store'), [
                'name' => 'Camera Kit',
                'category_id' => $category->id,
                'rental_type' => 'daily',
                'price_per_unit' => 500,
                'available_quantity' => 2,
                'description' => 'Full DSLR camera kit for events.',
                'images' => $tooManyImages,
            ])->assertSessionHasErrors('images');

        $this->actingAs($vendor)
            ->post(route('vendor.products.store'), [
                'name' => 'Camera Kit',
                'category_id' => $category->id,
                'rental_type' => 'invalid_type',
                'price_per_unit' => -50,
                'available_quantity' => 0,
                'description' => 'Full DSLR camera kit.',
                'images' => [UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')],
            ])->assertSessionHasErrors([
                'rental_type',
                'price_per_unit',
                'available_quantity',
                'images.0',
            ]);
    }

    public function test_vendor_product_update_allows_omitting_images(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($vendor)
            ->put(route('vendor.products.update', $product->id), [
                'name' => 'Updated Camera Kit',
                'category_id' => $category->id,
                'rental_type' => 'daily',
                'price_per_unit' => 750,
                'available_quantity' => 3,
                'description' => 'Updated description for camera kit.',
            ])
            ->assertRedirect(route('vendor.products.index'))
            ->assertSessionHasNoErrors();
    }

    public function test_customer_review_validation_enforces_rating_and_comment_length(): void
    {
        $customer = $this->createCustomer();
        $vendor = $this->createVendor();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $booking = Booking::factory()->completed()->create([
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.products.review', $product->id), [
                'rating' => 6,
                'comment' => 'Too short',
                'booking_id' => $booking->id,
            ])
            ->assertSessionHasErrors(['rating', 'comment']);
    }

    public function test_admin_coupon_validation_rejects_expiry_before_start_date(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.growth.coupons.store'), [
                'name' => 'Invalid Dates Coupon',
                'type' => 'Custom',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_order_amount' => 100,
                'start_date' => now()->addDays(10)->toDateString(),
                'expiry_date' => now()->addDays(2)->toDateString(),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('expiry_date');
    }

    public function test_admin_rejection_reason_requires_minimum_ten_characters(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor(['status' => 'pending']);

        $this->actingAs($admin)
            ->post(route('admin.vendors.reject', $vendor->id), [
                'rejection_reason' => 'Short',
            ])
            ->assertSessionHasErrors('rejection_reason');
    }

    public function test_lead_store_validates_budget_range_description_and_items(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->withSession(['math_num1' => 3, 'math_num2' => 4])
            ->post(route('customer.leads.store'), [
                'title' => 'Wedding Event',
                'lead_type' => 'event',
                'location' => 'Surat',
                'budget_min' => 5000,
                'budget_max' => 1000,
                'description' => 'Short',
                'contact_name' => 'John',
                'contact_phone' => '9999999999',
                'math_answer' => 7,
                'items' => [],
            ])
            ->assertSessionHasErrors(['budget_max', 'description', 'items']);
    }
}
