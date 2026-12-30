<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Booking;
use App\Models\Advertisement;
use App\Models\Lead; // Assuming you have a Lead model
use App\Models\Category;
use App\Models\PaymentTransaction;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with dynamic stats.
     */
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();

        // ==========================================
        // 1. Pending Approvals Stats
        // ==========================================
        $pendingStats = [
            'vendors'  => User::where('role', 'vendor')->where('status', 'pending')->count(),
            'products' => Product::where('status', 'pending')->count(),
            'ads'      => Advertisement::where('status', 'pending')->count(),
        ];

        // ==========================================
        // 2. Main Platform Stats (This Month)
        // ==========================================
        // Note: Adjust 'total_amount' and 'platform_fee' if your Booking model uses different column names
        $platformStats = [
            'gmv'            => Booking::where('created_at', '>=', $startOfMonth)->sum('total_amount') ?? 0,
            'revenue'        => Booking::where('created_at', '>=', $startOfMonth)->sum('platform_fee') ?? 0,
            'bookings'       => Booking::where('created_at', '>=', $startOfMonth)->count(),
            'active_vendors' => User::where('role', 'vendor')->where('status', 'active')->count(),
        ];

        // ==========================================
        // 3. Revenue Streams Data (This Month)
        // ==========================================
                $commission = Booking::where('created_at', '>=', $startOfMonth)->sum('platform_fee') ?? 0;

        $adRevenue = 0;
        $subscriptionRevenue = 0;

        if (Schema::hasTable('payment_transactions')) {
            $subscriptionRevenue = PaymentTransaction::where('created_at', '>=', $startOfMonth)
                ->where('status', 'captured')
                ->where('payable_type', \App\Models\VendorSubscription::class)
                ->sum('total_amount') ?? 0;

            $adRevenue = PaymentTransaction::where('created_at', '>=', $startOfMonth)
                ->where('status', 'captured')
                ->where('payable_type', Advertisement::class)
                ->sum('total_amount') ?? 0;
        } elseif (Schema::hasColumn('advertisements', 'amount')) {
            $adRevenue = Advertisement::where('created_at', '>=', $startOfMonth)
                ->whereIn('status', ['active', 'completed'])
                ->sum('amount') ?? 0;
        }

        // Leads don't have an 'amount' column, they use vendor credits. Set to 0.
        $leadRevenue = 0;

        $totalRevenue = $commission + $adRevenue + $subscriptionRevenue + $leadRevenue;

        // Helper to calculate percentage safely (avoid division by zero)
        $calcPercentage = fn($amount) => $totalRevenue > 0 ? round(($amount / $totalRevenue) * 100) : 0;

        $revenueStreams = [
            ['name' => 'Rental Commission', 'amount' => $commission, 'color' => 'blue', 'percentage' => $calcPercentage($commission)],
            ['name' => 'Advertisements', 'amount' => $adRevenue, 'color' => 'purple', 'percentage' => $calcPercentage($adRevenue)],
            ['name' => 'Vendor Subscriptions', 'amount' => $subscriptionRevenue, 'color' => 'green', 'percentage' => $calcPercentage($subscriptionRevenue)],
            ['name' => 'Lead Generation', 'amount' => $leadRevenue, 'color' => 'red', 'percentage' => $calcPercentage($leadRevenue)],
        ];

        // ==========================================
        // 4. Recent Activity Feed
        // ==========================================
        $recentActivity = [];

        // Recent Vendor Registrations
        $recentVendors = User::where('role', 'vendor')->latest()->take(2)->get();
        foreach ($recentVendors as $vendor) {
            $recentActivity[] = [
                'type'   => $vendor->status === 'pending' ? 'warning' : 'success',
                'title'  => $vendor->status === 'pending' ? 'New Vendor Pending Approval' : 'New Vendor Approved',
                'desc'   => "{$vendor->name} • {$vendor->created_at->diffForHumans()}",
                'action' => $vendor->status === 'pending' ? 'Review' : null,
            ];
        }

        // Recent Moderation Reports
        $recentReports = Report::latest()->take(2)->get();
        foreach ($recentReports as $report) {
            $recentActivity[] = [
                'type'   => 'danger',
                'title'  => 'User Report: ' . $report->reason,
                'desc'   => "Target: " . class_basename($report->reportable_type) . " #{$report->reportable_id} • {$report->created_at->diffForHumans()}",
                'action' => $report->status === 'pending' ? 'Action' : null,
            ];
        }

        // Keep only the 4 most recent items (In production, consider using spatie/laravel-activitylog)
        $recentActivity = array_slice($recentActivity, 0, 4);


        // ==========================================
        // 5. Top Categories & Cities (This Month)
        // ==========================================

        // Top Categories based on actual bookings
        $topCategoriesRaw = DB::table('bookings')
            ->join('products', 'bookings.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('bookings.created_at', '>=', $startOfMonth)
            ->select('categories.name', DB::raw('count(bookings.id) as bookings_count'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('bookings_count')
            ->take(4)
            ->get();

        $topCategories = $topCategoriesRaw->map(fn($item) => [
            'name' => $item->name,
            'bookings' => $item->bookings_count
        ]);

        // Top Cities based on Vendor location and booking revenue
        $topCitiesRaw = DB::table('bookings')
            ->join('products', 'bookings.product_id', '=', 'products.id')
            ->join('users', 'products.vendor_id', '=', 'users.id')
            ->where('bookings.created_at', '>=', $startOfMonth)
            ->whereNotNull('users.city_id')
            ->select('users.city_id as name', DB::raw('sum(bookings.total_amount) as revenue'))
            ->groupBy('users.city_id')
            ->orderByDesc('revenue')
            ->take(4)
            ->get();

        $topCities = $topCitiesRaw->map(fn($item) => [
            'name' => $item->name,
            'revenue' => $item->revenue
        ]);


        // ==========================================
        // Return View
        // ==========================================
        return view('admin.dashboard', compact(
            'pendingStats',
            'platformStats',
            'revenueStreams',
            'recentActivity',
            'topCategories',
            'topCities'
        ));
    }
}
