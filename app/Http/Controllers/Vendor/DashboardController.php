<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use App\Services\PlanQuotaService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(PlanQuotaService $quotaService)
    {
        $vendor = Auth::user();
        $planState = $quotaService->getVendorPlanState($vendor);
        $commissionRate = $planState['commission_rate'];

        $startOfMonth = now()->copy()->startOfMonth();
        $vendorBookingsQuery = Booking::where('vendor_id', $vendor->id);

        $monthlyRevenue = (float) (clone $vendorBookingsQuery)
            ->where('created_at', '>=', $startOfMonth)
            ->whereIn('status', ['confirmed', 'active', 'completed'])
            ->sum('subtotal');

        $platformCommission = round($monthlyRevenue * ($commissionRate / 100), 2);
        $netPayout = max(0, $monthlyRevenue - $platformCommission);

        $stats = [
            'profile_views'      => 1245 + ($planState['products_count'] * 35),
            'total_products'     => $planState['products_count'],
            'active_bookings'    => (clone $vendorBookingsQuery)->whereIn('status', ['confirmed', 'active'])->count(),
            'pending_requests'   => (clone $vendorBookingsQuery)->where('status', 'pending')->count(),
            'monthly_revenue'    => $monthlyRevenue,
            'platform_commission'=> $platformCommission,
            'commission_rate'    => $commissionRate,
            'net_payout'         => $netPayout,
        ];

        $recentBookings = Booking::where('vendor_id', $vendor->id)
            ->with(['customer:id,name', 'product:id,name'])
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($b) => [
                'id'            => $b->booking_number,
                'customer_name' => $b->customer?->name ?? 'Customer',
                'product_name'  => $b->product?->name ?? 'Product',
                'amount'        => (float) $b->total_amount,
                'status'        => $b->status,
                'date'          => $b->created_at?->format('Y-m-d'),
            ])
            ->toArray();

        $topProducts = Product::where('vendor_id', $vendor->id)
            ->withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(4)
            ->get()
            ->map(fn ($p) => [
                'name'     => $p->name,
                'views'    => ($p->bookings_count * 24) + 50,
                'bookings' => $p->bookings_count,
            ])
            ->toArray();

        $alerts = $planState['alert'];

        return view('vendor.dashboard', compact('stats', 'recentBookings', 'topProducts', 'alerts', 'planState'));
    }
}
