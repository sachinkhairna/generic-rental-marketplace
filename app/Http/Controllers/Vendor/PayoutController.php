<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;

class PayoutController extends Controller
{
    public function index()
    {
        $wallet = [
            'available_balance' => 38675,
            'pending_balance' => 12500,
            'total_earned' => 156000,
            'total_withdrawn' => 117325,
        ];

        $recentPayouts = [
            ['id' => 'PO-2026-001', 'amount' => 25000, 'date' => '2026-08-01', 'status' => 'completed', 'method' => 'Bank Transfer'],
            ['id' => 'PO-2026-002', 'amount' => 18500, 'date' => '2026-07-01', 'status' => 'completed', 'method' => 'UPI'],
            ['id' => 'PO-2026-003', 'amount' => 12500, 'date' => '2026-08-20', 'status' => 'pending', 'method' => 'Bank Transfer'],
        ];

        return view('vendor.payouts.index', compact('wallet', 'recentPayouts'));
    }

    public function transactions()
    {
        $transactions = [
            ['id' => 'TXN-001', 'type' => 'credit', 'amount' => 15000, 'description' => 'Booking BK-10234', 'date' => '2026-08-20', 'balance' => 38675],
            ['id' => 'TXN-002', 'type' => 'debit', 'amount' => 25000, 'description' => 'Withdrawal to Bank', 'date' => '2026-08-01', 'balance' => 23675],
            ['id' => 'TXN-003', 'type' => 'credit', 'amount' => 12000, 'description' => 'Booking BK-10228', 'date' => '2026-08-18', 'balance' => 48675],
        ];

        return view('vendor.payouts.transactions', compact('transactions'));
    }
}