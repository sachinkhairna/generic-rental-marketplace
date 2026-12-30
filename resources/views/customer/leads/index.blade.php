@extends('layouts.customer')

@section('title', 'My Requirements')

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Requirements</h1>
                <p class="text-sm text-gray-500 mt-1">Track your posted requirements and compare vendor quotes.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex rounded-xl bg-white border border-gray-200 p-1 shadow-sm">
                    <a href="{{ route('customer.leads.index') }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#311F54] text-white">
                        List View
                    </a>
                    <a href="{{ route('customer.calendar.index') }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-gray-600 hover:text-[#311F54] transition">
                        Calendar View
                    </a>
                </div>
                <a href="{{ route('customer.leads.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Post New
                </a>
            </div>
        </div>

        @if($leads->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requirement</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Budget</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Quotes</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($leads as $lead)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-900">{{ $lead->title }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $lead->created_at->format('d M Y') }} • {{ $lead->items->count() }} item(s)</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $lead->location }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        @if($lead->budget_min && $lead->budget_max)
                                            ₹{{ number_format($lead->budget_min) }} - ₹{{ number_format($lead->budget_max) }}
                                        @else
                                            <span class="text-gray-400">Not specified</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($lead->quotes_count > 0)
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $lead->quotes_count }} Received
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                0
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColors = [
                                                'pending_verification' => 'bg-yellow-100 text-yellow-800',
                                                'active' => 'bg-blue-100 text-blue-800',
                                                'closed' => 'bg-gray-100 text-gray-800',
                                            ];
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$lead->status] ?? 'bg-gray-100' }}">
                                            {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('customer.leads.show', $lead->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                            View Details →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $leads->links() }}
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900">No requirements posted yet</h3>
                <p class="text-gray-500 mt-1 mb-6">Post your first requirement and let vendors send you quotes!</p>
                <a href="{{ route('customer.leads.create') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Post a Requirement
                </a>
            </div>
        @endif
    </div>
@endsection
