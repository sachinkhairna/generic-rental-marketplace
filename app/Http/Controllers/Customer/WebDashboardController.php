<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Coupon;
use App\Services\CouponValidationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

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

        $availableCoupons = Schema::hasTable('coupons')
            ? Coupon::active()->forContext(CouponValidationService::CONTEXT_BOOKING)->count()
            : 0;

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

    public function cancelBooking($id)
    {
        $booking = Booking::where('customer_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $booking->update([
            'status' => 'cancelled',
            'rejection_reason' => 'Cancelled by customer before confirmation.',
        ]);

        return back()->with('success', "Booking {$booking->booking_number} has been cancelled.");
    }

    public function downloadInvoice($id)
    {
        $booking = Booking::where('customer_id', auth()->id())
            ->with(['customer', 'vendor', 'product'])
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vendor.bookings.invoice', compact('booking'));
        return $pdf->download('Invoice-' . $booking->booking_number . '.pdf');
    }
}
