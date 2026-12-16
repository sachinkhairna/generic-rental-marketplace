<?php

namespace Tests\Feature\Vendor;

use App\Models\City;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_create_read_update_and_delete_customer(): void
    {
        $vendor = $this->createVendor();
        $state = State::factory()->create();
        $city = City::factory()->create(['state_id' => $state->id]);

        // Create
        $this->actingAs($vendor)
            ->post(route('vendor.customers.store'), [
                'name' => 'CRM Customer',
                'email' => 'crm.customer@example.com',
                'phone' => '9876543211',
                'state_id' => $state->id,
                'city_id' => $city->id,
                'password' => 'Secret1234',
            ])
            ->assertRedirect(route('vendor.customers.index'))
            ->assertSessionHas('success');

        $customer = User::where('email', 'crm.customer@example.com')->first();
        $this->assertNotNull($customer);

        // Read
        $this->actingAs($vendor)
            ->get(route('vendor.customers.show', $customer->id))
            ->assertStatus(200)
            ->assertSee('CRM Customer');

        // Update
        $this->actingAs($vendor)
            ->put(route('vendor.customers.update', $customer->id), [
                'name' => 'CRM Customer Updated',
                'email' => 'crm.customer@example.com',
                'phone' => '9998887776',
                'state_id' => $state->id,
                'city_id' => $city->id,
            ])
            ->assertRedirect(route('vendor.customers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'CRM Customer Updated',
            'phone' => '9998887776',
        ]);

        // Delete
        $this->actingAs($vendor)
            ->delete(route('vendor.customers.destroy', $customer->id))
            ->assertRedirect(route('vendor.customers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
    }

    public function test_vendor_customer_store_rejects_duplicate_email(): void
    {
        $vendor = $this->createVendor();
        $existing = $this->createCustomer(['email' => 'existing.crm@example.com']);

        $this->actingAs($vendor)
            ->post(route('vendor.customers.store'), [
                'name' => 'Duplicate CRM',
                'email' => $existing->email,
                'phone' => '9876543211',
                'password' => 'Secret1234',
            ])
            ->assertSessionHasErrors('email');
    }
}
