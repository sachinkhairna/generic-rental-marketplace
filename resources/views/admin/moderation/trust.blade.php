@extends('layouts.admin')

@section('title', 'Trust & Moderation')
@section('header_title', 'Trust & Moderation Center')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="card bg-red-50 border-red-200">
                <p class="text-sm text-red-800">Total Reports</p>
                <p class="text-2xl font-bold text-red-900">{{ $stats['total_reports'] }}</p>
            </div>
            <div class="card bg-amber-50 border-amber-200">
                <p class="text-sm text-amber-800">Pending Reviews</p>
                <p class="text-2xl font-bold text-amber-900">{{ $stats['pending_reviews'] }}</p>
            </div>
            <div class="card bg-purple-50 border-purple-200">
                <p class="text-sm text-purple-800">Fake Listings</p>
                <p class="text-2xl font-bold text-purple-900">{{ $stats['fake_listings'] }}</p>
            </div>
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Spam Detected</p>
                <p class="text-2xl font-bold text-blue-900">{{ $stats['spam_detected'] }}</p>
            </div>
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">Avg Trust Score</p>
                <p class="text-2xl font-bold text-green-900">{{ $stats['trust_score_avg'] }}</p>
            </div>
        </div>

        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Reports</h3>
            <div class="space-y-3">
                @foreach($reports as $report)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="h-10 w-10 rounded-full {{ $report['status'] === 'pending' ? 'bg-amber-100' : 'bg-green-100' }} flex items-center justify-center">
                                <svg class="w-5 h-5 {{ $report['status'] === 'pending' ? 'text-amber-600' : 'text-green-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $report['type'] }}</p>
                                <p class="text-xs text-gray-500">{{ $report['target'] }} • Reported by {{ $report['reported_by'] }} • {{ $report['date'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $report['status'] === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($report['status']) }}
                            </span>
                            @if($report['status'] === 'pending')
                                <button class="text-blue-600 hover:text-blue-900 text-sm font-medium">Review</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
