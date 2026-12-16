@extends('layouts.customer')

@section('title', 'My Bookings - RentalPro')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">My Bookings</h1>
                <p class="text-gray-500 mt-1">Track your rental orders and history</p>
            </div>
            <a href="{{ route('customer.home') }}" class="mt-4 md:mt-0 inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Continue Shopping
            </a>
        </div>

        @if($bookings->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Desktop Header -->
                <div class="hidden md:grid md:grid-cols-12 gap-4 bg-gray-50 px-6 py-4 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <div class="col-span-4">Product Details</div>
                    <div class="col-span-2">Dates</div>
                    <div class="col-span-2">Amount</div>
                    <div class="col-span-2">Status</div>
                    <div class="col-span-2 text-right">Actions</div>
                </div>

                <!-- Bookings List -->
                <div class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                        @php
                            $images = $booking->product && $booking->product->images
                                ? (is_string($booking->product->images) ? json_decode($booking->product->images, true) : $booking->product->images)
                                : [];
                            $imageUrl = !empty($images) ? asset('storage/' . $images[0]) : null;

                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-800',
                                'confirmed' => 'bg-blue-100 text-blue-800',
                                'active' => 'bg-purple-100 text-purple-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'rejected' => 'bg-gray-100 text-gray-800',
                            ];
                        @endphp

                        <!-- Mobile Card -->
                        <div class="md:hidden p-4 space-y-3">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-16 h-16 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        @if($imageUrl)
                                            <img src="{{ $imageUrl }}" loading="lazy" class="w-full h-full object-cover" alt="Product">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 line-clamp-1">{{ $booking->product->name ?? 'Unknown Product' }}</h3>
                                        <p class="text-xs text-gray-500">{{ $booking->booking_number }}</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-sm pt-2 border-t border-gray-100">
                                <div>
                                    <p class="text-gray-500 text-xs">Dates</p>
                                    <p class="font-medium text-gray-900">{{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-gray-500 text-xs">Total Paid</p>
                                    <p class="font-bold text-gray-900">₹{{ number_format($booking->total_amount) }}</p>
                                </div>
                            </div>

                            <div class="flex gap-2 pt-2">
                                <a href="#" class="flex-1 text-center bg-gray-100 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">View Details</a>
                                @if(in_array($booking->status, ['confirmed', 'active']))
                                    <a href="#" class="flex-1 text-center bg-blue-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">Contact Vendor</a>
                                @endif
                            </div>
                        </div>

                        <!-- Desktop Row -->
                        <div class="hidden md:grid md:grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-gray-50 transition">
                            <div class="col-span-4 flex items-center space-x-4">
                                <div class="w-14 h-14 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" loading="lazy" class="w-full h-full object-cover" alt="Product">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $booking->product->name ?? 'Unknown Product' }}</h3>
                                    <p class="text-sm text-gray-500">{{ $booking->booking_number }} • {{ $booking->product->category->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm font-medium text-gray-900">{{ $booking->start_date->format('d M Y') }}</p>
                                <p class="text-xs text-gray-500">to {{ $booking->end_date->format('d M Y') }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm font-bold text-gray-900">₹{{ number_format($booking->total_amount) }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst($booking->payment_status) }}</p>
                            </div>
                            <div class="col-span-2">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            <div class="col-span-2 text-right flex justify-end gap-2">
                                <a href="{{ route('customer.bookings.show', $booking->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1.5 rounded-lg hover:bg-blue-50 transition">Details</a>
                                @if(in_array($booking->status, ['confirmed', 'active']))
                                    <a href="#" class="bg-blue-600 text-white text-sm font-medium px-3 py-1.5 rounded-lg hover:bg-blue-700 transition">Contact</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No bookings yet</h3>
                <p class="text-gray-500 mb-6">You haven't made any rental bookings yet. Start exploring our amazing products!</p>
                <a href="{{ route('customer.home') }}" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Browse Products
                    <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
