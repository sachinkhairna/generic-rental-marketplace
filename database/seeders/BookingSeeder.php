<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use App\Models\Product; // जर Product model असेल तर
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing users (from RoleAndPermissionSeeder)
        $customer = User::where('role', 'customer')->first();
        $vendor = User::where('role', 'vendor')->first();

        // Fallback IDs if users don't exist yet
        $customerId = $customer ? $customer->id : 3;
        $vendorId = $vendor ? $vendor->id : 2;
        $productId = 1; // Assume product ID 1 exists, or adjust as needed

        $bookings = [
            [
                'booking_number' => 'BK-10234',
                'customer_id' => $customerId,
                'vendor_id' => $vendorId,
                'product_id' => $productId,
                'rental_type' => 'event_based',
                'start_date' => '2026-08-25',
                'end_date' => '2026-08-27',
                'quantity' => 500,
                'price_per_unit' => 15.00,
                'subtotal' => 7500.00,
                'security_deposit' => 5000.00,
                'delivery_charge' => 500.00,
                'platform_fee' => 1000.00,
                'tax_amount' => 1350.00,
                'discount_amount' => 350.00,
                'total_amount' => 15000.00,
                'vendor_payout' => 12500.00,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'UPI',
                'transaction_id' => 'TXN123456789',
                'delivery_address' => 'Wedding Venue, Ring Road, Surat',
                'delivery_latitude' => 21.1959,
                'delivery_longitude' => 72.8302,
                'scheduled_time' => '2026-08-25 09:00:00',
                'delivery_notes' => 'Please deliver before 10 AM. Contact venue manager at +91 98765 11111',
            ],
            [
                'booking_number' => 'BK-10231',
                'customer_id' => $customerId,
                'vendor_id' => $vendorId,
                'product_id' => $productId,
                'rental_type' => 'daily',
                'start_date' => '2026-08-22',
                'end_date' => '2026-08-23',
                'quantity' => 1,
                'price_per_unit' => 1500.00,
                'subtotal' => 3000.00,
                'security_deposit' => 5000.00,
                'delivery_charge' => 200.00,
                'platform_fee' => 300.00,
                'tax_amount' => 540.00,
                'discount_amount' => 0.00,
                'total_amount' => 8740.00,
                'vendor_payout' => 7200.00,
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'Card',
                'transaction_id' => 'TXN987654321',
                'paid_at' => now()->subDays(2),
                'delivery_address' => '123, Green Park Society, Near City Mall, Surat - 395007',
                'delivery_latitude' => 21.1702,
                'delivery_longitude' => 72.8311,
                'scheduled_time' => '2026-08-22 10:00:00',
            ],
            [
                'booking_number' => 'BK-10228',
                'customer_id' => $customerId,
                'vendor_id' => $vendorId,
                'product_id' => $productId,
                'rental_type' => 'event_based',
                'start_date' => '2026-08-21',
                'end_date' => '2026-08-21',
                'quantity' => 1,
                'price_per_unit' => 12000.00,
                'subtotal' => 12000.00,
                'security_deposit' => 10000.00,
                'delivery_charge' => 1000.00,
                'platform_fee' => 1500.00,
                'tax_amount' => 2160.00,
                'discount_amount' => 0.00,
                'total_amount' => 24660.00,
                'vendor_payout' => 20000.00,
                'status' => 'active',
                'payment_status' => 'paid',
                'payment_method' => 'Net Banking',
                'transaction_id' => 'TXN456789123',
                'paid_at' => now()->subDays(5),
                'delivery_address' => 'Exhibition Ground, Surat',
                'scheduled_time' => '2026-08-21 08:00:00',
            ],
        ];

        foreach ($bookings as $bookingData) {
            Booking::updateOrCreate(
                ['booking_number' => $bookingData['booking_number']],
                $bookingData
            );
        }

        $this->command->info('✅ Booking dummy data seeded successfully!');
    }
}
