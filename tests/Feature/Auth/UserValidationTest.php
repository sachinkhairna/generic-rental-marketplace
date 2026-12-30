<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_all_mandatory_fields(): void
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_invalid_email_and_duplicate_email(): void
    {
        $existing = $this->createCustomer(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => 'Bad Email',
            'email' => 'not-an-email',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'customer',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'name' => 'Duplicate User',
            'email' => $existing->email,
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'customer',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_rejects_short_or_unconfirmed_password(): void
    {
        $this->post('/register', [
            'name' => 'Short Pass',
            'email' => 'short@example.com',
            'password' => '12345',
            'password_confirmation' => '12345',
            'role' => 'customer',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'name' => 'Mismatch Pass',
            'email' => 'mismatch@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Different1234',
            'role' => 'customer',
        ])->assertSessionHasErrors('password');
    }

    public function test_registration_rejects_disallowed_admin_role(): void
    {
        Mail::fake();
        $this->seedRoles();

        $this->post('/register', [
            'name' => 'Escalated User',
            'email' => 'hacker@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'admin',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'hacker@example.com']);
    }

    public function test_login_validates_required_and_email_format(): void
    {
        $this->post('/login', [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->post('/login', [
            'email' => 'invalid-email',
            'password' => 'Secret1234',
        ])->assertSessionHasErrors('email');
    }

    public function test_forgot_password_rejects_nonexistent_email(): void
    {
        $this->post(route('password.email'), [
            'email' => 'nobody@example.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_vendor_registration_requires_valid_bank_details(): void
    {
        Mail::fake();
        $this->seedRoles();

        $this->post('/register', [
            'name' => 'Seller Without Bank',
            'email' => 'nobank@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'vendor',
        ])->assertSessionHasErrors([
            'bank_account_holder',
            'bank_name',
            'bank_account_number',
            'bank_ifsc_code',
        ]);

        $this->post('/register', [
            'name' => 'Seller Bad IFSC',
            'email' => 'badifsc@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => 'vendor',
            'bank_account_holder' => 'Bad IFSC Co',
            'bank_name' => 'SBI',
            'bank_account_number' => '123',
            'bank_ifsc_code' => 'INVALID',
        ])->assertSessionHasErrors([
            'bank_account_number',
            'bank_ifsc_code',
        ]);

        $this->assertDatabaseMissing('users', ['email' => 'nobank@example.com']);
        $this->assertDatabaseMissing('users', ['email' => 'badifsc@example.com']);
    }
}
