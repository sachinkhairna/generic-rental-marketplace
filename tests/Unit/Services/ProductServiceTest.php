<?php

namespace Tests\Unit\Services;

use App\Models\Category;
use App\Services\ProductService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_service_creates_updates_enforces_max_five_images_and_deletes(): void
    {
        Storage::fake('public');
        $service = app(ProductService::class);
        $vendor = $this->createVendor();
        $otherVendor = $this->createVendor();
        $category = Category::factory()->create();

        $images = array_map(
            fn ($i) => UploadedFile::fake()->image("photo{$i}.jpg"),
            range(1, 3)
        );

        $product = $service->create([
            'category_id' => $category->id,
            'name' => 'Service Test Tent',
            'description' => 'Large waterproof event tent.',
            'rental_type' => 'event_based',
            'price_per_unit' => 5000,
            'security_deposit' => 2000,
            'available_quantity' => 2,
            'images' => $images,
        ], $vendor->id);

        $this->assertEquals('pending', $product->status);
        $this->assertEquals($vendor->id, $product->vendor_id);

        // Add 4 more images (total 7) -> capped at 5
        $extraImages = array_map(
            fn ($i) => UploadedFile::fake()->image("extra{$i}.jpg"),
            range(1, 4)
        );

        $updated = $service->update($product->id, $vendor->id, [
            'name' => 'Service Test Tent Pro',
            'images' => $extraImages,
        ]);

        $stored = is_string($updated->images) ? json_decode($updated->images, true) : $updated->images;
        $this->assertCount(5, $stored);

        // Wrong vendor throws ModelNotFoundException
        $this->expectException(ModelNotFoundException::class);
        $service->findById($product->id, $otherVendor->id);
    }

    public function test_product_service_delete_soft_deletes_and_removes_storage_files(): void
    {
        Storage::fake('public');
        $service = app(ProductService::class);
        $vendor = $this->createVendor();
        $category = Category::factory()->create();

        $file = UploadedFile::fake()->image('tent.jpg');
        $product = $service->create([
            'category_id' => $category->id,
            'name' => 'Delete Tent',
            'description' => 'Tent to be deleted.',
            'rental_type' => 'daily',
            'price_per_unit' => 1500,
            'available_quantity' => 1,
            'images' => [$file],
        ], $vendor->id);

        $stored = is_string($product->images) ? json_decode($product->images, true) : $product->images;
        Storage::disk('public')->assertExists($stored[0]);

        $service->delete($product->id, $vendor->id);

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($stored[0]);
    }
}
