@extends('layouts.vendor')

@section('title', 'Promotions Overview')
@section('header_title', 'Promotions & Ads')
@section('header_subtitle', 'Boost your visibility and drive more bookings.')

@section('content')
    <div class="space-y-6">
        @if (isset($planState))
            <div class="card border-l-4 {{ $planState['is_suspended'] ? 'border-red-500 bg-red-50/40' : 'border-purple-500 bg-purple-50/30' }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-gray-900">
                            Account Plan: {{ $planState['plan_name'] }}
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $planState['is_suspended'] ? 'bg-red-100 text-red-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $planState['status'])) }}
                            </span>
                        </p>
                        <p class="text-xs text-gray-600 mt-1">
                            @if ($planState['is_suspended'])
                                Promotions are paused while your subscription is suspended.
                            @else
                                Featured product slots included in plan: <strong>{{ $planState['featured_count'] }} / {{ $planState['max_featured_products'] }}</strong> • Or buy standalone ad packages below.
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('vendor.subscription.index') }}" class="text-xs font-semibold text-purple-700 hover:underline whitespace-nowrap">
                        Manage Plan →
                    </a>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
                <p class="text-sm text-blue-800 font-medium">Total Spent</p>
                <p class="text-2xl font-bold text-blue-900 mt-1">₹{{ number_format($stats['total_spent'], 2) }}</p>
            </div>
            <div class="card bg-gradient-to-br from-green-50 to-emerald-50 border-green-200">
                <p class="text-sm text-green-800 font-medium">Active Ads</p>
                <p class="text-2xl font-bold text-green-900 mt-1">{{ $stats['active_ads'] }}</p>
            </div>
            <div class="card bg-gradient-to-br from-purple-50 to-pink-50 border-purple-200">
                <p class="text-sm text-purple-800 font-medium">Total Impressions</p>
                <p class="text-2xl font-bold text-purple-900 mt-1">{{ number_format($stats['total_impressions']) }}</p>
            </div>
            <div class="card bg-gradient-to-br from-amber-50 to-orange-50 border-amber-200">
                <p class="text-sm text-amber-800 font-medium">Total Clicks</p>
                <p class="text-2xl font-bold text-amber-900 mt-1">{{ number_format($stats['total_clicks']) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('vendor.promotions.ads') }}" class="card hover:shadow-lg transition border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Buy Ad Packages</h3>
                        <p class="text-sm text-gray-500 mt-1">Featured listings, category banners, and homepage placements.</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full text-blue-600 font-bold">→</div>
                </div>
            </a>

            <a href="{{ route('vendor.promotions.campaigns') }}" class="card hover:shadow-lg transition border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Join Campaigns</h3>
                        <p class="text-sm text-gray-500 mt-1">Participate in platform-wide sales & events.</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full text-purple-600 font-bold">→</div>
                </div>
            </a>
        </div>

        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Currently Active Promotions</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ad Title</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ends On</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Impressions</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Clicks</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($activeAds as $ad)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ad->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad->type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad->end_date?->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format($ad->views) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-blue-600">{{ number_format($ad->clicks) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No active ads yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
