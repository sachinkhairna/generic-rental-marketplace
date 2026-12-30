@extends('layouts.customer')

@section('title', 'My Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Welcome back, {{ Auth::user()->name }}!</h1>

        {{-- Quick Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-xl border border-blue-200">
                <p class="text-sm text-blue-800">{{ __('Active Bookings') }}</p>
                <p class="text-2xl font-bold text-blue-900">{{ $stats['active_bookings'] }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                <p class="text-sm text-green-800">{{ __('Wallet Balance') }}</p>
                <p class="text-2xl font-bold text-green-900">₹{{ number_format($walletBalance) }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-xl border border-purple-200">
                <p class="text-sm text-purple-800">{{ __('Loyalty Points') }}</p>
                <p class="text-2xl font-bold text-purple-900">{{ number_format($loyaltyPoints) }}</p>
            </div>
            <div class="bg-amber-50 p-4 rounded-xl border border-amber-200">
                <p class="text-sm text-amber-800">{{ __('Available Coupons') }}</p>
                <p class="text-2xl font-bold text-amber-900">{{ $availableCoupons }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Recent Bookings --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h2 class="text-lg font-bold text-gray-900">{{ __('Recent Bookings') }}</h2>
                        <a href="{{ route('customer.bookings') }}"
                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">{{ __('View All') }}</a>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse($recentBookings as $booking)
                            @php
                                $imageUrl = $booking->product?->first_image_url ?? 'https://via.placeholder.com/50';

                                // Dynamic status colors
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'confirmed' => 'bg-blue-100 text-blue-800',
                                    'active' => 'bg-purple-100 text-purple-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'rejected' => 'bg-gray-100 text-gray-800',
                                ];
                                $statusClass = $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp

                            <a href="{{ route('customer.leads.show', $booking->id) }}"
                                class="block p-6 flex items-center justify-between hover:bg-gray-50 transition">
                                <div class="flex items-center">
                                    <img src="{{ $imageUrl }}" class="w-12 h-12 rounded-lg object-cover mr-4"
                                        alt="{{ $booking->product?->name ?? 'Product' }}">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $booking->product?->name ?? 'Rental Product' }}</p>
                                        <p class="text-xs text-gray-500">Booking ID: #{{ $booking->booking_number }} •
                                            {{ $booking->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="inline-block px-3 py-1 {{ $statusClass }} text-xs font-semibold rounded-full mb-1 capitalize">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </span>
                                    <p class="text-sm font-bold text-gray-900">₹{{ number_format($booking->total_amount) }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <p class="font-medium">No bookings yet.</p>
                                <a href="{{ route('customer.home') }}"
                                    class="text-blue-600 hover:underline mt-2 inline-block">Start browsing products</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Quick Actions & Loyalty --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4">{{ __('Quick Actions') }}</h3>
                    <div class="space-y-3">
                        <a href="{{ route('customer.calendar.index') }}"
                            class="block w-full text-center bg-[#311F54] text-white py-2.5 rounded-lg font-medium hover:bg-[#00898F] transition shadow-sm">
                            Event Calendar View
                        </a>
                        <a href="{{ route('customer.leads.create') }}"
                            class="block w-full text-center bg-amber-500 text-white py-2.5 rounded-lg font-medium hover:bg-amber-600 transition shadow-sm">
                            {{ __('Post Your Requirement') }}
                        </a>
                        <a href="{{ route('customer.leads.index') }}"
                            class="block w-full text-center bg-blue-50 text-blue-700 border border-blue-200 py-2.5 rounded-lg font-medium hover:bg-blue-100 transition">
                            {{ __('My Requirements') }}
                        </a>
                        <a href="{{ route('customer.categories.browse') }}"
                            class="block w-full text-center border border-gray-300 text-gray-700 py-2.5 rounded-lg font-medium hover:bg-gray-50 transition">
                            {{ __('Browse Categories') }}
                        </a>
                        <a href="{{ route('customer.wallet') }}"
                            class="block w-full text-center border border-gray-300 text-gray-700 py-2.5 rounded-lg font-medium hover:bg-gray-50 transition">
                            Add Money to Wallet
                        </a>
                    </div>
                </div>

                {{-- Dynamic Loyalty Tier --}}
                @php
                    $tier = 'Bronze';
                    $nextTier = 'Silver';
                    $pointsNeeded = 500;
                    $progress = min(100, ($loyaltyPoints / 500) * 100);

                    if ($loyaltyPoints >= 2000) {
                        $tier = 'Gold';
                        $nextTier = 'Platinum';
                        $pointsNeeded = 5000;
                        $progress = min(100, ($loyaltyPoints / 5000) * 100);
                    } elseif ($loyaltyPoints >= 500) {
                        $tier = 'Silver';
                        $nextTier = 'Gold';
                        $pointsNeeded = 2000;
                        $progress = min(100, (($loyaltyPoints - 500) / 1500) * 100);
                    }

                    $pointsRemaining = max(0, $pointsNeeded - $loyaltyPoints);
                @endphp

                <div class="bg-gradient-to-br from-purple-600 to-indigo-700 p-6 rounded-xl text-white shadow-lg">
                    <h3 class="font-bold mb-2 text-lg">{{ $tier }} Member</h3>
                    <p class="text-sm text-purple-100 mb-4">You are {{ number_format($pointsRemaining) }} points away from
                        {{ $nextTier }} tier!</p>
                    <div class="w-full bg-purple-900/30 rounded-full h-2.5">
                        <div class="bg-white h-2.5 rounded-full transition-all duration-700 ease-out"
                            style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
