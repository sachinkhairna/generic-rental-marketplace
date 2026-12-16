@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Platform Overview')

@section('content')
    <div class="space-y-6">

        {{-- Welcome Banner --}}
        <div class="bg-gradient-to-r from-red-600 to-red-800 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-red-100 mt-1">Here's what's happening on your platform today.</p>
                </div>
                <div class="hidden lg:block text-right">
                    <p class="text-sm text-red-100">Today</p>
                    <p class="text-2xl font-bold">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Pending Approvals Alert --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.vendors.approval') }}"
                class="card bg-amber-50 border-l-4 border-amber-400 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 bg-amber-100 rounded-lg">
                        <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-amber-800 font-medium">Pending Vendor Approvals</p>
                        <p class="text-2xl font-bold text-amber-900">{{ $pendingStats['vendors'] }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.products.moderation') }}"
                class="card bg-blue-50 border-l-4 border-blue-400 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-blue-800 font-medium">Products to Moderate</p>
                        <p class="text-2xl font-bold text-blue-900">{{ $pendingStats['products'] }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.advertisements.index') }}"
                class="card bg-purple-50 border-l-4 border-purple-400 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-purple-800 font-medium">Ads Pending Review</p>
                        <p class="text-2xl font-bold text-purple-900">{{ $pendingStats['ads'] }}</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Revenue & GMV Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card">
                <p class="text-sm text-gray-500">Total GMV (This Month)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($platformStats['gmv']) }}</p>
                <p class="text-xs text-green-600 mt-2">↑ 18% vs last month</p>
            </div>
            <div class="card">
                <p class="text-sm text-gray-500">Platform Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($platformStats['revenue']) }}</p>
                <p class="text-xs text-green-600 mt-2">↑ 12% vs last month</p>
            </div>
            <div class="card">
                <p class="text-sm text-gray-500">Total Bookings</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($platformStats['bookings']) }}</p>
                <p class="text-xs text-green-600 mt-2">↑ 24% vs last month</p>
            </div>
            <div class="card">
                <p class="text-sm text-gray-500">Active Vendors</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $platformStats['active_vendors'] }}</p>
                <p class="text-xs text-green-600 mt-2">↑ 5 new this week</p>
            </div>
        </div>

        {{-- Revenue Breakdown (Knowledge Base Model) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Revenue Streams</h3>
                <div class="space-y-3">
                    @foreach ($revenueStreams as $stream)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-{{ $stream['color'] }}-500 mr-2"></div>
                                <span class="text-sm text-gray-700">{{ $stream['name'] }}</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">₹{{ number_format($stream['amount']) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                            <div class="bg-{{ $stream['color'] }}-500 h-2 rounded-full"
                                style="width: {{ $stream['percentage'] }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Activity</h3>
                <div class="space-y-4">
                    @foreach ($recentActivity as $activity)
                        @php
                            $bgColors = [
                                'success' => 'bg-green-100',
                                'warning' => 'bg-amber-100',
                                'info' => 'bg-purple-100',
                                'danger' => 'bg-red-100',
                            ];
                            $textColors = [
                                'success' => 'text-green-600',
                                'warning' => 'text-amber-600',
                                'info' => 'text-purple-600',
                                'danger' => 'text-red-600',
                            ];
                        @endphp
                        <div class="flex items-start">
                            <div
                                class="h-8 w-8 rounded-full {{ $bgColors[$activity['type']] }} flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 {{ $textColors[$activity['type']] }}" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $activity['title'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['desc'] }}</p>
                            </div>
                            @if ($activity['action'])
                                <button
                                    class="text-xs text-blue-600 hover:text-blue-800">{{ $activity['action'] }}</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top Categories & Cities --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Categories</h3>
                <div class="space-y-3">
                    @foreach ($topCategories as $category)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-900">{{ $category['name'] }}</span>
                            <span class="text-sm font-bold text-gray-900">{{ $category['bookings'] }} bookings</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Cities</h3>
                <div class="space-y-3">
                    @foreach ($topCities as $city)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-900">{{ $city['name'] }}</span>
                            <span class="text-sm font-bold text-gray-900">₹{{ number_format($city['revenue']) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
@endsection
