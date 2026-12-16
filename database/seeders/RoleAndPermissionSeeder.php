<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Permissions Reset (Optional: जर तुम्ही refresh करत असाल तर)
        // app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Create Permissions
        $permissions = [
            // Admin Permissions
            'manage users',
            'manage roles',
            'manage vendors',
            'manage products',
            'manage bookings',
            'manage payouts',
            'view analytics',
            'manage advertisements',

            // Vendor Permissions
            'view vendor dashboard',
            'create product',
            'edit own product',
            'delete own product',
            'view own bookings',
            'update booking status',
            'view own analytics',

            // Customer Permissions
            'view customer dashboard',
            'create booking',
            'cancel own booking',
            'write review',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 3. Create Roles and Assign Permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'manage users', 'manage roles', 'manage vendors', 'manage products',
            'manage bookings', 'manage payouts', 'view analytics', 'manage advertisements'
        ]);

        $vendorRole = Role::firstOrCreate(['name' => 'vendor']);
        $vendorRole->givePermissionTo([
            'view vendor dashboard', 'create product', 'edit own product', 'delete own product',
            'view own bookings', 'update booking status', 'view own analytics'
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->givePermissionTo([
            'view customer dashboard', 'create booking', 'cancel own booking', 'write review'
        ]);

        // 4. Create Dummy Users for Testing
        $commonPassword = Hash::make('password');

        // --- Admin User ---
        $admin = User::firstOrCreate(
            ['email' => 'admin@rental.com'],
            [
                'name' => 'Platform Admin',
                'password' => $commonPassword,
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // --- Vendor User ---
        $vendor = User::firstOrCreate(
            ['email' => 'vendor@rental.com'],
            [
                'name' => 'Test Vendor',
                'password' => $commonPassword,
                'role' => UserRole::VENDOR,
                'email_verified_at' => now(),
                'phone' => '9876543210',
            ]
        );
        $vendor->assignRole('vendor');

        // --- Customer User ---
        $customer = User::firstOrCreate(
            ['email' => 'customer@rental.com'],
            [
                'name' => 'Test Customer',
                'password' => $commonPassword,
                'role' => UserRole::CUSTOMER,
                'email_verified_at' => now(),
                'phone' => '9988776655',
            ]
        );
        $customer->assignRole('customer');

        $this->command->info('✅ Roles, Permissions, and Dummy Users created successfully!');
        $this->command->info('📧 Admin: admin@rental.com / password');
        $this->command->info('📧 Vendor: vendor@rental.com / password');
        $this->command->info('📧 Customer: customer@rental.com / password');
    }
}
