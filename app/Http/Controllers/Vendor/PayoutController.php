<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class PayoutController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();

        $completedEarnings = (float) Booking::where('vendor_id', $vendorId)
            ->where('status', 'completed')
            ->sum('vendor_payout');

        $pendingEarnings = (float) Booking::where('vendor_id', $vendorId)
            ->whereIn('status', ['pending', 'confirmed', 'active'])
            ->sum('vendor_payout');

        $wallet = [
            'available_balance' => $completedEarnings,
            'pending_balance'   => $pendingEarnings,
            'total_earned'      => $completedEarnings + $pendingEarnings,
            'total_withdrawn'   => 0,
        ];

        $recentPayouts = Booking::where('vendor_id', $vendorId)
            ->with('product:id,name')
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($b) => [
                'id'     => $b->booking_number,
                'amount' => (float) $b->vendor_payout,
                'date'   => $b->created_at?->format('Y-m-d'),
                'status' => $b->status === 'completed' ? 'completed' : 'pending',
                'method' => strtoupper($b->payment_method ?? 'RAZORPAY'),
            ])
            ->toArray();

        $vendor = Auth::user();

        return view('vendor.payouts.index', compact('wallet', 'recentPayouts', 'vendor'));
    }

    public function transactions()
    {
        $vendorId = Auth::id();
        $running = 0.0;

        $transactions = Booking::where('vendor_id', $vendorId)
            ->with('product:id,name')
            ->orderBy('created_at')
            ->get()
            ->map(function ($b) use (&$running) {
                $amt = (float) $b->vendor_payout;
                $running += $amt;
                return [
                    'id'          => $b->booking_number,
                    'type'        => 'credit',
                    'amount'      => $amt,
                    'description' => ($b->product?->name ?? 'Booking') . ' (' . ucfirst($b->status) . ')',
                    'date'        => $b->created_at?->format('Y-m-d'),
                    'balance'     => $running,
                ];
            })
            ->reverse()
            ->values()
            ->toArray();

        return view('vendor.payouts.transactions', compact('transactions'));
    }
}
