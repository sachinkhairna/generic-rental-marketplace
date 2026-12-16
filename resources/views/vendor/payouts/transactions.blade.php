@extends('layouts.vendor')

@section('title', 'Transaction History')
@section('header_title', 'Transaction History')
@section('header_subtitle', 'Detailed record of all your earnings, withdrawals, and fees.')

@section('content')
    <div class="space-y-6">

        {{-- Back Button & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <a href="{{ route('vendor.payouts.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Wallet
            </a>
            <button class="btn-secondary inline-flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export Statement (CSV)
            </button>
        </div>

        {{-- Summary Cards for Selected Period --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card bg-gradient-to-br from-green-50 to-emerald-50 border-green-200 p-4">
                <p class="text-sm text-green-800 font-medium">Total Credits (Inflow)</p>
                <p class="text-2xl font-bold text-green-900 mt-1">₹45,500</p>
                <p class="text-xs text-green-700 mt-1">From bookings & refunds</p>
            </div>
            <div class="card bg-gradient-to-br from-red-50 to-rose-50 border-red-200 p-4">
                <p class="text-sm text-red-800 font-medium">Total Debits (Outflow)</p>
                <p class="text-2xl font-bold text-red-900 mt-1">₹12,500</p>
                <p class="text-xs text-red-700 mt-1">Withdrawals & platform fees</p>
            </div>
            <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200 p-4">
                <p class="text-sm text-blue-800 font-medium">Net Change</p>
                <p class="text-2xl font-bold text-blue-900 mt-1">+33,000</p>
                <p class="text-xs text-blue-700 mt-1">This month's growth</p>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="card p-4">
            <form action="{{ route('vendor.payouts.transactions') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Date Range -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Date Range</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="block w-full px-3 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Transaction Type -->
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Transaction Type</label>
                    <select name="type" class="block w-full px-3 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="credit" {{ request('type') == 'credit' ? 'selected' : '' }}>Credit (Earnings)</option>
                        <option value="debit" {{ request('type') == 'debit' ? 'selected' : '' }}>Debit (Withdrawal/Fee)</option>
                    </select>
                </div>

                <!-- Search/Submit -->
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full">Apply Filters</button>
                </div>
            </form>
        </div>

        {{-- Transactions Table --}}
        <div class="card overflow-hidden p-0">
            @if(count($transactions) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaction ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Balance</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($transactions as $txn)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-mono font-medium text-gray-900">{{ $txn['id'] }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($txn['date'])->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($txn['date'])->format('h:i A') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-gray-900">{{ $txn['description'] }}</p>
                                        @if($txn['type'] === 'credit' && str_contains($txn['description'], 'Booking'))
                                            <p class="text-xs text-blue-600 hover:underline cursor-pointer">View Booking →</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($txn['type'] === 'credit')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                </svg>
                                                Credit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                </svg>
                                                Debit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-bold {{ $txn['type'] === 'credit' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $txn['type'] === 'credit' ? '+' : '-' }}₹{{ number_format($txn['amount']) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900">₹{{ number_format($txn['balance']) }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Completed
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <span class="text-sm text-gray-700">Showing <span class="font-medium">1</span> to <span class="font-medium">10</span> of <span class="font-medium">42</span> transactions</span>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
                        <button class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Next</button>
                    </div>
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No transactions found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your filters or date range.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
