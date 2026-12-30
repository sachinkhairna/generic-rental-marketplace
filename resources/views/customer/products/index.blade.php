@extends('layouts.customer')

@section('title', $category->name . ' - RentalPro Marketplace')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- Breadcrumb --}}
        <nav class="flex mb-4 text-sm text-gray-500">
            <a href="{{ route('customer.home') }}" class="hover:text-blue-600 transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium capitalize">{{ $category->name }}</span>
        </nav>

        {{-- Plan-Weighted Category Banner Ads & Active Festival Strip --}}
        @if ((isset($categoryBanners) && $categoryBanners->count() > 0) || !empty($offersBar['campaign']))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                @if (isset($categoryBanners) && $categoryBanners->count() > 0)
                    @php $leadAd = $categoryBanners->first(); @endphp
                    <a href="{{ $leadAd->target_url }}"
                        class="{{ !empty($offersBar['campaign']) ? 'lg:col-span-2' : 'lg:col-span-3' }} relative rounded-2xl overflow-hidden bg-gradient-to-r from-indigo-700 to-blue-700 text-white p-5 shadow-md hover:shadow-xl transition flex items-center justify-between gap-4">
                        @if ($leadAd->image_url)
                            @php
                                $adImg = (str_starts_with($leadAd->image_url, 'http://') || str_starts_with($leadAd->image_url, 'https://'))
                                    ? $leadAd->image_url
                                    : asset('media/' . ltrim($leadAd->image_url, '/'));
                            @endphp
                            <img src="{{ $adImg }}" alt="{{ $leadAd->title }}" class="absolute inset-0 w-full h-full object-cover opacity-20">
                        @endif
                        <div class="relative z-10">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 mb-2">
                                {{ $leadAd->plan_badge ?? 'Sponsored' }} • {{ $leadAd->type }}
                            </span>
                            <h2 class="text-lg md:text-xl font-bold">{{ $leadAd->title }}</h2>
                            <p class="text-xs text-blue-100 mt-0.5">{{ $leadAd->vendor?->name ?? 'RentalPro Spotlight' }}</p>
                        </div>
                        <span class="relative z-10 shrink-0 px-4 py-2 bg-white text-indigo-700 rounded-lg text-xs font-bold shadow">
                            Explore →
                        </span>
                    </a>
                @endif

                @if (!empty($offersBar['campaign']))
                    @php $camp = $offersBar['campaign']; @endphp
                    <div class="{{ (isset($categoryBanners) && $categoryBanners->count() > 0) ? '' : 'lg:col-span-3' }} rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white p-5 shadow-md flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-black/20 mb-1.5">
                                {{ $camp->type }} Offer
                            </span>
                            <h3 class="text-base font-bold leading-snug">{{ $camp->name }}</h3>
                            @if (!empty($offersBar['coupons']) && $offersBar['coupons']->count() > 0)
                                <p class="text-xs text-amber-100 mt-1">
                                    Use code <strong class="font-mono bg-white/20 px-1.5 py-0.5 rounded">{{ $offersBar['coupons']->first()->code }}</strong> ({{ $offersBar['coupons']->first()->formatted_discount }})
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 capitalize">
                    {{ isset($isPropertyPage) && $isPropertyPage ? 'Property Rent Listings' : $category->name . ' Rentals' }}
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}
                    items
                </p>
            </div>

            <div class="flex items-center gap-3">
                {{-- Mobile Filter Button --}}
                <button type="button" onclick="toggleFilterDrawer()"
                    class="md:hidden flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    {{ __('Filters') }}
                </button>

                {{-- Sort Dropdown (Triggers form submission) --}}
                @php $currentSort = request('sort_by', !empty($geo['active']) ? 'nearby' : 'recommended'); @endphp
                <select onchange="applySort(this.value)"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white outline-none flex-1 sm:flex-none">
                    <option value="nearby" {{ $currentSort == 'nearby' ? 'selected' : '' }}>Nearest First (Nearby)</option>
                    <option value="recommended" {{ $currentSort == 'recommended' ? 'selected' : '' }}>{{ __('Sort by:') }}
                        Recommended</option>
                    <option value="price_low" {{ $currentSort == 'price_low' ? 'selected' : '' }}>{{ __('Price: Low to High') }}
                    </option>
                    <option value="price_high" {{ $currentSort == 'price_high' ? 'selected' : '' }}>{{ __('Price: High to Low') }}
                    </option>
                    <option value="newest" {{ $currentSort == 'newest' ? 'selected' : '' }}>{{ __('Newest First') }}</option>
                </select>
            </div>
        </div>

        <div class="flex gap-6">

            {{-- ============================================ --}}
            {{-- DESKTOP SIDEBAR FILTERS --}}
            {{-- ============================================ --}}
            <aside class="hidden md:block w-64 flex-shrink-0">
                <form action="{{ url()->current() }}" method="GET" id="filterFormDesktop"
                    class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 sticky top-24">
                    <input type="hidden" name="sort_by" id="sort_by_input_desktop"
                        value="{{ $currentSort }}">
                    @if (!empty($mode))
                        <input type="hidden" name="mode" value="{{ $mode }}">
                    @endif
                    <input type="hidden" name="lat" id="catLatInput" value="{{ ($geo['active'] ?? false) ? $geo['lat'] : '' }}">
                    <input type="hidden" name="lng" id="catLngInput" value="{{ ($geo['active'] ?? false) ? $geo['lng'] : '' }}">

                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-900">{{ __('Filters') }}</h3>
                        <a href="{{ url()->current() }}"
                            class="text-xs text-blue-600 hover:text-blue-800 font-medium">{{ __('Clear All') }}</a>
                    </div>

                    {{-- Nearby Location (Free Browser GPS + Haversine) --}}
                    <div class="mb-5 pb-4 border-b border-gray-100 space-y-2.5">
                        <h4 class="text-sm font-semibold text-gray-900">Nearby Rentals (GPS)</h4>
                        <button type="button" onclick="useBrowserGpsInCategory()"
                            class="w-full px-3 py-2 rounded-lg bg-[#E6F7F7] hover:bg-[#00898F] text-[#00898F] hover:text-white text-xs font-bold transition">
                            <span id="catGpsBtnLabel">{{ ($geo['active'] ?? false) ? 'Update My GPS Location' : 'Use My Location (Free GPS)' }}</span>
                        </button>
                        <select name="radius" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                            <option value="">Any Distance</option>
                            @foreach ([5, 10, 25, 50, 100] as $km)
                                <option value="{{ $km }}" {{ (string) ($geo['radius'] ?? '') === (string) $km ? 'selected' : '' }}>Within {{ $km }} km</option>
                            @endforeach
                        </select>
                        @if ($geo['active'] ?? false)
                            <div class="flex items-center justify-between text-[11px] text-emerald-700 font-semibold">
                                <span>GPS active — nearest on top</span>
                                <button type="button" onclick="clearCustomerGps()" class="underline text-gray-500 hover:text-gray-800">Clear</button>
                            </div>
                        @endif
                    </div>

                    {{-- Price Range --}}
                    <div class="mb-5">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">{{ __('Price Range') }}</h4>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <span class="text-gray-400">-</span>
                            <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>

                    {{-- Rental Type --}}
                    <div class="mb-5">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">Rental Type</h4>
                        <div class="space-y-2">
                            @php $selectedTypes = request('rental_type', []); @endphp
                            @foreach (['Daily', 'Weekly', 'Monthly', 'Event Based'] as $type)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="rental_type[]" value="{{ $type }}"
                                        {{ in_array($type, $selectedTypes) ? 'checked' : '' }}
                                        class="rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="text-sm text-gray-700">{{ $type }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Rating (UI Ready for future DB column) --}}
                    <div class="mb-5">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">Minimum Rating</h4>
                        <div class="space-y-2">
                            @foreach ([5, 4, 3] as $rating)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="min_rating" value="{{ $rating }}"
                                        {{ request('min_rating') == $rating ? 'checked' : '' }}
                                        class="text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <div class="flex text-sm">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $rating ? 'text-amber-400' : 'text-gray-300' }}">★</span>
                                        @endfor
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Property Filters (Shown on Property Rent & Property Category) --}}
                    @if ((isset($isPropertyPage) && $isPropertyPage) || ($category->slug ?? '') === 'property-rent')
                        <div class="mb-5 pt-4 border-t border-gray-100 space-y-3">
                            <h4 class="text-sm font-semibold text-indigo-900">Property Filters</h4>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Property Type</label>
                                <select name="property_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                                    <option value="">All Types</option>
                                    @foreach (['Apartment / Flat', 'Villa / Bungalow', 'Wedding Party Plot / Venue', 'Banquet Hall', 'Commercial Shop / Office', 'Farmhouse'] as $ptype)
                                        <option value="{{ $ptype }}" {{ request('property_type') === $ptype ? 'selected' : '' }}>{{ $ptype }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">BHK / Config</label>
                                <select name="bhk" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                                    <option value="">Any Config</option>
                                    @foreach (['1 BHK', '2 BHK', '3 BHK', '4+ BHK', '500+ Guests Lawn', 'Commercial Space'] as $bhkOpt)
                                        <option value="{{ $bhkOpt }}" {{ request('bhk') === $bhkOpt ? 'selected' : '' }}>{{ $bhkOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Furnishing</label>
                                <select name="furnishing" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                                    <option value="">Any</option>
                                    @foreach (['Fully Furnished', 'Semi-Furnished', 'Unfurnished'] as $furn)
                                        <option value="{{ $furn }}" {{ request('furnishing') === $furn ? 'selected' : '' }}>{{ $furn }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                        Apply Filters
                    </button>
                </form>
            </aside>

            {{-- ============================================ --}}
            {{-- MOBILE FILTER DRAWER --}}
            {{-- ============================================ --}}
            <div id="filter-drawer" class="fixed inset-0 z-50 hidden md:hidden">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="toggleFilterDrawer()"></div>

                <form action="{{ url()->current() }}" method="GET" id="filterFormMobile"
                    class="absolute left-0 top-0 bottom-0 w-80 max-w-[85vw] bg-white shadow-2xl overflow-y-auto transform -translate-x-full transition-transform duration-300"
                    id="drawer-panel">
                    <input type="hidden" name="sort_by" id="sort_by_input_mobile"
                        value="{{ $currentSort }}">
                    @if (!empty($mode))
                        <input type="hidden" name="mode" value="{{ $mode }}">
                    @endif
                    <input type="hidden" name="lat" value="{{ ($geo['active'] ?? false) ? $geo['lat'] : '' }}">
                    <input type="hidden" name="lng" value="{{ ($geo['active'] ?? false) ? $geo['lng'] : '' }}">

                    <div class="sticky top-0 bg-white border-b border-gray-100 p-4 flex items-center justify-between z-10">
                        <h3 class="font-bold text-gray-900 text-lg">Filters</h3>
                        <button type="button" onclick="toggleFilterDrawer()"
                            class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-4 space-y-5">
                        {{-- Price Range --}}
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Price Range</h4>
                            <div class="flex items-center gap-2">
                                <input type="number" name="min_price" placeholder="Min"
                                    value="{{ request('min_price') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                <span class="text-gray-400">-</span>
                                <input type="number" name="max_price" placeholder="Max"
                                    value="{{ request('max_price') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                        </div>

                        {{-- Rental Type --}}
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Rental Type</h4>
                            <div class="space-y-2">
                                @php $selectedTypes = request('rental_type', []); @endphp
                                @foreach (['Daily', 'Weekly', 'Monthly', 'Event Based'] as $type)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="rental_type[]" value="{{ $type }}"
                                            {{ in_array($type, $selectedTypes) ? 'checked' : '' }}
                                            class="rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="text-sm text-gray-700">{{ $type }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Rating --}}
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Minimum Rating</h4>
                            <div class="space-y-2">
                                @foreach ([5, 4, 3] as $rating)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="min_rating" value="{{ $rating }}"
                                            {{ request('min_rating') == $rating ? 'checked' : '' }}
                                            class="text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <div class="flex text-sm">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span
                                                    class="{{ $i <= $rating ? 'text-amber-400' : 'text-gray-300' }}">★</span>
                                            @endfor
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" onclick="toggleFilterDrawer()"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                            Apply Filters
                        </button>

                        <a href="{{ url()->current() }}" onclick="toggleFilterDrawer()"
                            class="block w-full text-center border border-gray-300 text-gray-700 py-2.5 rounded-lg font-medium hover:bg-gray-50 transition">
                            Clear All
                        </a>
                    </div>
                </form>
            </div>

            {{-- ============================================ --}}
            {{-- PRODUCTS GRID --}}
            {{-- ============================================ --}}
            <main class="flex-1 min-w-0">
                @if ($products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach ($products as $product)
                            @php
                                $imageUrl = $product->first_image_url;
                            @endphp

                            <div
                                class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100 group flex flex-col">
                                <div class="relative overflow-hidden aspect-[4/3]">
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @if ($product->is_featured)
                                        <span
                                            class="absolute top-2 left-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow">Featured</span>
                                    @endif
                                    @if ($product->distance_label)
                                        <span
                                            class="absolute bottom-2 left-2 bg-[#00898F]/95 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">{{ $product->distance_label }}</span>
                                    @endif
                                    <button onclick="toggleLike({{ $product->id }}, this)"
                                        data-product-id="{{ $product->id }}"
                                        data-liked="{{ auth()->check() &&$product->likedByUsers()->where('customer_id', auth()->id())->exists()? 'true': 'false' }}"
                                        class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm p-2 rounded-full shadow hover:bg-white transition transform hover:scale-110">
                                        <svg class="w-5 h-5 transition-all duration-300 {{ auth()->check() &&$product->likedByUsers()->where('customer_id', auth()->id())->exists()? 'text-red-500 fill-current': 'text-gray-600' }}"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            fill="{{ auth()->check() &&$product->likedByUsers()->where('customer_id', auth()->id())->exists()? 'currentColor': 'none' }}">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="p-3 flex flex-col flex-grow">
                                    <p class="text-[10px] text-blue-600 font-semibold uppercase tracking-wide mb-1">
                                        {{ $product->category->name ?? $category->name }}</p>
                                    <h3
                                        class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 group-hover:text-blue-600 transition leading-tight flex-grow">
                                        <a
                                            href="{{ route('customer.products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>

                                    @if ($product->is_property || $product->bhk || $product->area_sqft)
                                        <div class="flex flex-wrap gap-1 mb-2">
                                            @if ($product->bhk)
                                                <span class="px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-semibold">{{ $product->bhk }}</span>
                                            @endif
                                            @if ($product->area_sqft)
                                                <span class="px-1.5 py-0.5 rounded bg-gray-100 text-gray-700 text-[10px] font-medium">{{ number_format($product->area_sqft) }} sq.ft</span>
                                            @endif
                                            @if ($product->property_locality)
                                                <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-medium">{{ $product->property_locality }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="flex items-center justify-between mb-2 mt-auto gap-2">
                                        @include('customer.partials.product-price', ['product' => $product, 'compact' => true, 'showBuyLine' => true])
                                        <div class="flex items-center gap-1 bg-amber-50 px-1.5 py-0.5 rounded shrink-0">
                                            <svg class="w-3 h-3 text-amber-500 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span class="text-[10px] font-semibold text-gray-700">4.8</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('customer.products.show', $product->slug) }}"
                                        class="block w-full text-center bg-[#311F54] text-white py-2 rounded-lg text-xs font-semibold hover:bg-[#00898F] transition mt-2">
                                        {{ __('View Details') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination (withQueryString keeps filters active on page 2, 3, etc.) --}}
                    <div class="mt-8 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-20 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900">No products match your filters</h3>
                        <a href="{{ url()->current() }}"
                            class="mt-4 inline-block text-blue-600 font-medium hover:underline">Clear all filters</a>
                    </div>
                @endif
            </main>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        function useBrowserGpsInCategory() {
            const label = document.getElementById('catGpsBtnLabel');
            if (!navigator.geolocation) {
                alert('Geolocation is not supported in this browser.');
                return;
            }
            if (label) label.textContent = 'Detecting GPS...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('catLatInput').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('catLngInput').value = pos.coords.longitude.toFixed(6);
                    document.getElementById('sort_by_input_desktop').value = 'nearby';
                    document.getElementById('filterFormDesktop').submit();
                },
                (err) => {
                    if (label) label.textContent = 'Use My Location (Free GPS)';
                    alert('Location access denied: ' + err.message);
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        function applySort(sortVal) {
            const desktopSort = document.getElementById('sort_by_input_desktop');
            const desktopForm = document.getElementById('filterFormDesktop');
            if (desktopSort && desktopForm) {
                desktopSort.value = sortVal;
                desktopForm.submit();
            }
        }

        function toggleFilterDrawer() {
            const drawer = document.getElementById('filter-drawer');
            const panel = document.getElementById('drawer-panel');

            if (drawer.classList.contains('hidden')) {
                drawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                setTimeout(() => panel.classList.remove('-translate-x-full'), 10);
            } else {
                panel.classList.add('-translate-x-full');
                setTimeout(() => {
                    drawer.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            }
        }

        // Sync sort dropdown with hidden inputs and submit the visible form
        function applySort(value) {
            document.getElementById('sort_by_input_desktop').value = value;
            document.getElementById('sort_by_input_mobile').value = value;

            if (window.innerWidth >= 768) {
                document.getElementById('filterFormDesktop').submit();
            } else {
                document.getElementById('filterFormMobile').submit();
            }
        }

        function toggleLike(productId, button) {
            // Check if user is authenticated
            @if (!auth()->check())
                window.location.href = '{{ route('login') }}';
                return;
            @endif

            const svg = button.querySelector('svg');
            const isLiked = button.dataset.liked === 'true';

            // Optimistic UI update
            if (isLiked) {
                // Unlike
                svg.classList.remove('text-red-500', 'fill-current');
                svg.classList.add('text-gray-600');
                svg.setAttribute('fill', 'none');
                button.dataset.liked = 'false';
            } else {
                // Like with animation
                svg.classList.remove('text-gray-600');
                svg.classList.add('text-red-500', 'fill-current');
                svg.setAttribute('fill', 'currentColor');
                button.dataset.liked = 'true';

                // Add heart beat animation
                svg.style.transform = 'scale(1.3)';
                setTimeout(() => {
                    svg.style.transform = 'scale(1)';
                }, 200);
            }

            // AJAX request
            fetch(`/customer/products/${productId}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        liked: !isLiked
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update like count if displayed
                        const countSpan = button.parentElement.querySelector('.like-count');
                        if (countSpan) {
                            countSpan.textContent = data.likesCount;
                        }

                        // Show toast notification
                        showToast(isLiked ? 'Removed from favorites' : 'Added to favorites');
                    } else {
                        // Revert UI on error
                        if (isLiked) {
                            svg.classList.remove('text-gray-600');
                            svg.classList.add('text-red-500', 'fill-current');
                            svg.setAttribute('fill', 'currentColor');
                            button.dataset.liked = 'true';
                        } else {
                            svg.classList.remove('text-red-500', 'fill-current');
                            svg.classList.add('text-gray-600');
                            svg.setAttribute('fill', 'none');
                            button.dataset.liked = 'false';
                        }

                        if (data.message) {
                            alert(data.message);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert UI on error
                    if (isLiked) {
                        svg.classList.remove('text-gray-600');
                        svg.classList.add('text-red-500', 'fill-current');
                        button.dataset.liked = 'true';
                    } else {
                        svg.classList.remove('text-red-500', 'fill-current');
                        svg.classList.add('text-gray-600');
                        button.dataset.liked = 'false';
                    }
                    alert('Something went wrong. Please try again.');
                });
        }

        // Toast notification function
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className =
                'fixed bottom-4 right-4 bg-gray-900 text-white px-6 py-3 rounded-lg shadow-lg transform translate-y-20 opacity-0 transition-all duration-300 z-50';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-20', 'opacity-0');
            }, 100);

            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }
    </script>
@endsection
