@extends('layouts.admin')

@section('title', 'Loyalty Program')
@section('header_title', 'Loyalty Tiers')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $colors = ['Bronze' => 'from-amber-600 to-amber-800', 'Silver' => 'from-gray-400 to-gray-600', 'Gold' => 'from-yellow-400 to-yellow-600', 'Platinum' => 'from-slate-400 to-slate-600'];
            @endphp
            @foreach($tiers as $tier)
                <div class="card overflow-hidden">
                    <div class="h-24 bg-gradient-to-br {{ $colors[$tier['name']] }} p-4 text-white">
                        <h3 class="text-xl font-bold">{{ $tier['name'] }}</h3>
                        <p class="text-sm text-white/80">{{ $tier['min_bookings'] }}-{{ $tier['max_bookings'] }} bookings</p>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600 mb-3">{{ $tier['benefits'] }}</p>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                            <span class="text-xs text-gray-500">Members</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($tier['members']) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
