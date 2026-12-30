<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            // Customer Booking Coupons
            [
                'code' => 'WELCOME100',
                'name' => 'First Rental Welcome Bonus',
                'type' => 'First Booking',
                'applicable_to' => 'customer_booking',
                'discount_type' => 'fixed_amount',
                'discount_value' => 100.00,
                'min_order_amount' => 500.00,
                'max_discount_amount' => null,
                'usage_limit' => 500,
                'per_user_limit' => 1,
                'first_order_only' => true,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
                'description' => 'Flat ₹100 off on your first rental booking of ₹500 or more.',
            ],
            [
                'code' => 'EVENT20',
                'name' => 'Grand Event 20% Off',
                'type' => 'Festival',
                'applicable_to' => 'customer_booking',
                'discount_type' => 'percentage',
                'discount_value' => 20.00,
                'min_order_amount' => 2000.00,
                'max_discount_amount' => 1000.00,
                'usage_limit' => 300,
                'per_user_limit' => 2,
                'first_order_only' => false,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(3)->toDateString(),
                'status' => 'active',
                'description' => '20% off (up to ₹1,000) on event & bulk rentals above ₹2,000.',
            ],
            [
                'code' => 'FREEDEL',
                'name' => 'Free Doorstep Delivery',
                'type' => 'Custom',
                'applicable_to' => 'customer_booking',
                'discount_type' => 'free_delivery',
                'discount_value' => 0.00,
                'min_order_amount' => 1000.00,
                'max_discount_amount' => null,
                'usage_limit' => 250,
                'per_user_limit' => 2,
                'first_order_only' => false,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(4)->toDateString(),
                'status' => 'active',
                'description' => 'Zero delivery charges on doorstep delivery orders above ₹1,000.',
            ],

            // Vendor Subscription Plan Coupons
            [
                'code' => 'TRIAL20',
                'name' => 'Trial-to-Paid 20% Off',
                'type' => 'Vendor',
                'applicable_to' => 'subscription_plan',
                'discount_type' => 'percentage',
                'discount_value' => 20.00,
                'min_order_amount' => 400.00,
                'max_discount_amount' => 500.00,
                'usage_limit' => 200,
                'per_user_limit' => 1,
                'first_order_only' => true,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
                'description' => '20% off (up to ₹500) on your first Basic, Pro, or Premium vendor plan.',
            ],
            [
                'code' => 'PRO300',
                'name' => 'Pro & Premium Upgrade Saver',
                'type' => 'Vendor',
                'applicable_to' => 'subscription_plan',
                'discount_type' => 'fixed_amount',
                'discount_value' => 300.00,
                'min_order_amount' => 900.00,
                'max_discount_amount' => null,
                'usage_limit' => 150,
                'per_user_limit' => 1,
                'first_order_only' => false,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(4)->toDateString(),
                'status' => 'active',
                'description' => 'Flat ₹300 off on Pro or Premium vendor subscription plans.',
            ],

            // Vendor Advertisement Package Coupons
            [
                'code' => 'FIRSTAD50',
                'name' => 'First Ad Campaign 50% Off',
                'type' => 'Welcome',
                'applicable_to' => 'advertisement_package',
                'discount_type' => 'percentage',
                'discount_value' => 50.00,
                'min_order_amount' => 400.00,
                'max_discount_amount' => 500.00,
                'usage_limit' => 200,
                'per_user_limit' => 1,
                'first_order_only' => true,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
                'description' => '50% off (up to ₹500) on your very first Advertisement package purchase.',
            ],
            [
                'code' => 'BOOST25',
                'name' => 'Seasonal Ad Boost 25% Off',
                'type' => 'Festival',
                'applicable_to' => 'advertisement_package',
                'discount_type' => 'percentage',
                'discount_value' => 25.00,
                'min_order_amount' => 499.00,
                'max_discount_amount' => 750.00,
                'usage_limit' => 200,
                'per_user_limit' => 2,
                'first_order_only' => false,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(3)->toDateString(),
                'status' => 'active',
                'description' => 'Save 25% (up to ₹750) on Featured Product, Category Banner, or Homepage Ads.',
            ],

            // Platform-Wide Coupon
            [
                'code' => 'RENTAL10',
                'name' => 'All-Access 10% Discount',
                'type' => 'Custom',
                'applicable_to' => 'all',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'min_order_amount' => 300.00,
                'max_discount_amount' => 500.00,
                'usage_limit' => 500,
                'per_user_limit' => 2,
                'first_order_only' => false,
                'discount_funded_by' => 'platform',
                'start_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
                'description' => '10% off (up to ₹500) on customer bookings, vendor plans, or ad packages.',
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }
}
