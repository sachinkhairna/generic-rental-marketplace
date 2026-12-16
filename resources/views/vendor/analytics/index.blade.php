@extends('layouts.vendor')

@section('title', 'Analytics & Reports')
@section('header_title', 'Analytics & Reports')
@section('header_subtitle', 'Track your business performance and growth.')

@section('content')
    <div class="space-y-6">
        {{-- Key Metrics --}}
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Revenue</p>
                <p class="text-xl font-bold text-gray-900 mt-1">₹{{ number_format($stats['total_revenue']) }}</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Bookings</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Avg Value</p>
                <p class="text-xl font-bold text-gray-900 mt-1">₹{{ number_format($stats['avg_booking_value']) }}</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Conversion</p>
                <p class="text-xl font-bold text-green-600 mt-1">{{ $stats['conversion_rate'] }}%</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Profile Views</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($stats['profile_views']) }}</p>
            </div>
            <div class="card p-4 text-center">
                <p class="text-xs text-gray-500 uppercase">Product Views</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($stats['product_views']) }}</p>
            </div>
        </div>

        {{-- Revenue Chart (Visual Representation) --}}
        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Monthly Revenue Trend</h3>
            <div class="flex items-end justify-between h-64 space-x-2">
                @php
                    $maxRevenue = max(array_column($monthlyRevenue, 'revenue'));
                @endphp
                @foreach ($monthlyRevenue as $data)
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-gradient-to-t from-blue-500 to-blue-300 rounded-t-lg transition-all hover:from-blue-600 hover:to-blue-400"
                            style="height: {{ ($data['revenue'] / $maxRevenue) * 100 }}%">
                        </div>
                        <p class="text-xs text-gray-600 mt-2 font-medium">{{ $data['month'] }}</p>
                        <p class="text-xs text-gray-500">₹{{ number_format($data['revenue'] / 1000) }}k</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top Products & Insights --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Performing Products</h3>
                <div class="space-y-4">
                    @foreach ($topProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $product['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $product['views'] }} views •
                                    {{ $product['bookings'] }} bookings</p>
                            </div>
                            <p class="text-sm font-bold text-gray-900">₹{{ number_format($product['revenue']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">AI Insights & Recommendations</h3>
                <div class="space-y-3">
                    @foreach ($insights as $insight)
                        @php
                            $colors = [
                                'success' => 'bg-green-50 border-green-200 text-green-800',
                                'info' => 'bg-blue-50 border-blue-200 text-blue-800',
                                'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
                            ];
                            $icons = [
                                'success' => '✅',
                                'info' => '💡',
                                'warning' => '⚠️',
                            ];

                            // Prepare values to avoid Blade syntax issues
                            $insightColor = $colors[$insight['type']] ?? 'bg-gray-50 border-gray-200 text-gray-800';
                            $insightIcon = $icons[$insight['type']] ?? 'ℹ️';
                        @endphp
                        <div class="p-4 border-l-4 {{ $insightColor }} rounded-r-lg">
                            <p class="text-sm font-semibold">{{ $insightIcon }} {{ $insight['title'] }}</p>
                            <p class="text-xs mt-1">{{ $insight['message'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
