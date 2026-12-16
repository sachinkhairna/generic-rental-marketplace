<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => 45500,
            'total_bookings' => 24,
            'avg_booking_value' => 1896,
            'conversion_rate' => 12.5,
            'profile_views' => 1245,
            'product_views' => 3420,
        ];

        $monthlyRevenue = [
            ['month' => 'Jan', 'revenue' => 25000],
            ['month' => 'Feb', 'revenue' => 32000],
            ['month' => 'Mar', 'revenue' => 28000],
            ['month' => 'Apr', 'revenue' => 45000],
            ['month' => 'May', 'revenue' => 38000],
            ['month' => 'Jun', 'revenue' => 52000],
            ['month' => 'Jul', 'revenue' => 48000],
            ['month' => 'Aug', 'revenue' => 45500],
        ];

        $topProducts = [
            ['name' => 'Wedding Chairs', 'views' => 450, 'bookings' => 12, 'revenue' => 18000],
            ['name' => 'DSLR Camera', 'views' => 320, 'bookings' => 8, 'revenue' => 12000],
            ['name' => 'LED Wall', 'views' => 210, 'bookings' => 5, 'revenue' => 15000],
        ];

        $insights = [
            ['type' => 'success', 'title' => 'Peak Booking Time', 'message' => 'Your bookings peak on weekends. Consider weekend promotions.'],
            ['type' => 'info', 'title' => 'Price Suggestion', 'message' => 'Your Wedding Chairs are priced 15% below market average.'],
            ['type' => 'warning', 'title' => 'Low Stock Alert', 'message' => 'DSLR Camera Kit has only 2 units left.'],
        ];

        return view('vendor.analytics.index', compact('stats', 'monthlyRevenue', 'topProducts', 'insights'));
    }
}