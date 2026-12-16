@extends('layouts.vendor')

@section('title', 'Delivery Location')
@section('header_title', 'Delivery Location')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Back Button --}}
        <div>
            <a href="{{ route('vendor.bookings.show', $booking) }}"
               class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Booking Details
            </a>
        </div>

        {{-- Location Info Card --}}
        <div class="card">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $location['customer_name'] }}</h2>
                    <p class="text-sm text-gray-500">{{ $location['address'] }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $location['latitude'] }},{{ $location['longitude'] }}"
                       target="_blank"
                       class="btn-primary inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.806-.984A11.021 11.021 0 0015 7m0 13V7m0 0L9 7" />
                        </svg>
                        Get Directions
                    </a>
                    <a href="tel:{{ $location['customer_phone'] }}"
                       class="btn-secondary inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Call
                    </a>
                </div>
            </div>

            {{-- Map Container --}}
            <div class="relative w-full h-96 bg-gray-100 rounded-lg overflow-hidden">
                {{-- Google Maps Embed --}}
                <iframe
                    width="100%"
                    height="100%"
                    frameborder="0"
                    style="border:0"
                    allowfullscreen
                    src="https://www.google.com/maps/embed/v1/place?key={{ env('GOOGLE_MAPS_API_KEY') }}&q={{ $location['latitude'] }},{{ $location['longitude'] }}&zoom=15">
                </iframe>

                {{-- Alternative: OpenStreetMap (Free, no API key needed) --}}
                {{-- Uncomment below if not using Google Maps --}}
                {{--
                <iframe
                    width="100%"
                    height="100%"
                    frameborder="0"
                    scrolling="no"
                    marginheight="0"
                    marginwidth="0"
                    src="https://www.openstreetmap.org/export/embed.html?bbox={{ $location['longitude'] - 0.01 }},{{ $location['latitude'] - 0.01 }},{{ $location['longitude'] + 0.01 }},{{ $location['latitude'] + 0.01 }}&layer=mapnik&marker={{ $location['latitude'] }},{{ $location['longitude'] }}">
                </iframe>
                --}}
            </div>

            {{-- Coordinates Info --}}
            <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Latitude</p>
                    <p class="font-mono font-medium">{{ $location['latitude'] }}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Longitude</p>
                    <p class="font-mono font-medium">{{ $location['longitude'] }}</p>
                </div>
            </div>
        </div>

        {{-- Delivery Instructions --}}
        @if($booking->delivery_notes)
            <div class="card bg-amber-50 border-amber-200">
                <h3 class="text-lg font-bold text-amber-900 mb-2">Delivery Instructions</h3>
                <p class="text-sm text-amber-800">{{ $booking->delivery_notes }}</p>
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // Optional: Add interactive map features here
        console.log('Map loaded for booking {{ $booking->booking_number }}');
    </script>
    @endpush
@endsection
