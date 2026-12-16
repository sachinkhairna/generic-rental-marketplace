<?php

namespace Tests\Feature\Vendor;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_create_rental_product_and_it_starts_as_pending(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['is_active' => true]);

        $response = $this->actingAs($vendor)->post(route('vendor.products.store'), [
            'name' => 'Canon EOS R5 Kit',
            'category_id' => $category->id,
            'rental_type' => 'daily',
            'price_per_unit' => 2500,
            'security_deposit' => 10000,
            'available_quantity' => 3,
            'description' => 'Professional mirrorless camera with 24-70mm lens.',
            'images' => [
                UploadedFile::fake()->image('camera1.jpg'),
                UploadedFile::fake()->image('camera2.png'),
            ],
            'is_featured' => 1,
        ]);

        $response->assertRedirect(route('vendor.products.index'))
            ->assertSessionHas('success');

        $product = Product::where('vendor_id', $vendor->id)->where('name', 'Canon EOS R5 Kit')->first();
        $this->assertNotNull($product);
        $this->assertEquals('pending', $product->status);
        $this->assertEquals('daily', $product->rental_type);
        $this->assertEquals(2500.00, (float) $product->price_per_unit);
        $storedImages = is_string($product->images) ? json_decode($product->images, true) : $product->images;
        $this->assertCount(2, $storedImages);

        foreach ($storedImages as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_vendor_can_update_product_and_delete_existing_images(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['is_active' => true]);

        $img1 = UploadedFile::fake()->image('old1.jpg')->store('products', 'public');
        $img2 = UploadedFile::fake()->image('old2.jpg')->store('products', 'public');

        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Old Speaker Name',
            'images' => [$img1, $img2],
        ]);

        $response = $this->actingAs($vendor)->put(route('vendor.products.update', $product->id), [
            'name' => 'New Speaker Name',
            'category_id' => $category->id,
            'rental_type' => 'event_based',
            'price_per_unit' => 3200,
            'security_deposit' => 5000,
            'available_quantity' => 4,
            'description' => 'Updated high-power event speaker.',
            'delete_images' => [$img1],
            'images' => [UploadedFile::fake()->image('new3.jpg')],
        ]);

        $response->assertRedirect(route('vendor.products.index'))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals('New Speaker Name', $product->name);
        $this->assertEquals('event_based', $product->rental_type);
        Storage::disk('public')->assertMissing($img1);
        Storage::disk('public')->assertExists($img2);
        $updatedImages = is_string($product->images) ? json_decode($product->images, true) : $product->images;
        $this->assertCount(2, $updatedImages);
    }

    public function test_vendor_can_soft_delete_own_product_and_clean_images(): void
    {
        Storage::fake('public');
        $vendor = $this->createVendor();
        $img = UploadedFile::fake()->image('delete_me.jpg')->store('products', 'public');

        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'images' => [$img],
        ]);

        $this->actingAs($vendor)
            ->delete(route('vendor.products.destroy', $product->id))
            ->assertRedirect(route('vendor.products.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($img);
    }

    public function test_public_product_and_category_pages_only_display_active_products(): void
    {
        $vendor = $this->createVendor();
        $category = Category::factory()->create(['slug' => 'cameras', 'is_active' => true]);

        $activeProduct = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Visible Active Camera',
            'status' => 'active',
        ]);

        $pendingProduct = Product::factory()->pending()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Hidden Pending Camera',
        ]);

        $this->get(route('customer.categories.show', $category->slug))
            ->assertStatus(200)
            ->assertSee('Visible Active Camera')
            ->assertDontSee('Hidden Pending Camera');

        $this->get(route('customer.products.show', $activeProduct->slug))
            ->assertStatus(200)
            ->assertSee('Visible Active Camera');

        $this->get(route('customer.products.show', $pendingProduct->slug))
            ->assertStatus(404);
    }
}
