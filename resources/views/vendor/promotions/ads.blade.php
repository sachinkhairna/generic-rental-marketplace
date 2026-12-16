@extends('layouts.vendor')

@section('title', 'Ad Packages')
@section('header_title', 'Advertisement Packages')
@section('header_subtitle', 'Choose a package to boost your visibility.')

@section('content')
    <div class="space-y-6">
        <a href="{{ route('vendor.promotions.index') }}"
            class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Overview
        </a>

        {{-- Packages Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($packages as $package)
                <div class="card flex flex-col hover:shadow-xl transition border-t-4 border-blue-500">
                    <div class="text-center mb-4">
                        <div class="text-4xl mb-2">{{ $package['icon'] }}</div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $package['name'] }}</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">₹{{ number_format($package['price']) }}</p>
                        <p class="text-xs text-gray-500">for {{ $package['duration'] }}</p>
                    </div>
                    <p class="text-sm text-gray-600 text-center mb-6 flex-1">{{ $package['description'] }}</p>
                    <a href="{{ route('vendor.promotions.purchase', $package['id']) }}"
                        class="w-full btn-primary text-center inline-block">
                        Purchase Now
                    </a>
                </div>
            @endforeach
        </div>

        {{-- My Ads History --}}
        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">My Ad History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product/Title</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ended On</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount Spent</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($myAds as $ad)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ad['title'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad['type'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad['ends_at'] }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                    ₹{{ number_format($ad['spent']) }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $ad['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($ad['status']) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
