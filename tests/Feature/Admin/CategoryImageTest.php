<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_stores_curated_images_in_database_and_admin_datatable_fetches_them(): void
    {
        $admin = $this->createAdmin();

        $this->seed(CategorySeeder::class);

        $fashion = Category::where('slug', 'fashion-attire')->firstOrFail();
        $this->assertNotEmpty($fashion->image);
        $this->assertEquals($fashion->image, $fashion->image_url);

        // Admin categories index renders the Image column & DataTable script
        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee('image_url');

        // DataTable AJAX endpoint returns DB-fetched image_url for every row
        $response = $this->actingAs($admin)
            ->getJson(route('admin.categories.data'))
            ->assertStatus(200);

        $data = $response->json('data');
        $this->assertNotEmpty($data);

        $fashionRow = collect($data)->firstWhere('slug', 'fashion-attire');
        $this->assertNotNull($fashionRow);
        $this->assertEquals($fashion->image, $fashionRow['image_url']);

        // Storefront home uses the database category image rather than a single hardcoded image
        $this->get(route('customer.home'))
            ->assertStatus(200)
            ->assertSee($fashion->image);
    }

    public function test_admin_can_create_and_update_category_with_image_and_preserve_existing_image(): void
    {
        $admin = $this->createAdmin();
        $imgUrl = 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?w=600&h=600&fit=crop';

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Silk Banarasi Collection',
                'image' => $imgUrl,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Silk Banarasi Collection')->firstOrFail();
        $this->assertEquals($imgUrl, $category->image);
        $this->assertEquals($imgUrl, $category->image_url);

        // Updating name without passing image preserves existing DB image
        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category->id), [
                'name' => 'Royal Banarasi Collection',
                'slug' => $category->slug,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertEquals($imgUrl, $category->fresh()->image);

        // Local relative image path resolves through /media route
        $category->update(['image' => 'categories/custom-banner.webp']);
        $this->assertStringEndsWith('/media/categories/custom-banner.webp', $category->fresh()->image_url);
    }
}
