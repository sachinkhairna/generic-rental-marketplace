@extends('layouts.vendor')

@section('title', 'Dashboard')
@section('header_title', 'Vendor Dashboard')
@section('header_subtitle', 'Manage your business and track performance.')

@section('content')
    {{-- Welcome Section with Gradient Banner --}}
    <div class="mb-8 animate-fade-in-up">
        <div
            class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 p-8 text-white shadow-xl">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-48 h-48 bg-blue-400 opacity-20 rounded-full blur-2xl"></div>

            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                        <p class="text-blue-100 text-lg">Here's what's happening with your business today.</p>
                    </div>
                    <div class="hidden lg:block">
                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                            <p class="text-sm text-blue-100">Today's Date</p>
                            <p class="text-2xl font-bold">{{ now()->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Plan Account Status & Usage Bar --}}
        @if (isset($planState))
            @php
                $statusBadgeColors = [
                    'active' => 'bg-green-100 text-green-800',
                    'trialing' => 'bg-emerald-100 text-emerald-800',
                    'suspended' => 'bg-red-100 text-red-800',
                    'plan_suspended' => 'bg-amber-100 text-amber-800',
                    'pending_payment' => 'bg-amber-100 text-amber-800',
                    'expired' => 'bg-gray-100 text-gray-800',
                    'free' => 'bg-blue-100 text-blue-800',
                ];
            @endphp
            <div class="mt-6 card border-l-4 {{ $planState['is_suspended'] ? 'border-red-500 bg-red-50/40' : 'border-blue-500' }}">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">Account Plan: {{ $planState['plan_name'] }}</span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $statusBadgeColors[$planState['status']] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $planState['status'])) }}
                        </span>
                        @if ($planState['expires_at'])
                            <span class="text-xs text-gray-500">Valid till {{ $planState['expires_at'] }}</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-700">
                        <span>Products: <strong>{{ $planState['products_count'] }} / {{ $planState['max_products'] ?? '∞' }}</strong></span>
                        <span>Lead Quotes (mo): <strong>{{ $planState['monthly_quotes_count'] }} / {{ $planState['max_leads_per_month'] ?? '∞' }}</strong></span>
                        <span>Commission: <strong>{{ $planState['commission_rate'] }}%</strong>
                            @if (!empty($planState['is_commission_override']))
                                <span class="ml-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">{{ $planState['commission_label'] }}</span>
                            @elseif (!empty($planState['flat_platform_charge']) && $planState['flat_platform_charge'] > 0)
                                <span class="ml-1 text-amber-700 font-semibold">(+ ₹{{ number_format($planState['flat_platform_charge']) }} flat fee)</span>
                            @endif
                        </span>
                        <a href="{{ route('vendor.subscription.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Manage Plan →</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- Alert Banner --}}
        @if (isset($alerts) && $alerts)
            @php
                $isDanger = ($alerts['type'] ?? '') === 'danger';
                $isInfo = ($alerts['type'] ?? '') === 'info';
                $boxClass = $isDanger
                    ? 'bg-red-50 border-red-500 text-red-900'
                    : ($isInfo ? 'bg-emerald-50 border-emerald-500 text-emerald-900' : 'bg-amber-50 border-amber-400 text-amber-900');
                $ctaClass = $isDanger
                    ? 'text-red-700 hover:text-red-900'
                    : ($isInfo ? 'text-emerald-700 hover:text-emerald-900' : 'text-amber-700 hover:text-amber-900');
            @endphp
            <div class="mt-4 border-l-4 p-4 rounded-r-xl shadow-sm animate-fade-in-up delay-100 {{ $boxClass }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        @if (!empty($alerts['title']))
                            <p class="text-sm font-bold">{{ $alerts['title'] }}</p>
                        @endif
                        <p class="text-sm mt-0.5">{{ $alerts['message'] }}</p>
                    </div>
                    <a href="{{ $alerts['cta_url'] ?? route('vendor.subscription.index') }}"
                        class="inline-flex items-center text-sm font-semibold whitespace-nowrap {{ $ctaClass }}">
                        {{ $alerts['cta_text'] ?? 'Manage Plan' }} →
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- 📊 Key Stats Grid - FIXED with Pure Tailwind Gradients --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">

        <!-- Profile Views - BLUE GRADIENT -->
        <div class="stat-card card relative overflow-hidden group">
            <div
                class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110">
            </div>
            <div class="relative z-10 flex items-center">
                <div class="p-4 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 shadow-lg">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Profile Views</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['profile_views']) }}</p>
                    <p class="text-xs text-green-600 mt-1 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        +12.5% this month
                    </p>
                </div>
            </div>
        </div>

        <!-- Active Bookings - GREEN GRADIENT -->
        <div class="stat-card card relative overflow-hidden group animate-fade-in-up delay-100">
            <div
                class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110">
            </div>
            <div class="relative z-10 flex items-center">
                <div class="p-4 rounded-xl bg-gradient-to-br from-green-500 to-green-700 shadow-lg">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Active / Pending</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['active_bookings'] }} <span
                            class="text-lg text-gray-400">/ {{ $stats['pending_requests'] }}</span></p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stats['pending_requests'] }} need attention</p>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue - PURPLE GRADIENT -->
        <div class="stat-card card relative overflow-hidden group animate-fade-in-up delay-200">
            <div
                class="absolute top-0 right-0 w-32 h-32 bg-purple-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110">
            </div>
            <div class="relative z-10 flex items-center">
                <div class="p-4 rounded-xl bg-gradient-to-br from-purple-500 to-purple-700 shadow-lg">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Monthly Revenue</p>
                    <p class="text-3xl font-bold text-gray-900">₹{{ number_format($stats['monthly_revenue']) }}</p>
                    <p class="text-xs text-green-600 mt-1 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        +8.2% vs last month
                    </p>
                </div>
            </div>
        </div>

        <!-- Net Payout - EMERALD GRADIENT -->
        <div class="stat-card card relative overflow-hidden group animate-fade-in-up delay-300">
            <div
                class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110">
            </div>
            <div class="relative z-10 flex items-center">
                <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Net Payout</p>
                    <p class="text-3xl font-bold text-emerald-600">₹{{ number_format($stats['net_payout']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">After {{ $stats['commission_rate'] ?? 15 }}% platform fee</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- 📅 Recent Bookings --}}
        <div class="lg:col-span-2 animate-fade-in-up delay-400">
            <div class="card shadow-lg border-0">
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Recent Booking Requests</h3>
                        <p class="text-sm text-gray-500 mt-1">Manage your latest bookings</p>
                    </div>
                    <a href="{{ route('vendor.bookings.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium text-sm">
                        View all
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Booking ID</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Customer</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Product</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Amount</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($recentBookings as $booking)
                                <tr class="hover:bg-gray-50/80 transition group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-bold text-gray-900">{{ $booking['id'] }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold">
                                                {{ substr($booking['customer_name'], 0, 1) }}
                                            </div>
                                            <span
                                                class="ml-3 text-sm font-medium text-gray-900">{{ $booking['customer_name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-900 font-medium truncate max-w-xs">
                                            {{ $booking['product_name'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking['date'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="text-sm font-bold text-gray-900">₹{{ number_format($booking['amount']) }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusStyles = [
                                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                                'confirmed' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                'active' => 'bg-purple-100 text-purple-700 border-purple-200',
                                                'completed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                'cancelled' => 'bg-red-100 text-red-700 border-red-200',
                                            ];
                                            $statusIcons = [
                                                'pending' => '',
                                                'confirmed' => '',
                                                'active' => '',
                                                'completed' => '',
                                                'cancelled' => '',
                                            ];
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusStyles[$booking['status']] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($booking['status']) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($booking['status'] === 'pending')
                                            <div class="flex space-x-2">
                                                <button
                                                    class="inline-flex items-center px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition font-medium text-xs">
                                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Accept
                                                </button>
                                                <button
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium text-xs">
                                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    Reject
                                                </button>
                                            </div>
                                        @else
                                            <a href="{{ route('vendor.bookings.show', $booking['id']) }}"
                                                class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium text-xs">
                                                View Details
                                                <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 🏆 Top Products & Quick Actions --}}
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="card shadow-lg border-0 animate-fade-in-up delay-300">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('vendor.products.create') }}"
                        class="group flex items-center justify-between p-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <span class="ml-3 font-semibold">Add New Product</span>
                        </div>
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 transition transform group-hover:translate-x-1"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <a href="#"
                        class="group flex items-center justify-between p-4 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-xl hover:from-purple-700 hover:to-purple-800 transition shadow-md hover:shadow-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                </svg>
                            </div>
                            <span class="ml-3 font-semibold">Promote Listing</span>
                        </div>
                        <span class="text-xs bg-white/20 px-2 py-1 rounded">Ads</span>
                    </a>
                </div>
            </div>

            <!-- Top Performing Products -->
            <div class="card shadow-lg border-0 animate-fade-in-up delay-400">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Top Products</h3>
                    <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">This
                        Month</span>
                </div>
                <div class="space-y-4">
                    @php
                        $gradientColors = [
                            ['from-blue-400', 'to-blue-600'],
                            ['from-purple-400', 'to-purple-600'],
                            ['from-emerald-400', 'to-emerald-600'],
                            ['from-amber-400', 'to-orange-600'],
                        ];
                    @endphp
                    @foreach ($topProducts as $index => $product)
                        @php
                            $gradient = $gradientColors[$loop->index % count($gradientColors)];
                        @endphp
                        <div class="group flex items-start p-3 rounded-xl hover:bg-gray-50 transition cursor-pointer">
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-lg bg-gradient-to-br {{ $gradient[0] }} {{ $gradient[1] }} flex items-center justify-center text-white font-bold text-sm">
                                {{ $loop->iteration }}
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">
                                    {{ $product['name'] }}</p>
                                <div class="flex items-center mt-1 space-x-3">
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        {{ $product['views'] }}
                                    </span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        {{ $product['bookings'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-emerald-500 opacity-0 group-hover:opacity-100 transition"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('vendor.products.index') }}"
                    class="block mt-4 text-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition">
                    Manage all products →
                </a>
            </div>

            {{-- Revenue Overview --}}
            <div class="card shadow-lg border-0 animate-fade-in-up delay-400">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Revenue Overview</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Gross Revenue</span>
                        <span
                            class="text-sm font-bold text-gray-900">₹{{ number_format($stats['monthly_revenue']) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Platform Fee ({{ $stats['commission_rate'] ?? 15 }}%)</span>
                        <span
                            class="text-sm font-bold text-red-600">-₹{{ number_format($stats['platform_commission']) }}</span>
                    </div>
                    <div class="border-t-2 border-dashed border-gray-200 my-2"></div>
                    <div class="flex justify-between items-center p-3 bg-emerald-50 rounded-lg border border-emerald-200">
                        <span class="text-sm font-semibold text-emerald-700">Net Payout</span>
                        <span class="text-lg font-bold text-emerald-600">₹{{ number_format($stats['net_payout']) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
