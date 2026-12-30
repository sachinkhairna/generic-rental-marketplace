@extends('layouts.customer')

@section('title', 'Search Results - ' . ($query ?: 'Browse Products'))

@section('content')
    <!-- Hero Search Section -->
    <div class="bg-gradient-to-r from-blue-900 via-purple-900 to-indigo-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-6">
                @if ($query)
                    Results for "{{ $query }}"
                @else
                    Browse All Products
                @endif
            </h1>

            <!-- Advanced Search Form -->
            <form action="{{ route('customer.search') }}" method="GET" id="searchFilterForm" class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl">
                @if ($query)
                    <input type="hidden" name="q" value="{{ $query }}">
                @endif
                @if ($mode)
                    <input type="hidden" name="mode" value="{{ $mode }}">
                @endif
                @if ($combo)
                    <input type="hidden" name="combo" value="{{ $combo }}">
                @endif
                <input type="hidden" name="lat" id="searchLatInput" value="{{ ($geo['active'] ?? false) ? $geo['lat'] : '' }}">
                <input type="hidden" name="lng" id="searchLngInput" value="{{ ($geo['active'] ?? false) ? $geo['lng'] : '' }}">

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Category</label>
                        <select name="category"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $categorySlug == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Location Filter -->
                    <div>
                        <label class="block text-sm font-medium mb-2">City / Area</label>
                        <input type="text" name="location" value="{{ $location }}" placeholder="e.g., Surat"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Nearby Radius Filter (Free MySQL Haversine) -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Nearby Radius</label>
                        <select name="radius" id="searchRadiusSelect"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="" {{ empty($radius) ? 'selected' : '' }}>Any Distance</option>
                            @foreach ([5, 10, 25, 50, 100] as $km)
                                <option value="{{ $km }}" {{ (string) $radius === (string) $km ? 'selected' : '' }}>Within {{ $km }} km</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Max Price</label>
                        <input type="number" name="max_price" value="{{ $maxPrice }}" placeholder="₹50,000"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Search & Free GPS Button -->
                    <div class="flex flex-col justify-end gap-2">
                        <button type="submit"
                            class="w-full bg-[#00898F] hover:bg-[#007378] text-white font-semibold py-2.5 rounded-lg transition">
                            {{ __('Apply Filters') }}
                        </button>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" onclick="useBrowserGpsInSearch()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-[#311F54] hover:bg-teal-50 font-bold transition shadow-sm">
                            <svg class="w-4 h-4 text-[#00898F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span id="searchGpsBtnText">{{ ($geo['active'] ?? false) ? 'Refresh My GPS Location' : 'Use My Location (Free GPS)' }}</span>
                        </button>
                        @if ($geo['active'] ?? false)
                            <span class="px-3 py-1.5 rounded-lg bg-emerald-500/20 border border-emerald-300/30 text-emerald-100 font-semibold">
                                Nearest sellers shown first{{ !empty($radius) ? " (within {$radius} km)" : '' }}
                            </span>
                            <button type="button" onclick="clearCustomerGps()"
                                class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold transition">
                                Clear GPS
                            </button>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <p class="text-gray-600 mb-4 md:mb-0">
                Found <span class="font-bold text-gray-900">{{ $products->total() }}</span>
                @if ($query)
                    results for "{{ $query }}"
                @else
                    products
                @endif
            </p>

            <!-- Sort Dropdown -->
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">{{ __('Sort by:') }}</span>
                <select onchange="window.location.href=this.value"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'nearby'])) }}"
                        {{ $sortBy == 'nearby' ? 'selected' : '' }}>Nearest First (Nearby)</option>
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'relevance'])) }}"
                        {{ $sortBy == 'relevance' ? 'selected' : '' }}>{{ __('Relevance') }}</option>
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'price_low'])) }}"
                        {{ $sortBy == 'price_low' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'price_high'])) }}"
                        {{ $sortBy == 'price_high' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                    <option value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'newest'])) }}"
                        {{ $sortBy == 'newest' ? 'selected' : '' }}>{{ __('Newest First') }}</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        @if ($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    @php
                        $mainImage = $product->first_image_url;
                    @endphp

                    <a href="{{ route('customer.products.show', $product->slug) }}"
                        class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <img src="{{ $mainImage }}" alt="{{ $product->name }}" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @if ($product->is_featured)
                                <span
                                    class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                    Featured
                                </span>
                            @endif
                            @if ($product->distance_label)
                                <span
                                    class="absolute bottom-3 left-3 bg-[#00898F]/95 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow">
                                    {{ $product->distance_label }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <p class="text-xs text-blue-600 font-semibold mb-1">
                                {{ $product->category->name ?? 'Category' }}</p>
                            <h3
                                class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                                {{ $product->name }}
                            </h3>
                            <p class="text-xs text-gray-500 mb-3">
                                {{ $product->vendor->name ?? 'Vendor' }}
                                @if ($product->vendor?->city?->name)
                                    • {{ $product->vendor->city->name }}
                                @endif
                            </p>
                            <div class="mt-auto flex items-center justify-between">
                                @include('customer.partials.product-price', ['product' => $product, 'compact' => false, 'showBuyLine' => true])
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('No products found') }}</h3>
                <p class="text-gray-500 mb-6">Try adjusting your search or filters to find what you're looking for.</p>
                <a href="{{ route('customer.home') }}"
                    class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Browse All Products
                </a>
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            function useBrowserGpsInSearch() {
                const btnText = document.getElementById('searchGpsBtnText');
                if (!navigator.geolocation) {
                    alert('Browser Geolocation is not supported in your browser.');
                    return;
                }
                if (btnText) btnText.textContent = 'Detecting GPS...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const lat = pos.coords.latitude.toFixed(6);
                        const lng = pos.coords.longitude.toFixed(6);
                        document.getElementById('searchLatInput').value = lat;
                        document.getElementById('searchLngInput').value = lng;

                        const form = document.getElementById('searchFilterForm');
                        let sortInput = form.querySelector('input[name="sort_by"]');
                        if (!sortInput) {
                            sortInput = document.createElement('input');
                            sortInput.type = 'hidden';
                            sortInput.name = 'sort_by';
                            form.appendChild(sortInput);
                        }
                        sortInput.value = 'nearby';
                        form.submit();
                    },
                    (err) => {
                        if (btnText) btnText.textContent = 'Use My Location (Free GPS)';
                        alert('Unable to access location: ' + err.message);
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            }

            // Search autocomplete
            const searchInput = document.querySelector('input[name="q"]');
            if (searchInput) {
                let timeout;
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeout);
                    const query = this.value;

                    if (query.length < 2) return;

                    timeout = setTimeout(() => {
                        fetch(`{{ route('customer.search.suggestions') }}?q=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                console.log('Suggestions:', data);
                                // You can show a dropdown here
                            });
                    }, 300);
                });
            }
        </script>
    @endpush
@endsection
