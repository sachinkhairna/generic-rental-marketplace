@extends('layouts.vendor')

@section('title', 'Payouts & Wallet')
@section('header_title', 'Payouts & Wallet')
@section('header_subtitle', 'Track your earnings and manage withdrawals.')

@section('content')
    <div class="space-y-6">
        {{-- Wallet Balance Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-gradient-to-br from-green-500 to-emerald-600 text-white">
                <p class="text-sm text-green-100">Available Balance</p>
                <p class="text-3xl font-bold mt-2">₹{{ number_format($wallet['available_balance']) }}</p>
                <button class="mt-4 bg-white text-green-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-50 transition">
                    Withdraw Now
                </button>
            </div>

            <div class="card bg-gradient-to-br from-amber-500 to-orange-600 text-white">
                <p class="text-sm text-amber-100">Pending Balance</p>
                <p class="text-3xl font-bold mt-2">₹{{ number_format($wallet['pending_balance']) }}</p>
                <p class="text-xs text-amber-100 mt-2">Releases in 7 days</p>
            </div>

            <div class="card bg-gradient-to-br from-blue-500 to-indigo-600 text-white">
                <p class="text-sm text-blue-100">Total Earned</p>
                <p class="text-3xl font-bold mt-2">₹{{ number_format($wallet['total_earned']) }}</p>
                <p class="text-xs text-blue-100 mt-2">Lifetime earnings</p>
            </div>

            <div class="card bg-gradient-to-br from-purple-500 to-pink-600 text-white">
                <p class="text-sm text-purple-100">Total Withdrawn</p>
                <p class="text-3xl font-bold mt-2">₹{{ number_format($wallet['total_withdrawn']) }}</p>
                <p class="text-xs text-purple-100 mt-2">To your bank/UPI</p>
            </div>
        </div>

        {{-- Recent Payouts --}}
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Recent Payouts</h3>
                <a href="{{ route('vendor.payouts.transactions') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">View All Transactions →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Payout ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentPayouts as $payout)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $payout['id'] }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($payout['amount']) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $payout['date'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $payout['method'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $payout['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($payout['status']) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bank Details --}}
        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Bank Account Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Account Holder</p>
                    <p class="text-sm font-semibold text-gray-900">Test Vendor</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Account Number</p>
                    <p class="text-sm font-semibold text-gray-900">XXXX XXXX 1234</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">IFSC Code</p>
                    <p class="text-sm font-semibold text-gray-900">HDFC0001234</p>
                </div>
            </div>
            <button class="mt-4 btn-secondary">Update Bank Details</button>
        </div>
    </div>
@endsection