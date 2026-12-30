<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Mail\VendorRegistrationMail;
use App\Mail\WelcomeCustomerMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);
        $this->get(route('customer.become-seller'))
            ->assertStatus(200)
            ->assertSee('See What You Could Earn')
            ->assertSee('How Selling')
            ->assertSee('Seller &amp; Listing Requirements', false)
            ->assertSee('Frequently Asked Questions')
            ->assertSee(route('register', ['role' => 'vendor']), false);
        $this->get(route('customer.vendor.register'))->assertStatus(200);
        $this->seed(\Database\Seeders\SubscriptionPlanSeeder::class);

        $this->get(route('register', ['role' => 'vendor']))
            ->assertStatus(200)
            ->assertSee('Bank Details for Rental Payouts')
            ->assertSee('You keep 90%')
            ->assertSee('You keep 93%')
            ->assertSee('You keep 95%')
            ->assertDontSee('7.00% commission')
            ->assertDontSee('10.00% commission');
        $this->get(route('password.request'))->assertStatus(200);
    }

    public function test_customer_can_register_and_is_logged_in_immediately(): void
    {
        Mail::fake();
        $this->seedRoles();

        $response = $this->post('/register', [
            'name' => 'Test Customer',
            'email' => 'customer.reg@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'customer',
        ]);

        $response->assertRedirect(route('customer.home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'customer.reg@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('active', $user->status);
        $this->assertTrue($user->hasRole('customer'));
        $this->assertTrue(Hash::check('Secret1234', $user->password));

        Mail::assertSent(WelcomeCustomerMail::class, fn ($mail) => $mail->hasTo($user->email));
    }

    public function test_vendor_registration_sets_pending_status_and_does_not_auto_login(): void
    {
        Mail::fake();
        $this->seedRoles();

        $response = $this->post('/register', [
            'name' => 'Test Vendor',
            'email' => 'vendor.reg@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'vendor',
            'bank_account_holder' => 'Test Vendor Pvt Ltd',
            'bank_name' => 'HDFC Bank',
            'bank_account_number' => '123456789012',
            'bank_ifsc_code' => 'hdfc0001234',
            'bank_branch_name' => 'Vesu Surat',
            'upi_id' => 'vendor@okhdfcbank',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $user = User::where('email', 'vendor.reg@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('pending', $user->status);
        $this->assertTrue($user->hasRole('vendor'));
        $this->assertEquals('Test Vendor Pvt Ltd', $user->bank_account_holder);
        $this->assertEquals('HDFC Bank', $user->bank_name);
        $this->assertEquals('123456789012', $user->bank_account_number);
        $this->assertEquals('HDFC0001234', $user->bank_ifsc_code);
        $this->assertEquals('Vesu Surat', $user->bank_branch_name);
        $this->assertEquals('vendor@okhdfcbank', $user->upi_id);

        Mail::assertSent(VendorRegistrationMail::class, fn ($mail) => $mail->hasTo($user->email));
    }

    public function test_active_users_redirect_to_their_role_dashboards_on_login(): void
    {
        $customer = $this->createCustomer(['password' => Hash::make('Secret1234')]);
        $this->post('/login', ['email' => $customer->email, 'password' => 'Secret1234'])
            ->assertRedirect(route('customer.home'));
        $this->assertAuthenticatedAs($customer);
        $this->post('/logout');

        $vendor = $this->createVendor(['password' => Hash::make('Secret1234')]);
        $this->post('/login', ['email' => $vendor->email, 'password' => 'Secret1234'])
            ->assertRedirect(route('vendor.dashboard'));
        $this->assertAuthenticatedAs($vendor);
        $this->post('/logout');

        $admin = $this->createAdmin(['password' => Hash::make('Secret1234')]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'Secret1234'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_pending_and_rejected_vendors_cannot_login(): void
    {
        $pendingVendor = $this->createVendor([
            'status' => 'pending',
            'password' => Hash::make('Secret1234'),
        ]);

        $this->post('/login', [
            'email' => $pendingVendor->email,
            'password' => 'Secret1234',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $rejectedVendor = $this->createVendor([
            'status' => 'rejected',
            'rejection_reason' => 'Invalid GST number',
            'password' => Hash::make('Secret1234'),
        ]);

        $this->post('/login', [
            'email' => $rejectedVendor->email,
            'password' => 'Secret1234',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $customer = $this->createCustomer(['password' => Hash::make('Secret1234')]);

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'missing@example.com',
            'password' => 'Secret1234',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout_and_guest_cannot_logout(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));

        $customer = $this->createCustomer();
        $this->actingAs($customer)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_from_guest_login_route(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->get('/login')
            ->assertRedirect('/');
    }

    public function test_forgot_password_sends_reset_link_for_valid_user(): void
    {
        $customer = $this->createCustomer();

        $response = $this->post(route('password.email'), [
            'email' => $customer->email,
        ]);

        $response->assertSessionHas('status');
    }

    public function test_password_reset_page_loads_with_token(): void
    {
        $customer = $this->createCustomer();
        $token = Password::broker()->createToken($customer);

        $this->get(route('password.reset', ['token' => $token]))
            ->assertStatus(200);
    }
}
