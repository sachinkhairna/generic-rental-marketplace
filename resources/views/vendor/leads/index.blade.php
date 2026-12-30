@extends('layouts.vendor')

@section('title', 'Customer Requirements')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Matching Customer Requirements</h1>
                <p class="text-sm text-gray-500 mt-1">Submit quotes to customers who need your services</p>
            </div>
            @if (isset($planState))
                <div class="px-4 py-2 rounded-lg {{ $planState['can_submit_lead_quote'] ? 'bg-blue-50 text-blue-800' : 'bg-red-50 text-red-800' }}">
                    <p class="text-sm font-semibold">
                        {{ $planState['plan_name'] }} Plan Quotes: {{ $planState['monthly_quotes_count'] }} / {{ $planState['max_leads_per_month'] ?? 'Unlimited' }} this month
                    </p>
                </div>
            @endif
        </div>

        @if (isset($planState) && !$planState['can_submit_lead_quote'])
            <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-lg flex items-center justify-between gap-4">
                <p class="text-sm text-amber-900 font-medium">
                    {{ $planState['is_suspended'] ? 'Your subscription is suspended. Submitting new quotes is disabled.' : 'You have reached your monthly quote limit for this plan.' }}
                </p>
                <a href="{{ route('vendor.subscription.index') }}" class="text-sm font-bold text-amber-800 hover:underline whitespace-nowrap">
                    Upgrade Plan →
                </a>
            </div>
        @endif

        @if($leads->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($leads as $lead)
                    @php
                        $matchScore = app(\App\Services\LeadMatchingService::class)
                            ->calculateMatchScore(auth()->user(), $lead, $lead->items);
                    @endphp

                    <div class="bg-white rounded-xl shadow-sm border-2 {{ $matchScore >= 70 ? 'border-green-300' : ($matchScore >= 40 ? 'border-blue-300' : 'border-gray-200') }} overflow-hidden hover:shadow-lg transition">
                        <div class="p-6">
                            {{-- Header with Match Score --}}
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $lead->title }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Posted {{ $lead->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full {{ $matchScore >= 70 ? 'bg-green-100 text-green-700' : ($matchScore >= 40 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                        <div>
                                            <p class="text-xl font-bold">{{ $matchScore }}%</p>
                                            <p class="text-xs">Match</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Lead Details --}}
                            <div class="space-y-3 mb-4">
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    <span class="text-gray-700">{{ $lead->location }}</span>
                                </div>

                                @if($lead->event_date)
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-gray-700">{{ $lead->event_date->format('d M Y') }}</span>
                                </div>
                                @endif

                                @if($lead->budget_min && $lead->budget_max)
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-gray-700">{{ number_format($lead->budget_min) }} - ₹{{ number_format($lead->budget_max) }}</span>
                                </div>
                                @endif
                            </div>

                            {{-- Items Required --}}
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Items Needed:</p>
                                <div class="space-y-1">
                                    @foreach($lead->items->take(3) as $item)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-700">{{ $item->item_name }}</span>
                                            <span class="text-gray-500">x{{ $item->quantity }}</span>
                                        </div>
                                    @endforeach
                                    @if($lead->items->count() > 3)
                                        <p class="text-xs text-gray-500">+{{ $lead->items->count() - 3 }} more items</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Action Button --}}
                            <a href="{{ route('vendor.leads.show', $lead->id) }}"
                               class="block w-full text-center bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
                                View Details & Submit Quote
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $leads->links() }}
            </div>
        @else
            {{-- No Leads State --}}
            <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900">No matching requirements found</h3>
                <p class="text-gray-500 mt-1 mb-6">New customer requirements will appear here when they match your services and location.</p>
                <a href="{{ route('vendor.products.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Add More Products to Get More Leads
                </a>
            </div>
        @endif
    </div>
@endsection
