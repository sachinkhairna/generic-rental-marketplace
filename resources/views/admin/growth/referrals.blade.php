@extends('layouts.admin')

@section('title', 'Referral Program')
@section('header_title', 'Referral Program')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Total Referrals</p>
                <p class="text-2xl font-bold text-blue-900">{{ number_format($stats['total_referrals']) }}</p>
            </div>
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">Successful Referrals</p>
                <p class="text-2xl font-bold text-green-900">{{ number_format($stats['successful_referrals']) }}</p>
            </div>
            <div class="card bg-purple-50 border-purple-200">
                <p class="text-sm text-purple-800">Total Payout</p>
                <p class="text-2xl font-bold text-purple-900">₹{{ number_format($stats['total_payout']) }}</p>
            </div>
        </div>

        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Top Referrers</h3>
            <div class="space-y-3">
                @foreach($stats['top_referrers'] as $index => $referrer)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold">
                                {{ $index + 1 }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $referrer['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $referrer['referrals'] }} successful referrals</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-green-600">{{ number_format($referrer['earned']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
