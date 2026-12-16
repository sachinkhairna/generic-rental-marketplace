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
            <form action="{{ route('customer.search') }}" method="GET" class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl">
                @if ($query)
                    <input type="hidden" name="q" value="{{ $query }}">
                @endif

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                        <label class="block text-sm font-medium mb-2">Location</label>
                        <input type="text" name="location" value="{{ $location }}" placeholder="e.g., Surat"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Max Price</label>
                        <input type="number" name="max_price" value="{{ $maxPrice }}" placeholder="₹50,000"
                            class="w-full px-4 py-2.5 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Search Button -->
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
                            Apply Filters
                        </button>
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
                <span class="text-sm text-gray-600">Sort by:</span>
                <select onchange="window.location.href=this.value"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'relevance'])) }}"
                        {{ $sortBy == 'relevance' ? 'selected' : '' }}>Relevance</option>
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'price_low'])) }}"
                        {{ $sortBy == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option
                        value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'price_high'])) }}"
                        {{ $sortBy == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="{{ route('customer.search', array_merge(request()->all(), ['sort_by' => 'newest'])) }}"
                        {{ $sortBy == 'newest' ? 'selected' : '' }}>Newest First</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        @if ($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    @php
                        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                        $mainImage = !empty($images)
                            ? asset('storage/' . $images[0])
                            : 'https://via.placeholder.com/400x300';
                    @endphp

                    <a href="{{ route('customer.products.show', $product->slug) }}"
                        class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <img src="{{ $mainImage }}" alt="{{ $product->name }}" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @if ($product->is_featured)
                                <span
                                    class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                    ⭐ Featured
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
                            <p class="text-xs text-gray-500 mb-3">{{ $product->vendor->name ?? 'Vendor' }}</p>
                            <div class="mt-auto flex items-center justify-between">
                                <div>
                                    <span
                                        class="text-lg font-bold text-gray-900">₹{{ number_format($product->price_per_unit) }}</span>
                                    <span
                                        class="text-xs text-gray-500">/{{ str_replace('_', ' ', $product->rental_type) }}</span>
                                </div>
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
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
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
