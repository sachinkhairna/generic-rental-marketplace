@extends('layouts.vendor')

@section('title', 'Customer Details')
@section('header_title', $customer->name)

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="mb-4">
            <a href="{{ route('vendor.customers.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Customers
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Customer Info -->
            <div class="card p-6">
                <div class="flex items-center mb-6">
                    <div class="h-16 w-16 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <div class="ml-4">
                        <h2 class="text-xl font-bold text-gray-900">{{ $customer->name }}</h2>
                        <p class="text-sm text-gray-500">Customer ID: #{{ $customer->id }}</p>
                    </div>
                </div>

                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Email</p>
                        <p class="font-medium text-gray-900">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Phone</p>
                        <p class="font-medium text-gray-900">{{ $customer->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase">City</p>
                        <p class="font-medium text-gray-900">{{ $customer->city ?? 'N/A' }}</p>
                    </div>
                    @if($customer->address)
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Address</p>
                        <p class="font-medium text-gray-900">{{ $customer->address }}</p>
                    </div>
                    @endif
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 flex space-x-3">
                    <a href="{{ route('vendor.customers.edit', $customer->id) }}" class="btn-secondary flex-1 text-center">Edit</a>
                </div>
            </div>

            <!-- Booking History -->
            <div class="lg:col-span-2 card overflow-hidden p-0">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900">Booking History with You</h3>
                </div>
                <div class="overflow-x-auto">
                    @if($customer->bookings->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Booking ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($customer->bookings as $booking)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $booking->booking_number }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->product->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($booking->total_amount) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                                {{ $booking->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-8 text-center text-gray-500">
                            <p>No bookings found for this customer.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
