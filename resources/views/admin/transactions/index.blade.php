@extends('layouts.admin')

@section('title', 'Razorpay Transactions')
@section('header_title', 'Razorpay Transactions')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card border-l-4 border-green-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Captured Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($stats['captured_total'], 2) }}</p>
            </div>
            <div class="card border-l-4 border-blue-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Captured Payments</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['captured_count'] }}</p>
            </div>
            <div class="card border-l-4 border-amber-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Pending / Created</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['pending_count'] }}</p>
            </div>
            <div class="card border-l-4 border-red-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Failed</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['failed_count'] }}</p>
            </div>
        </div>

        <div class="card">
            <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order ID, Payment ID, Vendor..."
                    class="md:col-span-2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option value="">All Statuses</option>
                    @foreach (['captured', 'created', 'failed', 'refunded'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn-secondary flex-1">Filter</button>
                    <a href="{{ route('admin.transactions.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Purpose</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Razorpay IDs</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount (Incl. GST)</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($transactions as $txn)
                            @php
                                $colors = [
                                    'captured' => 'bg-green-100 text-green-800',
                                    'created' => 'bg-amber-100 text-amber-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'refunded' => 'bg-purple-100 text-purple-800',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $txn->created_at->format('d M Y, h:i A') }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $txn->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ $txn->user->email ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-700 capitalize">
                                    <span class="font-semibold">{{ $txn->notes['purpose'] ?? class_basename($txn->payable_type ?? 'payment') }}</span>
                                    @if (!empty($txn->notes['plan_name']))
                                        <div class="text-gray-500">{{ $txn->notes['plan_name'] }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-700">
                                    <div>Ord: {{ $txn->razorpay_order_id ?? '-' }}</div>
                                    <div>Pay: {{ $txn->razorpay_payment_id ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-gray-900">₹{{ number_format($txn->total_amount, 2) }}</p>
                                    <p class="text-[11px] text-gray-500">Base ₹{{ number_format($txn->amount, 2) }} + GST ₹{{ number_format($txn->tax_amount, 2) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $colors[$txn->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($txn->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">No Razorpay transactions recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
@endsection
