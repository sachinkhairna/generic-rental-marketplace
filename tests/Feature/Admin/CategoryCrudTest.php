<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_category(): void
    {
        $admin = $this->createAdmin();
        $parent = Category::factory()->create(['name' => 'Events']);

        // Create
        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Audio Visual',
                'slug' => 'audio-visual',
                'description' => 'Speakers and projectors',
                'icon' => 'speaker',
                'is_active' => 1,
                'parent_id' => $parent->id,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $category = Category::where('slug', 'audio-visual')->first();
        $this->assertNotNull($category);
        $this->assertEquals($parent->id, $category->parent_id);

        // Read (index & edit views)
        $this->actingAs($admin)
            ->get(route('admin.categories.edit', $category->id))
            ->assertStatus(200)
            ->assertSee('Audio Visual');

        // Update
        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category->id), [
                'name' => 'Pro Audio Visual',
                'slug' => 'pro-audio-visual',
                'description' => 'Updated description',
                'icon' => 'mic',
                'is_active' => 1,
                'parent_id' => $parent->id,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Pro Audio Visual',
            'slug' => 'pro-audio-visual',
        ]);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_create_category_with_duplicate_slug(): void
    {
        $admin = $this->createAdmin();
        Category::factory()->create(['slug' => 'cameras']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Cameras Duplicate',
                'slug' => 'cameras',
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = $this->createAdmin();
        $vendor = $this->createVendor();
        $category = Category::factory()->create();
        Product::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
