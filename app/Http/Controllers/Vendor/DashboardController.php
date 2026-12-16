<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendor; // किंवा dummy vendor data

        // 📊 Dummy Static Data for Vendor Success Dashboard
        $stats = [
            'profile_views'      => 1245,
            'total_products'     => 18,
            'active_bookings'    => 5,
            'pending_requests'   => 3,
            'monthly_revenue'    => 45500,
            'platform_commission'=> 6825, // 15% of revenue
            'net_payout'         => 38675,
        ];

        // 📅 Recent Bookings
        $recentBookings = [
            [
                'id'            => 'BK-10234',
                'customer_name' => 'Rahul Patil',
                'product_name'  => 'Premium Wedding Chairs (500 pcs)',
                'amount'        => 15000,
                'status'        => 'pending', // pending, confirmed, active, completed, cancelled
                'date'          => '2026-08-22',
            ],
            [
                'id'            => 'BK-10231',
                'customer_name' => 'Sneha Desai',
                'product_name'  => 'DSLR Camera with Lens Kit',
                'amount'        => 2500,
                'status'        => 'confirmed',
                'date'          => '2026-08-20',
            ],
            [
                'id'            => 'BK-10228',
                'customer_name' => 'Amit Shah',
                'product_name'  => 'LED Wall 10x8 ft',
                'amount'        => 12000,
                'status'        => 'active',
                'date'          => '2026-08-18',
            ],
            [
                'id'            => 'BK-10215',
                'customer_name' => 'Priya Mehta',
                'product_name'  => 'Decorative Lights & Props',
                'amount'        => 3500,
                'status'        => 'completed',
                'date'          => '2026-08-10',
            ],
        ];

        // 🏆 Top Performing Products
        $topProducts = [
            ['name' => 'Premium Wedding Chairs', 'views' => 450, 'bookings' => 12],
            ['name' => 'DSLR Camera Kit', 'views' => 320, 'bookings' => 8],
            ['name' => 'LED Wall 10x8 ft', 'views' => 210, 'bookings' => 5],
        ];

        // 🔔 Alerts / Notifications
        $alerts = [
            'type' => 'warning',
            'message' => 'Your "Basic" subscription expires in 5 days. Upgrade to "Pro" for better visibility.',
        ];

        return view('vendor.dashboard', compact('stats', 'recentBookings', 'topProducts', 'alerts'));
    }
}
