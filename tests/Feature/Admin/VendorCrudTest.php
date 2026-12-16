<?php

namespace Tests\Feature\Admin;

use App\Mail\VendorApprovedMail;
use App\Mail\VendorRejectedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VendorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_vendor(): void
    {
        $admin = $this->createAdmin();

        // Create
        $this->actingAs($admin)
            ->post(route('admin.vendors.store'), [
                'name' => 'Acme Rentals',
                'email' => 'acme.vendor@example.com',
                'phone' => '9876543210',
                'city' => 'Surat',
                'gst' => '24ABCDE1234F1Z5',
                'password' => 'Secret1234',
            ])
            ->assertRedirect(route('admin.vendors.index'))
            ->assertSessionHas('success');

        $vendor = User::where('email', 'acme.vendor@example.com')->first();
        $this->assertNotNull($vendor);
        $this->assertEquals('active', $vendor->status);
        $this->assertTrue($vendor->hasRole('vendor'));

        // Read
        $this->actingAs($admin)
            ->get(route('admin.vendors.show', $vendor->id))
            ->assertStatus(200)
            ->assertSee('Acme Rentals');

        // Update
        $this->actingAs($admin)
            ->put(route('admin.vendors.update', $vendor->id), [
                'name' => 'Acme Pro Rentals',
                'email' => 'acme.vendor@example.com',
                'phone' => '9876500000',
                'city' => 'Ahmedabad',
            ])
            ->assertRedirect(route('admin.vendors.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $vendor->id,
            'name' => 'Acme Pro Rentals',
            'phone' => '9876500000',
        ]);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.vendors.destroy', $vendor->id))
            ->assertRedirect(route('admin.vendors.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $vendor->id]);
    }

    public function test_admin_can_approve_and_reject_pending_vendor(): void
    {
        Mail::fake();
        $admin = $this->createAdmin();
        $pendingVendor = $this->createVendor(['status' => 'pending']);

        $this->actingAs($admin)
            ->post(route('admin.vendors.approve', $pendingVendor->id))
            ->assertSessionHas('success');

        $pendingVendor->refresh();
        $this->assertEquals('active', $pendingVendor->status);
        $this->assertEquals($admin->id, $pendingVendor->approved_by);
        Mail::assertSent(VendorApprovedMail::class);

        $anotherVendor = $this->createVendor(['status' => 'pending']);
        $this->actingAs($admin)
            ->post(route('admin.vendors.reject', $anotherVendor->id), [
                'rejection_reason' => 'Documents could not be verified.',
            ])
            ->assertSessionHas('success');

        $anotherVendor->refresh();
        $this->assertEquals('rejected', $anotherVendor->status);
        $this->assertEquals('Documents could not be verified.', $anotherVendor->rejection_reason);
        Mail::assertSent(VendorRejectedMail::class);
    }

    public function test_admin_vendor_store_rejects_duplicate_email(): void
    {
        $admin = $this->createAdmin();
        $existing = $this->createVendor(['email' => 'dup.vendor@example.com']);

        $this->actingAs($admin)
            ->post(route('admin.vendors.store'), [
                'name' => 'Dup Vendor',
                'email' => $existing->email,
                'phone' => '9876543210',
                'city' => 'Surat',
                'password' => 'Secret1234',
            ])
            ->assertSessionHasErrors('email');
    }
}
