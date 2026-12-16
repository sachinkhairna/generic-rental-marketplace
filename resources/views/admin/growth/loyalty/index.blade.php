@extends('layouts.admin')
@section('title', 'Loyalty Program')
@section('header_title', 'Loyalty Tiers')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Loyalty Tiers</h2>
                <p class="text-sm text-gray-500">Manage customer reward levels and benefits</p>
            </div>
            <a href="{{ route('admin.growth.loyalty.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Tier
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg"><p class="text-green-700">{{ session('success') }}</p></div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $colors = ['Bronze' => 'from-amber-600 to-amber-800', 'Silver' => 'from-gray-400 to-gray-600', 'Gold' => 'from-yellow-400 to-yellow-600', 'Platinum' => 'from-slate-400 to-slate-600'];
            @endphp
            @foreach($tiers as $tier)
                <div class="card overflow-hidden group hover:shadow-lg transition-all duration-300">
                    <div class="h-24 bg-gradient-to-br {{ $colors[$tier->name] ?? 'from-purple-500 to-purple-700' }} p-4 text-white relative">
                        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition flex space-x-1">
                            <a href="{{ route('admin.growth.loyalty.edit', $tier->id) }}" class="p-1.5 bg-white/90 rounded text-purple-700 hover:text-purple-900"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form action="{{ route('admin.growth.loyalty.destroy', $tier->id) }}" method="POST" onsubmit="return confirm('Delete this tier?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 bg-white/90 rounded text-red-600 hover:text-red-800"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                        <h3 class="text-xl font-bold">{{ $tier->name }}</h3>
                        <p class="text-sm text-white/80">{{ $tier->min_bookings }} - {{ $tier->max_bookings ?: '∞' }} bookings</p>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-purple-700">{{ $tier->discount_percentage }}%</span>
                            <span class="text-xs px-2 py-1 rounded-full {{ $tier->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $tier->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">{{ $tier->benefits }}</p>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                            <span class="text-xs text-gray-500">Total Members</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($tier->users_count ?? 0) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
