@extends('layouts.customer')

@section('title', 'Events - RentalPro')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Upcoming Events</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Discover weddings, festivals, corporate events, and more. Book tickets or find vendors for your next big day.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($events as $event)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden border border-gray-100 flex flex-col">
                    <div class="relative">
                        {{-- Dynamic Images based on Event Type --}}
                        @php
                            $eventImages = [
                                'wedding' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=400&h=250&fit=crop',
                                'engagement' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=400&h=250&fit=crop',
                                'navratri' => 'https://images.unsplash.com/photo-1583936288443-cc473b90f2a7?w=400&h=250&fit=crop',
                                'garba' => 'https://images.unsplash.com/photo-1545235617-9475d2e1915d?w=400&h=250&fit=crop',
                                'diwali' => 'https://images.unsplash.com/photo-1512474932049-78ac69ede12c?w=400&h=250&fit=crop',
                                'corporate' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=400&h=250&fit=crop',
                                'birthday' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=400&h=250&fit=crop',
                                'fashion' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&h=250&fit=crop',
                            ];

                            $category = strtolower($event['category']);
                            $image = $eventImages[$category] ?? $eventImages['wedding'];
                        @endphp

                        <img src="{{ $image }}"
                             alt="{{ $event['name'] }}"
                             class="w-full h-48 object-cover hover:scale-105 transition duration-500">

                        @if($event['is_featured'])
                            <span class="absolute top-2 left-2 bg-purple-600 text-white text-xs font-bold px-2 py-1 rounded">Featured</span>
                        @endif
                        @if($event['price'] == 0)
                            <span class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Free Entry</span>
                        @else
                            <span class="absolute top-2 right-2 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">₹{{ $event['price'] }}</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($event['date'])->format('d M Y') }}
                            <span class="mx-2">•</span>
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $event['location'] }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $event['name'] }}</h3>
                        <p class="text-gray-600 text-sm mb-4 flex-1">{{ Str::limit($event['description'], 80) }}</p>
                        <a href="{{ route('customer.events.show', $event['id']) }}"
                           class="block w-full text-center bg-gray-900 text-white py-2.5 rounded-lg hover:bg-gray-800 transition font-medium">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
