@extends('layouts.admin')

@section('title', 'Advertisements')
@section('header_title', 'Advertisement Management')

@section('content')
    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-purple-50 border-purple-200">
                <p class="text-sm text-purple-800">Active Ads</p>
                <p class="text-2xl font-bold text-purple-900">{{ $ads->where('status', 'active')->count() }}</p>
            </div>
            <div class="card bg-amber-50 border-amber-200">
                <p class="text-sm text-amber-800">Pending Review</p>
                <p class="text-2xl font-bold text-amber-900">{{ $ads->where('status', 'pending')->count() }}</p>
            </div>
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">This Month Revenue</p>
                <p class="text-2xl font-bold text-green-900">₹{{ number_format($ads->where('status', 'active')->sum('amount')) }}</p>
            </div>
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Total Impressions</p>
                <p class="text-2xl font-bold text-blue-900">{{ number_format($ads->sum('views')) }}</p>
            </div>
        </div>

        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-900">All Advertisements</h2>
            <a href="{{ route('admin.advertisements.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Advertisement
            </a>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ad Title</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Views</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($ads as $ad)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ad->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $ad->vendor->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad->type }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($ad->amount) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($ad->views) }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'active' => 'bg-green-100 text-green-800', 
                                            'pending' => 'bg-amber-100 text-amber-800', 
                                            'scheduled' => 'bg-blue-100 text-blue-800',
                                            'expired' => 'bg-gray-100 text-gray-800',
                                            'rejected' => 'bg-red-100 text-red-800'
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $colors[$ad->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($ad->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm space-x-2">
                                    <a href="{{ route('admin.advertisements.edit', $ad->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.advertisements.destroy', $ad->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this ad?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                            <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">No advertisements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection