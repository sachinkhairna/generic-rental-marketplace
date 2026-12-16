@extends('layouts.customer')

@section('title', 'Home - RentalPro Marketplace')

@section('content')
    {{-- Main Content (Rendered Immediately) --}}
    <div class="space-y-8 animate-fade-in">

        {{-- Hero Section --}}
        <div class="relative min-h-[600px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1920&h=1080&fit=crop"
                    alt="Background" fetchpriority="high" {{-- 👈 Tells browser to load this FIRST --}} class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-900/95 via-purple-900/90 to-blue-900/95"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight fade-in-up">
                    Rent Anything, <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-400">Anywhere</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto fade-in-up"
                    style="animation-delay: 0.1s">
                    From wedding chairs to DSLR cameras. Trusted vendors, secure bookings, unforgettable experiences.
                </p>

                {{-- Search Bar --}}
                <div class="max-w-4xl mx-auto bg-white/10 backdrop-blur-md rounded-2xl p-3 shadow-2xl border border-white/20 fade-in-up"
                    style="animation-delay: 0.2s">
                    <form action="{{ route('customer.search') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                        <div class="flex-1 relative">
                            <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="q" value="{{ request('q') }}"
                                placeholder="What do you need? (e.g., Wedding Chairs)"
                                class="w-full pl-12 pr-4 py-4 rounded-xl bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition">
                        </div>
                        <div class="relative md:w-64">
                            <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <input type="text" name="location" value="{{ request('location') }}"
                                placeholder="Location (e.g., Surat)"
                                class="w-full pl-12 pr-4 py-4 rounded-xl bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition">
                        </div>
                        <button type="submit"
                            class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                            Search
                        </button>
                    </form>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 max-w-4xl mx-auto fade-in-up"
                    style="animation-delay: 0.3s">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <p class="text-3xl font-bold text-white">10,000+</p>
                        <p class="text-gray-300 text-sm mt-1">Products</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <p class="text-3xl font-bold text-white">500+</p>
                        <p class="text-gray-300 text-sm mt-1">Vendors</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <p class="text-3xl font-bold text-white">50,000+</p>
                        <p class="text-gray-300 text-sm mt-1">Happy Customers</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <p class="text-3xl font-bold text-white">4.9★</p>
                        <p class="text-gray-300 text-sm mt-1">Rating</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- A. TOP BANNER --}}
        @if (isset($banners) && $banners->count() > 0)
            @php $topBanner = $banners->first(); @endphp
            <div class="max-w-7xl mx-auto px-4 py-8">
                <a href="{{ $topBanner->link_url ?? '#' }}" class="block group">
                    <div
                        class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white text-center shadow-xl hover:shadow-2xl transition duration-300 relative overflow-hidden">
                        @if ($topBanner->image_url)
                            <img src="{{ asset('storage/' . $topBanner->image_url) }}" alt="{{ $topBanner->title }}"
                                loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:scale-105 transition duration-500">
                        @endif
                        <div class="relative z-10">
                            <h3 class="text-2xl md:text-3xl font-bold mb-3">{{ $topBanner->title }}</h3>
                            <p class="text-lg mb-6 text-blue-100">Click here to explore this exclusive offer!</p>
                            <span
                                class="inline-block bg-white text-blue-600 px-8 py-3 rounded-xl font-bold hover:bg-blue-50 transform group-hover:scale-105 transition duration-300 shadow-lg">
                                Shop Now →
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @endif

        {{-- Lead Generation CTA --}}
        <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 py-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">Can't find what you need?</h3>
                        <p class="text-white/90 text-lg">Post your requirement and let vendors quote you! <span
                                class="font-semibold">(It's Free)</span></p>
                        <p class="text-white/80 text-sm mt-2">Example: "500 chairs + decor for 20 Dec"</p>
                    </div>
                    <a href="{{ route('customer.leads.create') }}"
                        class="bg-white text-orange-600 px-8 py-4 rounded-xl font-bold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 whitespace-nowrap">
                        Post Requirement Now →
                    </a>
                </div>
            </div>
        </div>

        {{-- Categories Section --}}
        @if (isset($categories) && $categories->count() > 0)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Browse by Category</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Find exactly what you need from our wide range of
                        rental categories</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($categories as $cat)
                        <a href="{{ route('customer.categories.show', $cat->slug ?? $cat->id) }}"
                            class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                            {{-- 👈 aspect-square reserves the space BEFORE the image loads, preventing layout shift --}}
                            <div class="aspect-square overflow-hidden bg-gray-100">
                                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=400&h=400&fit=crop"
                                    loading="lazy" width="400" height="400" {{-- 👈 Explicit dimensions help mobile browsers --}}
                                    alt="{{ $cat->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                                <div class="text-3xl mb-2">{{ $cat->icon ?? '📦' }}</div>
                                <h3 class="font-bold text-lg mb-1">{{ $cat->name }}</h3>
                                <p class="text-sm text-gray-200">{{ $cat->products_count }}+ items</p>
                            </div>
                            <div
                                class="absolute inset-0 border-2 border-white/0 group-hover:border-white/30 rounded-2xl transition duration-300">
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Middle Promotional Banners --}}
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <h4 class="font-bold text-2xl">Surat's #1 Event Rental</h4>
                            </div>
                            <p class="text-amber-100 mb-6">5000+ chairs, 200+ tables available</p>
                            <a href="{{ route('customer.categories.show', 'furniture-decor') }}"
                                class="inline-block bg-white text-orange-600 px-6 py-3 rounded-lg font-semibold hover:bg-amber-50 transition shadow-md">
                                Explore Now →
                            </a>
                        </div>
                        <div class="text-7xl opacity-50 hidden lg:block">🏠</div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-purple-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h4 class="font-bold text-2xl">Professional Camera Rental</h4>
                            </div>
                            <p class="text-purple-100 mb-6">DSLR, Mirrorless, Lenses - Starting ₹500/day</p>
                            <a href="{{ route('customer.categories.show', 'electronics-cameras') }}"
                                class="inline-block bg-white text-purple-700 px-6 py-3 rounded-lg font-semibold hover:bg-purple-50 transition shadow-md">
                                Book Now →
                            </a>
                        </div>
                        <div class="text-7xl opacity-50 hidden lg:block">📷</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Featured Products --}}
        @if (isset($featuredProducts) && $featuredProducts->count() > 0)
            <div class="bg-gradient-to-b from-gray-50 to-white py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                        <div>
                            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Featured Listings</h2>
                            <p class="text-gray-600 text-lg">Handpicked products for you</p>
                        </div>
                        <a href="#"
                            class="mt-4 md:mt-0 text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-2 group">
                            View All
                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($featuredProducts as $product)
                            @php
                                $images = is_string($product->images)
                                    ? json_decode($product->images, true)
                                    : $product->images;
                                $imageUrl = !empty($images)
                                    ? asset('storage/' . $images[0])
                                    : 'https://images.unsplash.com/photo-1503602642458-232111445657?w=600&h=400&fit=crop';
                            @endphp

                            <div
                                class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                                <div class="relative overflow-hidden">
                                    {{-- 👈 h-64 reserves exact height, loading="lazy" defers download --}}
                                    <img src="{{ $imageUrl }}" loading="lazy" width="600" height="400"
                                        alt="{{ $product->name }}"
                                        class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">

                                    @if ($product->is_featured)
                                        <span
                                            class="absolute top-4 left-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            ⭐ Featured
                                        </span>
                                    @endif

                                    <button
                                        class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2.5 rounded-full shadow-lg hover:bg-white hover:scale-110 transition duration-300 group/btn">
                                        <svg class="w-5 h-5 text-gray-600 group-hover/btn:text-red-500 transition"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>

                                    <div
                                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                        <a href="{{ route('customer.products.show', $product->id) }}"
                                            class="bg-white text-gray-900 px-6 py-3 rounded-full font-semibold transform translate-y-4 group-hover:translate-y-0 transition duration-300 hover:bg-gray-100">
                                            Quick View
                                        </a>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <p class="text-xs text-blue-600 font-semibold uppercase tracking-wide mb-2">
                                        {{ $product->category->name ?? 'Category' }}</p>
                                    <h3 class="font-bold text-gray-900 text-lg mb-3 line-clamp-2">{{ $product->name }}
                                    </h3>

                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <span
                                                class="text-2xl font-bold text-gray-900">₹{{ number_format($product->price_per_unit) }}</span>
                                            <span
                                                class="text-sm text-gray-500">/{{ str_replace('_', ' ', $product->rental_type) }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 bg-amber-50 px-2 py-1 rounded-lg">
                                            <svg class="w-4 h-4 text-amber-500 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span class="text-sm font-semibold text-gray-700">4.8</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('customer.products.show', $product->id) }}"
                                        class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Campaign Banner --}}
        @if (isset($activeCampaign) && $activeCampaign)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                    <div class="absolute inset-0">
                        <img src="{{ $activeCampaign->banner_image ? asset('storage/' . $activeCampaign->banner_image) : 'https://images.unsplash.com/photo-1583936288443-cc473b90f2a7?w=1200&h=400&fit=crop' }}"
                            loading="lazy" width="1200" height="400" alt="{{ $activeCampaign->title }}"
                            class="w-full h-full object-cover">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-purple-900/90 via-indigo-900/90 to-purple-900/90">
                        </div>
                    </div>

                    <div class="relative z-10 p-8 md:p-12 lg:p-16">
                        <div class="max-w-2xl">
                            <div
                                class="inline-block bg-amber-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-4 animate-pulse">
                                🎉 {{ $activeCampaign->discount_text ?? 'Limited Time Offer' }}
                            </div>
                            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 leading-tight">
                                {{ $activeCampaign->title }}
                            </h2>
                            <p class="text-xl text-purple-100 mb-8">
                                {{ $activeCampaign->description }}
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ $activeCampaign->link_url ?? '#' }}"
                                    class="bg-white text-purple-700 px-8 py-4 rounded-xl font-bold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 text-center">
                                    Explore Offers →
                                </a>
                                <a href="{{ route('customer.events.index') }}"
                                    class="bg-purple-800/50 backdrop-blur-sm text-white border-2 border-white/30 px-8 py-4 rounded-xl font-bold hover:bg-purple-800/70 transition duration-300 text-center">
                                    View All Events
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="absolute top-8 right-8 text-6xl opacity-20 animate-bounce">🪔</div>
                    <div class="absolute bottom-8 right-16 text-5xl opacity-20 animate-pulse">💃</div>
                </div>
            </div>
        @endif

        {{-- Why Choose Us --}}
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose RentalPro?</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">We make renting simple, affordable, and trustworthy
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">Verified Vendors</h3>
                        <p class="text-gray-600 text-sm">All vendors are background checked and verified</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">Secure Payments</h3>
                        <p class="text-gray-600 text-sm">100% secure payment with escrow protection</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">On-Time Delivery</h3>
                        <p class="text-gray-600 text-sm">Guaranteed on-time delivery or money back</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M12 12h.01M12 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">24/7 Support</h3>
                        <p class="text-gray-600 text-sm">Round the clock customer support</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating Banner --}}
        @if (isset($activeCampaign) && $activeCampaign)
            <div id="floating-ad"
                class="fixed bottom-4 right-4 bg-white shadow-2xl rounded-2xl p-5 max-w-sm z-50 border-2 border-purple-200 transform translate-y-full opacity-0 transition-all duration-500">
                <button onclick="closeFloatingAd()"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="flex items-start gap-3">
                    <div class="text-3xl">🎉</div>
                    <div class="flex-1">
                        <h4 class="font-bold text-sm mb-1 text-gray-900">
                            {{ $activeCampaign->discount_text ?? 'Special Offer' }}</h4>
                        <p class="text-xs text-gray-600 mb-3 line-clamp-2">{{ $activeCampaign->description }}</p>
                        <a href="{{ $activeCampaign->link_url ?? '#' }}"
                            class="text-xs text-purple-600 font-bold hover:text-purple-800">View Offer →</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Lightweight Script for Floating Ad Only --}}
    <script>
        // Show floating ad after 5 seconds (No skeleton delay needed)
        setTimeout(function() {
            const floatingAd = document.getElementById('floating-ad');
            if (floatingAd) {
                floatingAd.classList.remove('translate-y-full', 'opacity-0');
            }
        }, 5000);

        function closeFloatingAd() {
            const floatingAd = document.getElementById('floating-ad');
            if (floatingAd) {
                floatingAd.classList.add('translate-y-full', 'opacity-0');
            }
        }
    </script>
@endsection
