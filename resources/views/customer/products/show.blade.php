@extends('layouts.customer')

@section('title', $product->name . ' - RentalPro')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-500 mb-6 flex items-center space-x-2">
            <a href="{{ route('customer.home') }}" class="hover:text-blue-600 transition">Home</a>
            <span>/</span>
            <a href="{{ route('customer.categories.show', $product->category->slug) }}"
                class="hover:text-blue-600 transition">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-gray-900 font-medium truncate">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left: Images & Details --}}
            <div class="lg:col-span-2 space-y-6">
                @php
                    // Safely decode images JSON string to array (always ensure it's an array)
$images = $product->images;

if (is_string($images)) {
    $images = json_decode($images, true) ?? [];
}

if (!is_array($images)) {
    $images = [];
}

$mainImage = !empty($images)
    ? asset('storage/' . $images[0])
    : 'https://images.unsplash.com/photo-1503602642458-232111445657?w=800&h=450&fit=crop';
                @endphp

                {{-- Main Image --}}
                <div
                    class="bg-gray-100 rounded-xl overflow-hidden aspect-video flex items-center justify-center relative group">
                    <img src="{{ $mainImage }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                    @if ($product->is_featured)
                        <span
                            class="absolute top-4 left-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                            ⭐ Featured
                        </span>
                    @endif
                </div>

                {{-- Thumbnails (if more than 1 image) --}}
                @if (count($images) > 1)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach ($images as $index => $img)
                            @if ($index < 4)
                                {{-- Limit to 4 thumbnails for clean UI --}}
                                <div
                                    class="bg-gray-100 rounded-lg overflow-hidden aspect-square cursor-pointer border-2 border-transparent hover:border-blue-500 transition">
                                    <img src="{{ asset('storage/' . $img) }}" alt="Thumbnail {{ $index + 1 }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                {{-- Product Info --}}
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                            <div class="flex items-center space-x-4">
                                <span class="text-blue-600 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    {{ $product->vendor->name ?? 'Unknown Vendor' }}
                                </span>
                                <span class="text-gray-300">|</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="text-lg font-bold mr-1">{{ $averageRating }}</span>

                                    {{-- Dynamic Star Icons --}}
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= round($averageRating))
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endif
                                    @endfor

                                    <span class="text-gray-500 ml-2 text-sm">({{ $totalReviews }} reviews)</span>
                                </div>
                            </div>
                        </div>

                        {{-- Share Button --}}
                        <button onclick="shareOnWhatsApp()"
                            class="p-2 bg-gray-100 rounded-full hover:bg-green-100 hover:text-green-600 transition"
                            title="Share on WhatsApp">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.514-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                        </button>
                    </div>

                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        <p>{{ $product->description }}</p>
                    </div>
                </div>

                {{-- Reviews Section --}}
                <div class="border-t pt-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Customer Reviews</h3>
                    @if (count($reviews) > 0)
                        <div class="space-y-4">
                            @foreach ($reviews as $review)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-semibold text-gray-900">{{ $review->customer->name }}</span>
                                        <span
                                            class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">No reviews yet. Be the first to review this product!</p>
                    @endif
                </div>
            </div>

            {{-- Right: Booking Card --}}
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 sticky top-24">
                    <div class="flex items-baseline mb-2">
                        <span
                            class="text-3xl font-bold text-gray-900">₹{{ number_format($product->price_per_unit) }}</span>
                        <span class="text-gray-500 ml-1">/ {{ str_replace('_', ' ', $product->rental_type) }}</span>
                    </div>

                    @if ($product->security_deposit > 0)
                        <p class="text-sm text-gray-600 mb-6">Refundable Security Deposit: <span
                                class="font-semibold text-gray-900">₹{{ number_format($product->security_deposit) }}</span>
                        </p>
                    @endif

                    <form action="{{ route('customer.checkout.index', $product->slug) }}" method="GET" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" required min="{{ date('Y-m-d') }}"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                            <input type="date" name="end_date" required min="{{ date('Y-m-d') }}"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" name="quantity" min="1" max="{{ $product->available_quantity }}"
                                value="1" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <p class="text-xs text-gray-500 mt-1">{{ $product->available_quantity }} units available</p>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5 duration-200">
                            Book Now
                        </button>

                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->vendor->phone ?? '') }}?text=Hi, I'm interested in {{ urlencode($product->name) }}"
                            target="_blank"
                            class="block w-full text-center border border-gray-300 text-gray-700 py-3 rounded-lg font-medium hover:bg-gray-50 transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.514-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            Contact Vendor
                        </a>
                    </form>

                    <div class="mt-6 pt-6 border-t border-gray-100 flex items-center text-xs text-gray-500 space-x-4">
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1 text-green-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg> Verified Vendor</span>
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1 text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg> Secure Payment</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->count() > 0)
            <div class="mt-16">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Similar Products You Might Like</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        @php
                            $relImages = is_string($related->images)
                                ? json_decode($related->images, true)
                                : $related->images;
                            $relImg = !empty($relImages)
                                ? asset('storage/' . $relImages[0])
                                : 'https://images.unsplash.com/photo-1503602642458-232111445657?w=400&h=400&fit=crop';
                        @endphp
                        <a href="{{ route('customer.products.show', $related->slug) }}"
                            class="group bg-white rounded-xl shadow-sm hover:shadow-lg transition duration-300 overflow-hidden border border-gray-100">
                            <div class="aspect-square overflow-hidden">
                                <img src="{{ $relImg }}" alt="{{ $related->name }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-900 line-clamp-1 mb-1">{{ $related->name }}</h4>
                                <p class="text-sm text-gray-500 mb-2">{{ $related->vendor->name ?? 'Unknown' }}</p>
                                <p class="text-lg font-bold text-blue-600">₹{{ number_format($related->price_per_unit) }}
                                    <span
                                        class="text-xs font-normal text-gray-500">/{{ str_replace('_', ' ', $related->rental_type) }}</span>
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent("Check out this amazing rental: {{ $product->name }}");
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        }
    </script>
@endsection
