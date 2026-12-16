@extends('layouts.admin')

@section('title', 'All Bookings')
@section('header_title', 'Platform Bookings')

@section('content')
    <div class="space-y-6">
        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">Completed</p>
                <p class="text-2xl font-bold text-green-900">{{ number_format($stats['completed']) }}</p>
            </div>
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Active / Confirmed</p>
                <p class="text-2xl font-bold text-blue-900">{{ number_format($stats['active']) }}</p>
            </div>
            <div class="card bg-amber-50 border-amber-200">
                <p class="text-sm text-amber-800">Pending</p>
                <p class="text-2xl font-bold text-amber-900">{{ number_format($stats['pending']) }}</p>
            </div>
            <div class="card bg-red-50 border-red-200">
                <p class="text-sm text-red-800">Cancelled</p>
                <p class="text-2xl font-bold text-red-900">{{ number_format($stats['cancelled']) }}</p>
            </div>
        </div>

        {{-- Bookings Table --}}
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Booking ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Platform Fee</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $booking->booking_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="flex flex-col">
                                        <span>{{ $booking->customer->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $booking->customer->email }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="flex flex-col">
                                        <span>{{ $booking->vendor->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $booking->vendor->city ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->product->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($booking->total_amount) }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-green-600">₹{{ number_format($booking->platform_fee) }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'completed' => 'bg-green-100 text-green-800',
                                            'active' => 'bg-blue-100 text-blue-800',
                                            'confirmed' => 'bg-indigo-100 text-indigo-800',
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            'rejected' => 'bg-gray-100 text-gray-800',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $colors[$booking->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium">View Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
