@extends('layouts.customer')

@section('title', 'Home - RentalPro Marketplace')

@section('content')
    {{-- Main Content (Served from Cache::rememberForever for instant load) --}}
    <div class="space-y-8 animate-fade-in">

        {{-- 1. HERO BANNER CAROUSEL (Furlenco-style full-width banner + plan-based ads + mosaic grid) --}}
        @php
            $carouselSlides = collect();

            // Build slides from plan-ranked active advertisements first
            if (isset($planPromoBanners) && $planPromoBanners->count() > 0) {
                foreach ($planPromoBanners->take(3) as $ad) {
                    $adImg = $ad->image_url
                        ? ((str_starts_with($ad->image_url, 'http://') || str_starts_with($ad->image_url, 'https://'))
                            ? $ad->image_url
                            : asset('media/' . ltrim($ad->image_url, '/')))
                        : 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=900&h=600&fit=crop';

                    $priceLine = $ad->product
                        ? '₹' . number_format($ad->product->price_per_unit) . ' / ' . str_replace('_', ' ', $ad->product->rental_type)
                        : ($ad->category?->name ?? 'Exclusive Rental Deals');

                    $carouselSlides->push([
                        'badge' => $ad->plan_badge ?? 'Premium Spotlight',
                        'brand' => strtoupper($ad->vendor?->name ?? 'RENTALPRO'),
                        'title' => $ad->title,
                        'subtitle' => $ad->category ? 'Featured in ' . $ad->category->name : 'Top-rated partner showcase',
                        'highlight' => $priceLine,
                        'cta_text' => 'Rent Now',
                        'cta_url' => $ad->target_url,
                        'perks' => [
                            'Verified Partner',
                            $ad->vendor?->city?->name ? $ad->vendor->city->name . ' Delivery' : 'Fast Delivery',
                            'Secure Razorpay',
                        ],
                        'image' => $adImg,
                        'bg' => 'from-[#311f54] via-[#40286b] to-[#261745]',
                    ]);
                }
            }

            // Add Active Festival / Seasonal Campaign Slide
            if (isset($activeCampaign) && $activeCampaign) {
                $campImg = $activeCampaign->banner_image
                    ? ((str_starts_with($activeCampaign->banner_image, 'http://') || str_starts_with($activeCampaign->banner_image, 'https://'))
                        ? $activeCampaign->banner_image
                        : asset('media/' . ltrim($activeCampaign->banner_image, '/')))
                    : 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=900&h=600&fit=crop';

                $carouselSlides->push([
                    'badge' => ($activeCampaign->type ?? 'Festival') . ' Special',
                    'brand' => 'FESTIVAL OFFERS',
                    'title' => $activeCampaign->name,
                    'subtitle' => Str::limit($activeCampaign->description ?? 'Celebrate with festive rental savings across Surat & India.', 72),
                    'highlight' => ($activeCampaign->discount_value ? 'Up to ' . (int) $activeCampaign->discount_value . ($activeCampaign->discount_type === 'Percentage' ? '% OFF' : '₹ OFF') : 'Limited Time Offer'),
                    'cta_text' => 'Grab Offer',
                    'cta_url' => '#festival-offers',
                    'perks' => ['Instant Coupon Code', 'Wedding & Event Deals', 'Limited Period'],
                    'image' => $campImg,
                    'bg' => 'from-[#4c1d3d] via-[#6b2150] to-[#34122d]',
                ]);
            }

            // Ensure Property Rent & All-Needs Signature Slides are included
            $carouselSlides->push([
                'badge' => 'Property Rent Feature',
                'brand' => 'SPACES BY RENTALPRO',
                'title' => 'Flats, Villas, Wedding Venues & Shops!',
                'subtitle' => 'Verified properties in Vesu, Piplod, Dumas Road & Adajan',
                'highlight' => 'From ₹18,500 / day & ₹21,000 / mo',
                'cta_text' => 'Explore Properties',
                'cta_url' => route('customer.properties.index'),
                'perks' => ['Zero Brokerage', 'Verified Owners', 'Instant Visit Booking'],
                'image' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=900&h=600&fit=crop',
                'bg' => 'from-[#172b53] via-[#1e3a6e] to-[#132142]',
            ]);

            $mosaicPool = collect();
            if (isset($featuredProducts)) {
                foreach ($featuredProducts->take(6) as $fp) {
                    $mosaicPool->push($fp->first_image_url);
                }
            }
            if (isset($propertyListings)) {
                foreach ($propertyListings->take(4) as $pp) {
                    $mosaicPool->push($pp->first_image_url);
                }
            }
            $defaultMosaic = [
                'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=300&fit=crop',
            ];
            while ($mosaicPool->count() < 6) {
                $mosaicPool->push($defaultMosaic[$mosaicPool->count() % count($defaultMosaic)]);
            }
            $mosaicImages = $mosaicPool->take(6)->values();
        @endphp

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">
            <div class="relative rounded-2xl overflow-hidden shadow-2xl select-none" id="heroBannerCarousel"
                onmouseenter="pauseHeroCarousel()" onmouseleave="resumeHeroCarousel()">

                {{-- Slides Track --}}
                <div class="flex transition-transform duration-500 ease-out" id="heroCarouselTrack">
                    @foreach ($carouselSlides as $idx => $slide)
                        <div class="w-full flex-shrink-0 relative bg-gradient-to-r {{ $slide['bg'] }} text-white overflow-hidden min-h-[360px] md:min-h-[430px] flex items-center">
                            {{-- Left Content --}}
                            <div class="relative z-20 w-full md:w-[56%] px-8 sm:px-14 py-10 md:py-12">
                                <div class="inline-flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 rounded-full bg-white/15 border border-white/25 text-amber-300 text-xs font-bold tracking-wide">
                                        {{ $slide['badge'] }}
                                    </span>
                                    <span class="text-xs font-bold tracking-widest text-purple-200/90 uppercase">
                                        {{ $slide['brand'] }}
                                    </span>
                                </div>

                                <h1 class="text-2xl sm:text-4xl md:text-[40px] font-extrabold leading-tight text-white mb-2">
                                    {{ $slide['title'] }}
                                </h1>
                                <p class="text-sm sm:text-base text-purple-100/90 mb-3">
                                    {{ $slide['subtitle'] }}
                                </p>

                                <p class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight mb-6">
                                    {{ $slide['highlight'] }}
                                </p>

                                <div class="flex flex-wrap items-center gap-4 mb-6">
                                    <a href="{{ $slide['cta_url'] }}"
                                        class="inline-flex items-center justify-center bg-white text-slate-900 hover:bg-amber-300 px-8 py-3 rounded-lg font-bold text-sm sm:text-base shadow-lg transition transform hover:-translate-y-0.5">
                                        {{ $slide['cta_text'] }}
                                    </a>
                                    <a href="{{ route('customer.vendor.register') }}"
                                        class="inline-flex items-center justify-center bg-white/10 hover:bg-white/20 text-white border border-white/30 px-5 py-3 rounded-lg font-semibold text-xs sm:text-sm transition">
                                        List Your Products →
                                    </a>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs sm:text-sm text-purple-100 font-medium">
                                    @foreach ($slide['perks'] as $perk)
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                                            {{ $perk }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Right Angled Mosaic Showcase (Furlenco Aesthetic) --}}
                            <div class="hidden md:block absolute right-[-4%] top-[-15%] bottom-[-15%] w-[50%] overflow-hidden pointer-events-none">
                                <div class="w-full h-full grid grid-cols-3 gap-3.5 p-4 transform -rotate-12 scale-110">
                                    @foreach ($mosaicImages as $mIdx => $mImg)
                                        @php
                                            $tileImg = $mIdx === 1 ? $slide['image'] : $mImg;
                                        @endphp
                                        <div class="rounded-2xl bg-white/15 backdrop-blur-sm p-2 shadow-xl border border-white/15 overflow-hidden aspect-[4/3]">
                                            <img src="{{ $tileImg }}" alt="Featured Rental" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                                class="w-full h-full object-cover rounded-xl">
                                        </div>
                                    @endforeach
                                </div>
                                <div class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#311f54] via-[#311f54]/60 to-transparent"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Previous / Next Arrows --}}
                @if ($carouselSlides->count() > 1)
                    <button type="button" onclick="moveHeroSlide(-1)" aria-label="Previous slide"
                        class="absolute left-3 top-1/2 -translate-y-1/2 z-30 w-10 h-14 rounded-lg bg-white/20 hover:bg-white/35 backdrop-blur-sm text-white flex items-center justify-center transition shadow">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button type="button" onclick="moveHeroSlide(1)" aria-label="Next slide"
                        class="absolute right-3 top-1/2 -translate-y-1/2 z-30 w-10 h-14 rounded-lg bg-white/20 hover:bg-white/35 backdrop-blur-sm text-white flex items-center justify-center transition shadow">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    {{-- Dots Pagination --}}
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2" id="heroCarouselDots">
                        @foreach ($carouselSlides as $idx => $slide)
                            <button type="button" onclick="goToHeroSlide({{ $idx }})"
                                class="h-2 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-7 bg-white' : 'w-2 bg-white/40 hover:bg-white/70' }}"
                                aria-label="Go to slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Focused Search & Discovery Spotlight Section (Restored Bold Visual Presence Below Banner) --}}
            <div class="mt-8 relative rounded-3xl overflow-hidden shadow-2xl border border-indigo-200/30">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-blue-950 to-purple-950"></div>
                <div class="relative z-10 px-6 sm:px-10 py-10 md:py-12 text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-amber-300 text-xs font-bold uppercase tracking-wider mb-4 backdrop-blur-sm">
                        India's Fast-Growing Wedding, Event & Property Rental Marketplace
                    </div>

                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-3 leading-tight tracking-tight">
                        {{ __('Rent Anything,') }} <span class="italic text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-rose-300 to-orange-400">{{ __('Anywhere') }}</span>
                    </h2>
                    <p class="text-sm sm:text-lg text-gray-200 mb-7 max-w-2xl mx-auto">
                        {{ __('From wedding chairs to DSLR cameras. Trusted vendors, secure bookings, unforgettable experiences.') }}
                    </p>

                    {{-- Frosted Glass Search Bar --}}
                    <div class="max-w-4xl mx-auto bg-white/10 backdrop-blur-md rounded-2xl p-3 shadow-2xl border border-white/20">
                        <form action="{{ route('customer.search') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                            <div class="flex-1 relative">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input type="text" name="q" value="{{ request('q') }}"
                                    placeholder="{{ __('What do you need? (e.g., Wedding Chairs)') }}"
                                    class="w-full pl-12 pr-4 py-4 rounded-xl bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition">
                            </div>
                            <div class="relative md:w-64">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <input type="text" name="location" value="{{ request('location') }}"
                                    placeholder="{{ __('Location (e.g., Surat)') }}"
                                    class="w-full pl-12 pr-4 py-4 rounded-xl bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition">
                            </div>
                            <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-300">
                                {{ __('Search') }}
                            </button>
                        </form>
                    </div>

                    {{-- Quick Action Pills --}}
                    <div class="flex flex-wrap justify-center gap-2.5 mt-6">
                        <button type="button" onclick="detectNearbyFromBrowser('rent', true)"
                            class="px-4 py-2 rounded-full bg-[#00898F] hover:bg-[#007378] text-white text-xs font-bold border border-teal-300/40 backdrop-blur-sm transition shadow-lg">
                            Nearby Rentals (Use My GPS)
                        </button>
                        <a href="#ladies-fashion"
                            class="px-4 py-2 rounded-full bg-rose-500/85 hover:bg-rose-500 text-white text-xs font-bold border border-rose-300/40 backdrop-blur-sm transition animate-float-slow">
                            Sarees, Kurtis &amp; Jewellery
                        </a>
                        <a href="#program-combos"
                            class="px-4 py-2 rounded-full bg-indigo-500/80 hover:bg-indigo-500 text-white text-xs font-bold border border-indigo-300/40 backdrop-blur-sm transition">
                            College &amp; Baby Shower Combos
                        </a>
                        <a href="{{ route('customer.properties.index') }}"
                            class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold border border-white/20 backdrop-blur-sm transition">
                            Property Rent
                        </a>
                        <a href="#festival-offers"
                            class="px-4 py-2 rounded-full bg-amber-500/80 hover:bg-amber-500 text-white text-xs font-bold border border-amber-300/40 backdrop-blur-sm transition">
                            Festival Offers
                        </a>
                        <button type="button" onclick="openQuickPostModal()"
                            class="px-4 py-2 rounded-full bg-emerald-500/85 hover:bg-emerald-500 text-white text-xs font-bold border border-emerald-300/40 backdrop-blur-sm transition">
                            Quick Post Need
                        </button>
                    </div>

                    {{-- Highlighted Stat Cards --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 max-w-4xl mx-auto">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <p class="text-2xl md:text-3xl font-bold text-white">{{ max(25, $stats['products'] ?? 0) }}+</p>
                            <p class="text-gray-300 text-xs sm:text-sm mt-1">{{ __('Products') }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <p class="text-2xl md:text-3xl font-bold text-white">{{ max(10, $stats['vendors'] ?? 0) }}+</p>
                            <p class="text-gray-300 text-xs sm:text-sm mt-1">{{ __('Vendors') }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <p class="text-2xl md:text-3xl font-bold text-white">{{ $stats['categories'] ?? 24 }}+</p>
                            <p class="text-gray-300 text-xs sm:text-sm mt-1">{{ __('Categories') }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <p class="text-2xl md:text-3xl font-bold text-white">4.9★</p>
                            <p class="text-gray-300 text-xs sm:text-sm mt-1">{{ __('Rating') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. PLAN-PRIORITY ADVERTISEMENT BANNERS (Ranked by Vendor Subscription Plan & Package Tier) --}}
        @if (isset($planPromoBanners) && $planPromoBanners->count() > 0)
            @php
                $primaryAd = $planPromoBanners->first();
                $secondaryAds = $planPromoBanners->skip(1)->take(3);
            @endphp
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-600">Plan-Boosted Spotlight Ads</span>
                        <h2 class="text-2xl font-bold text-gray-900">Top Promoted Sellers & Deals</h2>
                    </div>
                    <a href="{{ route('customer.vendor.register') }}"
                        class="text-xs sm:text-sm font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 px-3.5 py-2 rounded-lg transition">
                        Become a Seller &amp; Advertise →
                    </a>
                </div>

                {{-- Primary Hero Ad Banner --}}
                <a href="{{ $primaryAd->target_url }}" class="block group mb-6">
                    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-purple-700 rounded-2xl p-8 md:p-10 text-white shadow-xl hover:shadow-2xl transition duration-300 relative overflow-hidden">
                        @if ($primaryAd->image_url)
                            @php
                                $bannerImg = (str_starts_with($primaryAd->image_url, 'http://') || str_starts_with($primaryAd->image_url, 'https://'))
                                    ? $primaryAd->image_url
                                    : asset('media/' . ltrim($primaryAd->image_url, '/'));
                            @endphp
                            <img src="{{ $bannerImg }}" alt="{{ $primaryAd->title }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover opacity-25 group-hover:scale-105 transition duration-500">
                        @endif
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="max-w-2xl">
                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-900 shadow">
                                        {{ $primaryAd->plan_badge ?? 'Premium Spotlight' }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white/15 backdrop-blur-sm">
                                        {{ $primaryAd->type }}
                                    </span>
                                    @if ($primaryAd->vendor?->city?->name)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white/15">
                                            {{ $primaryAd->vendor->city->name }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-2xl md:text-3xl font-extrabold mb-2">{{ $primaryAd->title }}</h3>
                                <p class="text-sm md:text-base text-blue-100">
                                    By {{ $primaryAd->vendor?->name ?? 'RentalPro Official' }}
                                    @if ($primaryAd->category)
                                        • {{ $primaryAd->category->name }}
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex items-center justify-center bg-white text-indigo-700 px-7 py-3.5 rounded-xl font-bold hover:bg-blue-50 transform group-hover:scale-105 transition duration-300 shadow-lg shrink-0">
                                Explore Deal →
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Secondary Tiered Ad Cards --}}
                @if ($secondaryAds->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ($secondaryAds as $ad)
                            @php
                                $adImg = $ad->image_url
                                    ? ((str_starts_with($ad->image_url, 'http://') || str_starts_with($ad->image_url, 'https://'))
                                        ? $ad->image_url
                                        : asset('media/' . ltrim($ad->image_url, '/')))
                                    : 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=700&h=400&fit=crop';
                            @endphp
                            <a href="{{ $ad->target_url }}"
                                class="group relative rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition duration-300 bg-slate-900 text-white min-h-[170px] flex flex-col justify-end p-5">
                                <img src="{{ $adImg }}" alt="{{ $ad->title }}" loading="lazy"
                                    class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:scale-110 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-transparent"></div>
                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-sm">
                                            {{ $ad->plan_badge ?? 'Verified' }}
                                        </span>
                                        <span class="text-[10px] uppercase tracking-wider text-amber-300 font-semibold">
                                            {{ $ad->type }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-base line-clamp-2 mb-1">{{ $ad->title }}</h4>
                                    <p class="text-xs text-gray-300">{{ $ad->vendor?->name ?? 'Official Partner' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- 2A. NEARBY RENTALS BY GPS DISTANCE (100% Free Browser Geolocation + MySQL Haversine) --}}
        <section id="nearby-rentals" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6 sm:p-7">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#E6F7F7] text-[#00898F] mb-1.5">
                            Live Nearby Sellers
                        </span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#1C1C28]">
                            Nearby Rental Products Near You
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                            @if (!empty($geo['active']))
                                Sorted closest to farthest from your current browser location using MySQL Haversine distance.
                            @else
                                Allow one-click browser GPS location to filter and place the nearest rental sellers right on top.
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button type="button" onclick="detectNearbyFromBrowser('rent', false)"
                            class="px-4 py-2.5 rounded-xl bg-[#00898F] hover:bg-[#007378] text-white text-xs font-bold shadow transition">
                            {{ !empty($geo['active']) ? 'Refresh My GPS Location' : 'Detect My Location (Free GPS)' }}
                        </button>
                        <a href="{{ route('customer.search', array_filter(['mode' => 'rent', 'sort_by' => !empty($geo['active']) ? 'nearby' : null, 'lat' => $geo['lat'] ?? null, 'lng' => $geo['lng'] ?? null])) }}"
                            class="px-4 py-2.5 rounded-xl border border-[#311F54] text-[#311F54] hover:bg-[#311F54] hover:text-white text-xs font-bold transition">
                            View All Nearby Rentals →
                        </a>
                    </div>
                </div>

                @if (isset($nearbyRentalProducts) && $nearbyRentalProducts->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($nearbyRentalProducts as $nearItem)
                            <a href="{{ route('customer.products.show', $nearItem->slug ?? $nearItem->id) }}"
                                class="group bg-[#F7F7FA] hover:bg-white rounded-2xl border border-gray-200/70 hover:shadow-xl overflow-hidden flex flex-col transition">
                                <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                                    <img src="{{ $nearItem->first_image_url }}" alt="{{ $nearItem->name }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @if ($nearItem->distance_label)
                                        <span class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#00898F] text-white shadow">
                                            {{ $nearItem->distance_label }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 flex flex-col flex-grow">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#00898F] mb-1">
                                        {{ $nearItem->vendor?->name ?? 'Seller' }}{{ $nearItem->vendor?->city?->name ? ' • ' . $nearItem->vendor->city->name : '' }}
                                    </p>
                                    <h3 class="font-bold text-sm text-[#1C1C28] line-clamp-2 group-hover:text-[#00898F] transition mb-2">
                                        {{ $nearItem->name }}
                                    </h3>
                                    <div class="mt-auto pt-2 border-t border-gray-200/70 flex items-center justify-between">
                                        @include('customer.partials.product-price', ['product' => $nearItem, 'compact' => true])
                                        <span class="text-xs font-bold text-[#311F54]">Rent →</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-300 bg-[#F7F7FA] p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs sm:text-sm text-gray-600">
                            @if (!empty($geo['active']))
                                No rental sellers found within the selected radius. Try clearing GPS filters or browsing all listings.
                            @else
                                Click <strong>Detect My Location (Free GPS)</strong> to rank nearest wedding, fashion, camera, and property rentals on top.
                            @endif
                        </p>
                        @if (!empty($geo['active']))
                            <button type="button" onclick="clearCustomerGps()" class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-xs font-bold text-gray-700">
                                Clear GPS Filter
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        {{-- 2B. LADIES FASHION BOUTIQUE — SAREE, KURTI, JEWELLERY & BRIDAL (RENT & BUY) --}}
        <section id="ladies-fashion" class="bg-gradient-to-br from-rose-50 via-pink-50/70 to-amber-50 py-14 border-y border-rose-200/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between md:items-end gap-4 mb-8">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200 mb-2">
                            Curated Women's Wardrobe — Rent or Buy
                        </span>
                        <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900">
                            Sarees, Kurtis, Jewellery &amp; <span class="italic text-rose-600">Bridal Couture</span>
                        </h2>
                        <p class="text-gray-600 mt-1 text-sm sm:text-base">Handpicked Banarasi silk sarees, Chikankari kurtis, Polki &amp; AD jewellery for weddings, baby showers &amp; festive glow.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('customer.search', ['category' => 'designer-sarees']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white border border-gray-200 text-[#1C1C28] hover:border-[#00898F] hover:text-[#00898F] transition shadow-sm">Sarees</a>
                        <a href="{{ route('customer.search', ['category' => 'kurtis-anarkali-sets']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white border border-gray-200 text-[#1C1C28] hover:border-[#00898F] hover:text-[#00898F] transition shadow-sm">Kurtis</a>
                        <a href="{{ route('customer.search', ['category' => 'bridal-jewellery-sets']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white border border-gray-200 text-[#1C1C28] hover:border-[#00898F] hover:text-[#00898F] transition shadow-sm">Jewellery</a>
                        <a href="{{ route('customer.categories.show', 'fashion-attire') }}" class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#00898F] text-white hover:bg-[#006E73] transition shadow-sm">Explore All Fashion →</a>
                    </div>
                </div>

                @if (isset($fashionProducts) && $fashionProducts->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($fashionProducts->take(8) as $fItem)
                            <a href="{{ route('customer.products.show', $fItem->slug ?? $fItem->id) }}"
                                class="group hover-lift bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden flex flex-col">
                                <div class="relative aspect-[4/3] overflow-hidden bg-[#F7F7FA]">
                                    <img src="{{ $fItem->first_image_url }}" alt="{{ $fItem->name }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @if ($fItem->has_discount)
                                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-[#00898F] text-white shadow">
                                            {{ $fItem->discount_percentage }}% OFF
                                        </span>
                                    @endif
                                    @if ($fItem->combo_tag)
                                        <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-[#311F54] shadow">
                                            {{ $fItem->combo_tag }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 flex flex-col flex-grow">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#00898F] mb-1">
                                        {{ $fItem->subcategory?->name ?? $fItem->category?->name ?? 'Fashion' }}
                                    </p>
                                    <h3 class="font-bold text-[#1C1C28] text-sm sm:text-base line-clamp-2 group-hover:text-[#00898F] transition mb-2">
                                        {{ $fItem->name }}
                                    </h3>
                                    <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                        @include('customer.partials.product-price', ['product' => $fItem, 'compact' => true, 'showBuyLine' => true])
                                        <span class="px-3 py-1.5 rounded-lg bg-[#F3F0FA] text-[#311F54] text-xs font-bold group-hover:bg-[#311F54] group-hover:text-white transition shrink-0">
                                            View →
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- 2C. COLLEGE PROGRAM & BABY SHOWER COMBO PACKAGES --}}
        <section id="program-combos" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row justify-between md:items-end gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 mb-2">
                        All-in-One Celebration &amp; Campus Combos
                    </span>
                    <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gray-900">
                        Special Rental Combos for Every Program
                    </h2>
                    <p class="text-gray-600 mt-1 text-sm sm:text-base">Save up to 30% with curated packages for College Fests, Baby Showers &amp; Wedding Functions.</p>
                </div>
                <button type="button" onclick="openQuickPostModal('Custom Program Rental Combo', 'Event Combo')"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-rose-600 text-white text-xs font-bold shadow hover:shadow-lg transition whitespace-nowrap">
                    Customize Combo in Post Modal →
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- College Program Combo --}}
                <div class="hover-lift relative rounded-3xl overflow-hidden shadow-xl bg-gradient-to-br from-indigo-900 via-blue-900 to-slate-900 text-white p-7 flex flex-col justify-between min-h-[260px]">
                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-cyan-400 text-slate-950 mb-3">College Program Special</span>
                        <h3 class="font-display text-2xl font-bold mb-2">College Fest, Annual Day &amp; Farewell Combo</h3>
                        <p class="text-xs text-blue-100 leading-relaxed mb-4">Includes 24ft Stage Setup, 8000W JBL Line Array DJ, P3 LED Backdrop Wall, 6 Cordless Mics &amp; Party Lighting.</p>
                    </div>
                    <div class="relative z-10 flex items-center justify-between pt-4 border-t border-white/15">
                        <div>
                            <span class="text-xs text-cyan-200 block">Combo Starts At</span>
                            <span class="text-xl font-extrabold">₹28,500</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('customer.search', ['combo' => 'College Program', 'mode' => 'rent']) }}"
                                class="px-4 py-2 bg-white text-indigo-900 rounded-xl text-xs font-bold hover:bg-cyan-50 transition">View Combo →</a>
                        </div>
                    </div>
                </div>

                {{-- Baby Shower Combo --}}
                <div class="hover-lift relative rounded-3xl overflow-hidden shadow-xl bg-gradient-to-br from-rose-600 via-pink-600 to-amber-500 text-white p-7 flex flex-col justify-between min-h-[260px]">
                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white text-rose-700 mb-3">Baby Shower (Godh Bharai)</span>
                        <h3 class="font-display text-2xl font-bold mb-2">Pastel Floral Jhula, Decor &amp; Saree Mom Combo</h3>
                        <p class="text-xs text-rose-50 leading-relaxed mb-4">Dreamy Floral Jhula Swing, "Oh Baby" Neon Arch, 40 Pastel Chairs + Blush Organza Saree &amp; Pearl AD Jewellery.</p>
                    </div>
                    <div class="relative z-10 flex items-center justify-between pt-4 border-t border-white/20">
                        <div>
                            <span class="text-xs text-rose-100 block">Combo Starts At</span>
                            <span class="text-xl font-extrabold">₹13,500</span>
                        </div>
                        <a href="{{ route('customer.search', ['combo' => 'Baby Shower', 'mode' => 'rent']) }}"
                            class="px-4 py-2 bg-white text-rose-700 rounded-xl text-xs font-bold hover:bg-rose-50 transition">Explore Combo →</a>
                    </div>
                </div>

                {{-- Ladies Fashion & Bridal Combo --}}
                <div class="hover-lift relative rounded-3xl overflow-hidden shadow-xl bg-gradient-to-br from-purple-900 via-fuchsia-800 to-rose-700 text-white p-7 flex flex-col justify-between min-h-[260px]">
                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-300 text-slate-950 mb-3">Ladies Fashion Trio</span>
                        <h3 class="font-display text-2xl font-bold mb-2">Saree / Lehenga + Kurti + Polki Jewellery Combo</h3>
                        <p class="text-xs text-purple-100 leading-relaxed mb-4">Complete 3-function Sangeet, Haldi &amp; Reception styling for brides, sisters &amp; guests — available for Rent OR Buy!</p>
                    </div>
                    <div class="relative z-10 flex items-center justify-between pt-4 border-t border-white/15">
                        <div>
                            <span class="text-xs text-amber-200 block">Rent from ₹899 • Buy too</span>
                            <span class="text-xl font-extrabold">Best Deals</span>
                        </div>
                        <a href="{{ route('customer.search', ['combo' => 'Ladies Fashion Combo']) }}"
                            class="px-4 py-2 bg-amber-300 text-slate-950 rounded-xl text-xs font-bold hover:bg-amber-200 transition">Shop Fashion →</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. PROPERTY RENT SHOWCASE --}}
        @if (isset($propertyListings) && $propertyListings->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row justify-between md:items-end gap-4 mb-8">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 mb-2">
                            Property Rent Feature
                        </span>
                        <h2 class="text-3xl font-bold text-gray-900">Flats, Villas, Party Plots & Commercial Spaces</h2>
                        <p class="text-gray-600 mt-1">Verified monthly & event properties in prime localities with transparent security deposits.</p>
                    </div>
                    <a href="{{ route('customer.properties.index') }}"
                        class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-bold text-sm whitespace-nowrap">
                        View All Properties →
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($propertyListings as $prop)
                        <a href="{{ route('customer.products.show', $prop->slug ?? $prop->id) }}"
                            class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 flex flex-col">
                            <div class="relative aspect-[16/10] overflow-hidden bg-gray-100">
                                <img src="{{ $prop->first_image_url }}" alt="{{ $prop->name }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @if ($prop->property_type)
                                    <span class="absolute top-3 left-3 bg-indigo-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                        {{ $prop->property_type }}
                                    </span>
                                @endif
                                @if ($prop->is_featured)
                                    <span class="absolute top-3 right-3 bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow">
                                        Featured
                                    </span>
                                @endif
                                @if ($prop->property_locality || $prop->property_city)
                                    <span class="absolute bottom-3 left-3 bg-black/75 text-white text-xs font-medium px-3 py-1 rounded-full">
                                        {{ trim(($prop->property_locality ? $prop->property_locality . ', ' : '') . ($prop->property_city ?? 'Surat'), ', ') }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2 group-hover:text-indigo-600 transition">
                                    {{ $prop->name }}
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if ($prop->bhk)
                                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $prop->bhk }}</span>
                                    @endif
                                    @if ($prop->area_sqft)
                                        <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium">{{ number_format($prop->area_sqft) }} sq.ft</span>
                                    @endif
                                    @if ($prop->furnishing)
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-medium">{{ $prop->furnishing }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                                    @include('customer.partials.product-price', ['product' => $prop, 'compact' => false])
                                    <span class="text-xs font-bold text-[#00898F] group-hover:underline">Book / Visit →</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- 4. FESTIVAL OFFERS, CAMPAIGNS & COUPONS --}}
        @if ((isset($festivalCampaigns) && $festivalCampaigns->count() > 0) || (isset($festivalCoupons) && $festivalCoupons->count() > 0))
            <section id="festival-offers" class="bg-gradient-to-br from-amber-50 via-orange-50 to-rose-50 py-14 border-y border-amber-200/70">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between md:items-end gap-4 mb-8">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-800 mb-2">
                                Festival Offers & Live Campaigns
                            </span>
                            <h2 class="text-3xl font-bold text-gray-900">Festive & Wedding Season Savings</h2>
                            <p class="text-gray-600 mt-1">Limited-time seasonal campaigns and instant promo codes for customers.</p>
                        </div>
                        <a href="{{ route('customer.events.index') }}" class="text-sm font-bold text-orange-700 hover:text-orange-900">
                            Explore Upcoming Events →
                        </a>
                    </div>

                    @if (isset($festivalCampaigns) && $festivalCampaigns->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                            @foreach ($festivalCampaigns->take(3) as $camp)
                                @php
                                    $campImg = $camp->banner_image
                                        ? ((str_starts_with($camp->banner_image, 'http://') || str_starts_with($camp->banner_image, 'https://'))
                                            ? $camp->banner_image
                                            : asset('media/' . ltrim($camp->banner_image, '/')))
                                        : 'https://images.unsplash.com/photo-1583936288443-cc473b90f2a7?w=800&h=400&fit=crop';
                                @endphp
                                <div class="relative rounded-2xl overflow-hidden shadow-lg bg-slate-900 text-white p-6 flex flex-col justify-between min-h-[210px]">
                                    <img src="{{ $campImg }}" alt="{{ $camp->name }}" loading="lazy"
                                        class="absolute inset-0 w-full h-full object-cover opacity-30">
                                    <div class="absolute inset-0 bg-gradient-to-br from-purple-950/90 via-rose-900/75 to-amber-900/80"></div>
                                    <div class="relative z-10">
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-950">
                                                {{ $camp->type }} Offer
                                            </span>
                                            @if ($camp->discount_value)
                                                <span class="text-sm font-extrabold text-amber-300">
                                                    Up to {{ (int) $camp->discount_value }}{{ $camp->discount_type === 'Percentage' ? '%' : '₹' }} OFF
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="text-xl font-bold mb-2">{{ $camp->name }}</h3>
                                        <p class="text-xs text-amber-100/90 line-clamp-2 mb-4">{{ $camp->description }}</p>
                                    </div>
                                    <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/15">
                                        <span class="text-xs text-gray-200">Ends {{ $camp->end_date?->format('d M Y') }}</span>
                                        <a href="{{ route('customer.search', ['location' => $camp->target_cities ?: 'Surat']) }}"
                                            class="px-4 py-1.5 bg-white text-purple-900 rounded-lg text-xs font-bold hover:bg-amber-50 transition">
                                            Shop Offer →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (isset($festivalCoupons) && $festivalCoupons->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach ($festivalCoupons as $coupon)
                                <div class="bg-white rounded-xl p-4 border-2 border-dashed border-orange-300 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="px-2.5 py-0.5 rounded bg-orange-50 text-orange-700 font-mono font-extrabold text-xs border border-orange-200">
                                                {{ $coupon->code }}
                                            </span>
                                            <span class="text-xs font-bold text-emerald-700">{{ $coupon->formatted_discount }}</span>
                                        </div>
                                        <p class="font-semibold text-gray-900 text-sm">{{ $coupon->name }}</p>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $coupon->description }}</p>
                                    </div>
                                    <button type="button" onclick="copyPromoCode('{{ $coupon->code }}', this)"
                                        class="mt-3 w-full py-1.5 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition">
                                        Copy Code
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- Lead Generation CTA --}}
        <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 py-12 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">{{ __("Can't find what you need?") }}</h3>
                        <p class="text-white/90 text-lg">{{ __('Post your requirement and let vendors quote you!') }} <span
                                class="font-semibold">(Free)</span></p>
                        <p class="text-white/80 text-sm mt-2">Example: "3 BHK flat in Vesu OR 500 wedding chairs + mandap in Surat"</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="openQuickPostModal()"
                            class="bg-white text-orange-600 px-8 py-4 rounded-xl font-bold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 whitespace-nowrap">
                            {{ __('Quick Post Modal') }}
                        </button>
                        <a href="{{ route('customer.leads.create') }}"
                            class="bg-slate-900/80 text-white px-6 py-4 rounded-xl font-bold shadow-xl hover:bg-slate-900 transition whitespace-nowrap">
                            {{ __('Full Form') }} →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. CATEGORIES SECTION --}}
        @if (isset($categories) && $categories->count() > 0)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ __('Browse by Category') }}</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">{{ __('Find exactly what you need from our wide range of rental categories') }}</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($categories as $cat)
                        <a href="{{ $cat->slug === 'property-rent' ? route('customer.properties.index') : route('customer.categories.show', $cat->slug ?? $cat->id) }}"
                            class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="aspect-square overflow-hidden bg-gray-100">
                                <img src="{{ $cat->image_url }}"
                                    loading="lazy" width="400" height="400" alt="{{ $cat->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                                <h3 class="font-bold text-lg mb-1">{{ $cat->name }}</h3>
                                <p class="text-sm text-gray-200">{{ $cat->products_count }}+ items</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- 6. FEATURED LISTINGS (Plan-Boosted Ranking) --}}
        @if (isset($featuredProducts) && $featuredProducts->count() > 0)
            <div class="bg-gradient-to-b from-gray-50 to-white py-14">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-10">
                        <div>
                            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ __('Featured Listings') }}</h2>
                            <p class="text-gray-600 text-lg">{{ __('Handpicked products for you') }}</p>
                        </div>
                        <a href="{{ route('customer.search', ['location' => 'Surat']) }}"
                            class="mt-4 md:mt-0 text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-2 group">
                            {{ __('View All') }}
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
                                $planSlug = $product->vendor?->activeSubscription?->plan?->slug ?? 'free';
                                $vendorBadge = match ($planSlug) {
                                    'premium' => 'Premium',
                                    'pro' => 'Pro',
                                    default => null,
                                };
                            @endphp
                            <div
                                class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                                <div class="relative overflow-hidden">
                                    <img src="{{ $product->first_image_url }}" loading="lazy" width="600" height="400"
                                        alt="{{ $product->name }}"
                                        class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">

                                    @if ($product->is_featured)
                                        <span
                                            class="absolute top-4 left-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            {{ __('Featured') }}
                                        </span>
                                    @endif
                                    @if ($vendorBadge)
                                        <span
                                            class="absolute top-4 right-4 bg-slate-900/85 backdrop-blur-sm text-amber-300 text-xs font-bold px-3 py-1 rounded-full shadow">
                                            {{ $vendorBadge }}
                                        </span>
                                    @endif

                                    <div
                                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                        <a href="{{ route('customer.products.show', $product->slug ?? $product->id) }}"
                                            class="bg-white text-gray-900 px-6 py-3 rounded-full font-semibold transform translate-y-4 group-hover:translate-y-0 transition duration-300 hover:bg-gray-100">
                                            {{ __('Quick View') }}
                                        </a>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <p class="text-xs text-blue-600 font-semibold uppercase tracking-wide mb-2">
                                        {{ $product->category->name ?? 'Category' }}
                                        @if ($product->vendor?->city?->name)
                                            • {{ $product->vendor->city->name }}
                                        @endif
                                    </p>
                                    <h3 class="font-bold text-gray-900 text-lg mb-3 line-clamp-2">{{ $product->name }}</h3>

                                    <div class="flex items-center justify-between mb-4">
                                        @include('customer.partials.product-price', ['product' => $product, 'compact' => false, 'showBuyLine' => true])
                                        <div class="flex items-center gap-1 bg-amber-50 px-2 py-1 rounded-lg shrink-0">
                                            <span class="text-sm font-semibold text-amber-700">★ 4.8</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('customer.products.show', $product->slug ?? $product->id) }}"
                                        class="block w-full text-center bg-[#311F54] hover:bg-[#00898F] text-white py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                                        {{ __('View Details') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- 7. ATTRACT VENDORS SECTION — "SELL & RENT YOUR PRODUCTS ON RENTALPRO" --}}
        <section id="vendor-grow" class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 mb-3">
                        For Rental Business Owners & Property Managers
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">
                        List, Promote & Scale Your Rentals with RentalPro
                    </h2>
                    <p class="text-gray-300 text-base md:text-lg">
                        Start with a <strong>3-Day Free Trial</strong>, reach high-intent wedding & property renters in Surat & across India, boost products with Homepage Banners, and keep up to <strong>95%</strong> of every booking.
                    </p>
                </div>

                @if (isset($vendorPlans) && $vendorPlans->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
                        @foreach ($vendorPlans->take(4) as $plan)
                            <div class="rounded-2xl p-6 border {{ $plan->is_popular ? 'bg-indigo-900/70 border-amber-400 shadow-2xl' : 'bg-white/5 border-white/15' }} flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <h3 class="font-bold text-lg text-white">{{ $plan->name }}</h3>
                                        @if ($plan->isTrialPlan())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-400 text-slate-950">3-DAY TRIAL</span>
                                        @elseif ($plan->is_popular)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-slate-950">POPULAR</span>
                                        @endif
                                    </div>
                                    <p class="text-3xl font-extrabold text-white mb-1">
                                        {{ (float) $plan->price == 0 ? '₹0' : '₹' . number_format($plan->price) }}
                                        <span class="text-xs font-normal text-gray-300">/{{ $plan->period_label }}</span>
                                    </p>
                                    <p class="text-xs font-bold text-emerald-300 mb-1">
                                        You keep {{ $plan->seller_keep_percent }}%
                                    </p>
                                    <p class="text-xs text-indigo-200 mb-4">
                                        {{ $plan->max_products ?? 'Unlimited' }} listings • {{ $plan->max_featured_products }} featured slots
                                    </p>
                                    @php
                                        $homePlanFeatures = collect($plan->features ?? [])
                                            ->reject(fn ($f) => str_contains(strtolower((string) $f), 'commission'))
                                            ->take(4);
                                    @endphp
                                    @if ($homePlanFeatures->isNotEmpty())
                                        <ul class="space-y-1.5 text-xs text-gray-200 mb-5">
                                            @foreach ($homePlanFeatures as $feat)
                                                <li class="flex items-start gap-1.5">
                                                    <span class="text-emerald-400">✓</span>
                                                    <span>{{ $feat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <a href="{{ route('customer.vendor.register') }}"
                                    class="block w-full text-center py-2.5 rounded-xl font-bold text-sm transition {{ $plan->is_popular ? 'bg-amber-400 hover:bg-amber-300 text-slate-950' : 'bg-white text-slate-900 hover:bg-blue-50' }}">
                                    {{ $plan->isTrialPlan() ? 'Start Free Trial →' : 'Choose ' . $plan->name . ' →' }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="text-center">
                    <a href="{{ route('customer.vendor.register') }}"
                        class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-extrabold shadow-xl transition transform hover:-translate-y-0.5">
                        Become a Seller Now — Get Instant Exposure →
                    </a>
                </div>
            </div>
        </section>

        {{-- 8. WHY CHOOSE US --}}
        <div class="bg-white py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ __('Why Choose RentalPro?') }}</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">{{ __('We make renting simple, affordable, and trustworthy') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">{{ __('Verified Vendors') }}</h3>
                        <p class="text-gray-600 text-sm">All vendors are background checked and verified</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">{{ __('Secure Payments') }}</h3>
                        <p class="text-gray-600 text-sm">100% secure payment with Razorpay protection</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">{{ __('On-Time Delivery') }}</h3>
                        <p class="text-gray-600 text-sm">Guaranteed on-time delivery or money back</p>
                    </div>

                    <div class="text-center p-6 rounded-2xl hover:bg-gray-50 transition duration-300">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M12 12h.01M12 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">{{ __('24/7 Support') }}</h3>
                        <p class="text-gray-600 text-sm">Round the clock customer support</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating Campaign Banner --}}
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
                    <div class="flex-1">
                        <h4 class="font-bold text-sm mb-1 text-gray-900">
                            {{ $activeCampaign->name ?? 'Special Offer' }}</h4>
                        <p class="text-xs text-gray-600 mb-3 line-clamp-2">{{ $activeCampaign->description }}</p>
                        <a href="#festival-offers"
                            class="text-xs text-purple-600 font-bold hover:text-purple-800">View Festival Offers →</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            const track = document.getElementById('heroCarouselTrack');
            const dotsWrap = document.getElementById('heroCarouselDots');
            const totalSlides = track ? track.children.length : 0;
            let currentSlide = 0;
            let carouselTimer = null;

            function renderSlide() {
                if (!track || totalSlides <= 1) return;
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
                if (dotsWrap) {
                    Array.from(dotsWrap.children).forEach((dot, i) => {
                        dot.className = i === currentSlide
                            ? 'h-2 w-7 bg-white rounded-full transition-all duration-300'
                            : 'h-2 w-2 bg-white/40 hover:bg-white/70 rounded-full transition-all duration-300';
                    });
                }
            }

            window.moveHeroSlide = function (delta) {
                if (totalSlides <= 1) return;
                currentSlide = (currentSlide + delta + totalSlides) % totalSlides;
                renderSlide();
            };

            window.goToHeroSlide = function (index) {
                if (totalSlides <= 1) return;
                currentSlide = index;
                renderSlide();
            };

            window.pauseHeroCarousel = function () {
                if (carouselTimer) {
                    clearInterval(carouselTimer);
                    carouselTimer = null;
                }
            };

            window.resumeHeroCarousel = function () {
                if (totalSlides <= 1 || carouselTimer) return;
                carouselTimer = setInterval(() => window.moveHeroSlide(1), 5000);
            };

            if (totalSlides > 1) {
                window.resumeHeroCarousel();
            }
        })();

        function copyPromoCode(code, btn) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code);
            }
            const original = btn.textContent;
            btn.textContent = 'Copied: ' + code + ' ✓';
            btn.classList.add('bg-emerald-600');
            setTimeout(() => {
                btn.textContent = original;
                btn.classList.remove('bg-emerald-600');
            }, 2000);
        }

        setTimeout(function() {
            const floatingAd = document.getElementById('floating-ad');
            if (floatingAd) {
                floatingAd.classList.remove('translate-y-full', 'opacity-0');
            }
        }, 4000);

        function closeFloatingAd() {
            const floatingAd = document.getElementById('floating-ad');
            if (floatingAd) {
                floatingAd.classList.add('translate-y-full', 'opacity-0');
            }
        }
    </script>
@endsection
