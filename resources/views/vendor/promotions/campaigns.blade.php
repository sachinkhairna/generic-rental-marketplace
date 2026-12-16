@extends('layouts.vendor')

@section('title', 'Campaigns')
@section('header_title', 'Platform Campaigns')
@section('header_subtitle', 'Join platform-wide events to boost your sales.')

@section('content')
    <div class="space-y-6">
        <a href="{{ route('vendor.promotions.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Overview
        </a>

        {{-- Available Campaigns --}}
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4">Upcoming Campaigns</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($availableCampaigns as $campaign)
                    <div class="card flex flex-col hover:shadow-lg transition">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-lg font-bold text-gray-900">{{ $campaign['name'] }}</h4>
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded">₹{{ $campaign['fee'] }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">{{ $campaign['description'] }}</p>
                            <div class="space-y-2 text-xs text-gray-500 mb-4">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $campaign['starts'] }} to {{ $campaign['ends'] }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    {{ $campaign['vendors_joined'] }} vendors already joined
                                </div>
                            </div>
                        </div>
                        <button class="w-full btn-primary mt-4">Join Campaign</button>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- My Campaigns History --}}
        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">My Campaign History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Campaign Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount Spent</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Leads Generated</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($myCampaigns as $camp)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $camp['name'] }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">₹{{ number_format($camp['spent']) }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-600">{{ $camp['leads_generated'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        {{ ucfirst($camp['status']) }}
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
