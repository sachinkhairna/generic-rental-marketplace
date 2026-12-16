@extends('layouts.admin')

@section('title', 'Campaigns')
@section('header_title', 'Campaign Management')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Campaigns</h2>
                <p class="text-sm text-gray-500">Create and manage platform-wide marketing campaigns</p>
            </div>
            <a href="{{ route('admin.campaigns.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Campaign
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($campaigns as $campaign)
                @php
                    $colors = [
                        'Festival' => 'from-amber-500 to-orange-600',
                        'Seasonal' => 'from-pink-500 to-rose-600',
                        'Flash Sale' => 'from-red-500 to-red-700',
                        'Weekend Offer' => 'from-purple-500 to-indigo-600',
                    ];
                    $color = $colors[$campaign->type] ?? 'from-gray-500 to-gray-600';
                    
                    $statusColors = [
                        'active' => 'bg-green-100 text-green-800',
                        'scheduled' => 'bg-blue-100 text-blue-800',
                        'draft' => 'bg-gray-100 text-gray-800',
                        'completed' => 'bg-purple-100 text-purple-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                    ];
                @endphp
                <div class="card overflow-hidden flex flex-col">
                    <div class="h-32 bg-gradient-to-br {{ $color }} p-4 text-white relative flex-shrink-0">
                        <span class="absolute top-4 right-4 px-2 py-1 bg-white/20 backdrop-blur-sm rounded text-xs font-semibold">
                            {{ ucfirst($campaign->status) }}
                        </span>
                        <h3 class="text-xl font-bold mt-8 line-clamp-1">{{ $campaign->name }}</h3>
                        <p class="text-sm text-white/80">{{ $campaign->type }} Campaign</p>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="grid grid-cols-3 gap-2 mb-4 text-center">
                            <div>
                                <p class="text-xs text-gray-500">Discount</p>
                                <p class="text-sm font-bold text-gray-900">{{ $campaign->discount_value }}{{ $campaign->discount_type === 'Percentage' ? '%' : '₹' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Start</p>
                                <p class="text-sm font-bold text-gray-900">{{ $campaign->start_date->format('d M') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">End</p>
                                <p class="text-sm font-bold text-gray-900">{{ $campaign->end_date->format('d M') }}</p>
                            </div>
                        </div>
                        <div class="mt-auto flex space-x-2">
                            <a href="{{ route('admin.campaigns.edit', $campaign->id) }}" class="flex-1 btn-secondary text-xs text-center">Edit</a>
                            <form action="{{ route('admin.campaigns.destroy', $campaign->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this campaign?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full btn-secondary text-xs text-red-600 hover:bg-red-50 hover:border-red-300">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <p>No campaigns found. Create your first campaign!</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection