@extends('layouts.customer')

@section('title', $event['name'])

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('customer.events.index') }}"
           class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Events
        </a>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            {{-- Dynamic Event Image --}}
            @php
                $detailImages = [
                    'wedding' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&h=400&fit=crop',
                    'engagement' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=800&h=400&fit=crop',
                    'navratri' => 'https://images.unsplash.com/photo-1583936288443-cc473b90f2a7?w=800&h=400&fit=crop',
                    'garba' => 'https://images.unsplash.com/photo-1545235617-9475d2e1915d?w=800&h=400&fit=crop',
                    'diwali' => 'https://images.unsplash.com/photo-1512474932049-78ac69ede12c?w=800&h=400&fit=crop',
                    'corporate' => 'https://images.unsplash.com/photo-1511578239043-61e16d6f2896?w=800&h=400&fit=crop',
                    'birthday' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800&h=400&fit=crop',
                    'fashion' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800&h=400&fit=crop',
                ];

                $category = strtolower($event['category']);
                $heroImage = $detailImages[$category] ?? $detailImages['wedding'];
            @endphp

            <img src="{{ $heroImage }}"
                 alt="{{ $event['name'] }}"
                 class="w-full h-64 md:h-96 object-cover">

            <div class="p-8">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-8">
                    <div>
                        <span class="inline-block px-3 py-1 bg-purple-100 text-purple-800 text-xs font-bold rounded-full mb-2">
                            {{ $event['category'] }}
                        </span>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $event['name'] }}</h1>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($event['date'])->format('d M Y') }} • {{ $event['time'] ?? '10:00 AM' }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $event['location'] }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($event['price'] == 0)
                            <p class="text-3xl font-bold text-green-600">Free Entry</p>
                        @else
                            <p class="text-3xl font-bold text-gray-900">₹{{ number_format($event['price']) }}</p>
                            <p class="text-sm text-gray-500">per person</p>
                        @endif
                        <button class="mt-4 w-full md:w-auto bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                            {{ $event['price'] == 0 ? 'Register Now' : 'Book Tickets' }}
                        </button>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">About this Event</h2>
                    <p class="text-gray-700 leading-relaxed mb-6">{{ $event['description'] }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <h3 class="font-semibold text-gray-900 mb-3">Event Details</h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li><strong>Organizer:</strong> {{ $event['organizer'] }}</li>
                                <li><strong>Expected Footfall:</strong> {{ $event['expected_footfall'] }}</li>
                                <li><strong>Category:</strong> {{ $event['category'] }}</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <h3 class="font-semibold text-gray-900 mb-3">What to Expect</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach(($event['stalls'] ?? []) as $stall)
                                    <span class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-medium text-gray-700">
                                        {{ $stall }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Related Products Section --}}
                <div class="border-t border-gray-100 pt-8 mt-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Related Rental Products</h2>
                    <p class="text-gray-600 mb-6">Find vendors and products for this event</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="text-3xl mb-2"></div>
                            <h4 class="font-semibold text-gray-900">Chairs & Tables</h4>
                            <p class="text-sm text-gray-500 mt-1">500+ items available</p>
                        </a>
                        <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="text-3xl mb-2">🎵</div>
                            <h4 class="font-semibold text-gray-900">Sound & DJ</h4>
                            <p class="text-sm text-gray-500 mt-1">150+ systems</p>
                        </a>
                        <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="text-3xl mb-2"></div>
                            <h4 class="font-semibold text-gray-900">Lighting & Decor</h4>
                            <p class="text-sm text-gray-500 mt-1">300+ options</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
