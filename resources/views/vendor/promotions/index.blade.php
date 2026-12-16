@extends('layouts.vendor')

@section('title', 'Promotions Overview')
@section('header_title', 'Promotions & Ads')
@section('header_subtitle', 'Boost your visibility and drive more bookings.')

@section('content')
    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
                <p class="text-sm text-blue-800 font-medium">Total Spent</p>
                <p class="text-2xl font-bold text-blue-900 mt-1">₹{{ number_format($stats['total_spent']) }}</p>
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

        {{-- Quick Actions --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('vendor.promotions.ads') }}" class="card hover:shadow-lg transition border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Buy Ad Packages</h3>
                        <p class="text-sm text-gray-500 mt-1">Featured listings, banners, and more.</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('vendor.promotions.campaigns') }}" class="card hover:shadow-lg transition border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Join Campaigns</h3>
                        <p class="text-sm text-gray-500 mt-1">Participate in platform-wide sales & events.</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full">
                        <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                </div>
            </a>
        </div>

        {{-- Active Ads Table --}}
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
                        @foreach($activeAds as $ad)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ad['title'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad['type'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad['ends_at'] }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format($ad['impressions']) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-blue-600">{{ number_format($ad['clicks']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
