<?php

namespace Tests\Feature\Customer;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NearbyHaversineRentalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_rent_search_orders_nearest_sellers_first_and_filters_by_radius_using_mysql_haversine(): void
    {
        $category = Category::factory()->create(['name' => 'Decor', 'slug' => 'decor', 'is_active' => true]);

        // Customer coordinates: Vesu, Surat (~21.1418, 72.7709)
        $custLat = 21.1418;
        $custLng = 72.7709;

        // 1. Closest seller (Vesu ~0.2 km)
        $vesuSeller = $this->createVendor([
            'name' => 'Vesu Near Seller',
            'latitude' => 21.1430,
            'longitude' => 72.7720,
        ]);
        // 2. Medium distance seller (Adajan ~6 km)
        $adajanSeller = $this->createVendor([
            'name' => 'Adajan Mid Seller',
            'latitude' => 21.1959,
            'longitude' => 72.7933,
        ]);
        // 3. Far seller (Vadodara ~130 km)
        $vadodaraSeller = $this->createVendor([
            'name' => 'Vadodara Far Seller',
            'latitude' => 22.3072,
            'longitude' => 73.1812,
        ]);
        // 4. Seller without coordinates (falls to bottom unless radius filtered)
        $noGpsSeller = $this->createVendor([
            'name' => 'No GPS Seller',
            'latitude' => null,
            'longitude' => null,
        ]);

        // Insert newest-first in reverse distance order so default latest() would have returned Vadodara/NoGPS first
        Product::factory()->create([
            'vendor_id' => $vesuSeller->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Vesu Royal Stage Mandap',
            'status' => 'active',
            'is_featured' => false,
            'created_at' => now()->subDays(3),
        ]);
        Product::factory()->create([
            'vendor_id' => $adajanSeller->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Adajan Vintage Seating',
            'status' => 'active',
            'is_featured' => false,
            'created_at' => now()->subDays(2),
        ]);
        Product::factory()->create([
            'vendor_id' => $vadodaraSeller->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Vadodara Grand Tent',
            'status' => 'active',
            'is_featured' => true,
            'created_at' => now()->subDay(),
        ]);
        Product::factory()->create([
            'vendor_id' => $noGpsSeller->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Unlocated Remote Chairs',
            'status' => 'active',
            'created_at' => now(),
        ]);

        // Without radius limit: all appear, ordered strictly closest -> farthest -> no GPS
        $response = $this->get(route('customer.search', [
            'mode' => 'rent',
            'lat' => $custLat,
            'lng' => $custLng,
            'sort_by' => 'nearby',
        ]));

        $response->assertStatus(200)
            ->assertSeeInOrder([
                'Vesu Royal Stage Mandap',
                'Adajan Vintage Seating',
                'Vadodara Grand Tent',
                'Unlocated Remote Chairs',
            ])
            ->assertSee('away')
            ->assertDontSee('maps.googleapis.com');

        // With 10 km radius filter: Vesu & Adajan remain; Vadodara & NoGPS excluded from search results
        $filtered = $this->get(route('customer.search', [
            'mode' => 'rent',
            'lat' => $custLat,
            'lng' => $custLng,
            'radius' => 10,
        ]));

        $filtered->assertStatus(200);
        $this->assertSame(
            ['Vesu Royal Stage Mandap', 'Adajan Vintage Seating'],
            $filtered->viewData('products')->pluck('name')->values()->all()
        );
        $this->assertStringContainsString('180 m away', $filtered->getContent());
        $this->assertStringContainsString('6.5 km away', $filtered->getContent());
    }

    public function test_browser_geolocation_session_endpoint_persists_across_home_and_category_pages(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras', 'is_active' => true]);

        $nearVendor = $this->createVendor([
            'name' => 'Piplod Camera House',
            'latitude' => 21.1583,
            'longitude' => 72.7764,
        ]);
        $farVendor = $this->createVendor([
            'name' => 'Ahmedabad Camera Hub',
            'latitude' => 23.0225,
            'longitude' => 72.5714,
        ]);

        Product::factory()->create([
            'vendor_id' => $nearVendor->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Piplod Sony Cinema Kit',
            'status' => 'active',
        ]);
        Product::factory()->create([
            'vendor_id' => $farVendor->id,
            'category_id' => $category->id,
            'listing_type' => 'rent',
            'name' => 'Ahmedabad Studio Kit',
            'status' => 'active',
        ]);

        // Store customer browser coordinates via free endpoint
        $this->postJson(route('location.coordinates.store'), [
            'latitude' => 21.1590,
            'longitude' => 72.7760,
            'radius' => 25,
        ])->assertStatus(200)->assertJson(['success' => true]);

        // Home & Category pages read session coordinates and apply MySQL Haversine filter
        $homeRes = $this->get(route('customer.home'));
        $homeRes->assertStatus(200)
            ->assertSee('Near You (GPS)')
            ->assertSee('90 m away')
            ->assertDontSee('maps.googleapis.com');
        $this->assertSame(
            ['Piplod Sony Cinema Kit'],
            $homeRes->viewData('nearbyRentalProducts')->pluck('name')->values()->all()
        );

        $catRes = $this->get(route('customer.categories.show', [$category->slug, 'mode' => 'rent']));
        $catRes->assertStatus(200)
            ->assertSee('Piplod Sony Cinema Kit');
        $this->assertSame(
            ['Piplod Sony Cinema Kit'],
            $catRes->viewData('products')->pluck('name')->values()->all()
        );

        // Clearing GPS restores full catalog
        $this->postJson(route('location.coordinates.clear'))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $clearedRes = $this->get(route('customer.categories.show', [$category->slug, 'mode' => 'rent']));
        $clearedRes->assertStatus(200)
            ->assertSee('Piplod Sony Cinema Kit')
            ->assertSee('Ahmedabad Studio Kit');
    }
}
