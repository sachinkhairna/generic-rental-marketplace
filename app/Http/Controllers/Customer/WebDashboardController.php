<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class WebDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. Booking Stats (Optimized with single queries)
        $stats = [
            'total_bookings' => Booking::where('customer_id', $user->id)->count(),
            'active_bookings' => Booking::where('customer_id', $user->id)->whereIn('status', ['pending', 'confirmed', 'active'])->count(),
            'completed_bookings' => Booking::where('customer_id', $user->id)->where('status', 'completed')->count(),
        ];

        // 2. Recent Bookings (Eager load relationships to prevent N+1 queries)
        $recentBookings = Booking::where('customer_id', $user->id)
            ->with([
                'product:id,name,images',
                'vendor:id,name'
            ])
            ->latest()
            ->take(5)
            ->get();

        // 3. User-specific stats (Safe fallbacks with ??)
        $walletBalance = $user->wallet_balance ?? 0;
        $loyaltyPoints = $user->loyalty_points ?? 0;

        // TODO: Replace with actual Coupon model query when implemented
        // $availableCoupons = Coupon::where('user_id', $user->id)->where('is_used', false)->count();
        $availableCoupons = 3;

        return view('customer.dashboard', compact(
            'stats',
            'recentBookings',
            'walletBalance',
            'loyaltyPoints',
            'availableCoupons'
        ));
    }

    public function bookings()
    {
        $user = auth()->user();

        // Paginated and eager-loaded for fast performance
        $bookings = Booking::where('customer_id', $user->id)
            ->with([
                'product:id,name,images,category_id',
                'product.category:id,name',
                'vendor:id,name'
            ])
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function wallet()
    {
        $user = auth()->user();
        $balance = $user->wallet_balance ?? 0;

        // TODO: Fetch actual transactions from WalletTransaction model
        // $transactions = WalletTransaction::where('user_id', $user->id)->latest()->paginate(10);
        $transactions = collect([]);

        return view('customer.wallet', compact('balance', 'transactions'));
    }
    public function showBooking($id)
{
    $user = auth()->user();

    // Fetch booking and ensure it belongs to the logged-in customer
    $booking = Booking::where('customer_id', $user->id)
        ->with(['product:id,name,images,category_id', 'product.category:id,name', 'vendor:id,name,phone'])
        ->findOrFail($id);

    return view('customer.bookings.show', compact('booking'));
}
}
