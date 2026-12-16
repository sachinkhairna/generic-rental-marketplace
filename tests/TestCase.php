<?php

namespace Tests;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits(): array
    {
        $connection = config('database.default');
        $configuredDb = config("database.connections.{$connection}.database");

        if ($configuredDb !== 'marketplace_test') {
            $this->fail(
                "Refusing to run tests: configured database is '{$configuredDb}' instead of 'marketplace_test'."
            );
        }

        return parent::setUpTraits();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $activeDb = DB::connection()->getDatabaseName();
        if ($activeDb !== 'marketplace_test') {
            $this->fail(
                "Refusing to run tests: active database is '{$activeDb}' instead of 'marketplace_test'."
            );
        }
    }

    protected function seedRoles(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['customer', 'vendor', 'admin'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }
    }

    protected function createUserWithRole(string $role, array $overrides = []): User
    {
        $this->seedRoles();

        $attributes = array_merge([
            'role' => $role,
            'status' => 'active',
        ], $overrides);

        $user = User::factory()->create($attributes);
        $user->assignRole($role);

        return $user;
    }

    protected function createCustomer(array $overrides = []): User
    {
        return $this->createUserWithRole(UserRole::CUSTOMER->value, $overrides);
    }

    protected function createVendor(array $overrides = []): User
    {
        return $this->createUserWithRole(UserRole::VENDOR->value, $overrides);
    }

    protected function createAdmin(array $overrides = []): User
    {
        return $this->createUserWithRole(UserRole::ADMIN->value, $overrides);
    }
}
