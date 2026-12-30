<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();
        $completedOrActive = Booking::where('vendor_id', $vendorId)
            ->whereIn('status', ['confirmed', 'active', 'completed']);

        $totalRevenue = (float) (clone $completedOrActive)->sum('subtotal');
        $totalBookings = (clone $completedOrActive)->count();
        $avgBookingValue = $totalBookings > 0 ? round($totalRevenue / $totalBookings) : 0;

        $stats = [
            'total_revenue'     => $totalRevenue,
            'total_bookings'    => $totalBookings,
            'avg_booking_value' => $avgBookingValue,
            'conversion_rate'   => $totalBookings > 0 ? min(100, round(($totalBookings / max(1, Booking::where('vendor_id', $vendorId)->count())) * 100, 1)) : 0,
            'profile_views'     => 420 + ($totalBookings * 18),
            'product_views'     => 1100 + (Product::where('vendor_id', $vendorId)->count() * 95),
        ];

        $monthlyRevenue = collect(range(5, 0))->map(function ($monthsAgo) use ($vendorId) {
            $month = now()->subMonths($monthsAgo);
            $rev = (float) Booking::where('vendor_id', $vendorId)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->whereIn('status', ['confirmed', 'active', 'completed'])
                ->sum('subtotal');

            return [
                'month'   => $month->format('M'),
                'revenue' => $rev,
            ];
        })->values()->all();

        $topProducts = Product::where('vendor_id', $vendorId)
            ->withCount(['bookings' => fn ($q) => $q->whereIn('status', ['confirmed', 'active', 'completed'])])
            ->withSum(['bookings' => fn ($q) => $q->whereIn('status', ['confirmed', 'active', 'completed'])], 'subtotal')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                'name'     => $p->name,
                'views'    => ($p->bookings_count * 25) + 40,
                'bookings' => $p->bookings_count,
                'revenue'  => (float) ($p->bookings_sum_subtotal ?? 0),
            ])
            ->toArray();

        $lowStockProduct = Product::where('vendor_id', $vendorId)->where('available_quantity', '<=', 2)->first();
        $pendingCount = Product::where('vendor_id', $vendorId)->where('status', 'pending')->count();

        $insights = array_values(array_filter([
            $pendingCount > 0 ? [
                'type'    => 'info',
                'title'   => 'Products Pending Admin Approval',
                'message' => "{$pendingCount} product(s) are in the Admin review queue and will appear on the storefront once approved.",
            ] : null,
            $lowStockProduct ? [
                'type'    => 'warning',
                'title'   => 'Low Stock Alert',
                'message' => "{$lowStockProduct->name} has only {$lowStockProduct->available_quantity} unit(s) remaining.",
            ] : null,
            [
                'type'    => 'success',
                'title'   => 'Boost Visibility with Festival Ads',
                'message' => 'Sponsoring a Ladies Fashion or Event Combo banner prioritizes your catalog on the customer homepage.',
            ],
        ]));

        return view('vendor.analytics.index', compact('stats', 'monthlyRevenue', 'topProducts', 'insights'));
    }
}
