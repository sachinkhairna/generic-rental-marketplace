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

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 capitalize">{{ $category->name }} Rentals</h1>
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
                    Filters
                </button>

                {{-- Sort Dropdown (Triggers form submission) --}}
                <select onchange="applySort(this.value)"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white outline-none flex-1 sm:flex-none">
                    <option value="recommended" {{ request('sort_by') == 'recommended' ? 'selected' : '' }}>Sort by:
                        Recommended</option>
                    <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Price: Low to High
                    </option>
                    <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Price: High to Low
                    </option>
                    <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Newest First</option>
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
                        value="{{ request('sort_by', 'recommended') }}">

                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-900">Filters</h3>
                        <a href="{{ url()->current() }}"
                            class="text-xs text-blue-600 hover:text-blue-800 font-medium">Clear All</a>
                    </div>

                    {{-- Price Range --}}
                    <div class="mb-5">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">Price Range</h4>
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
                        value="{{ request('sort_by', 'recommended') }}">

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
                                $images = $product->images;
                                if (is_string($images)) {
                                    $images = json_decode($images, true) ?? [];
                                }
                                if (!is_array($images)) {
                                    $images = [];
                                }
                                $imageUrl = !empty($images)
                                    ? asset('storage/' . $images[0])
                                    : 'https://images.unsplash.com/photo-1503602642458-232111445657?w=400&h=300&fit=crop';
                            @endphp

                            <div
                                class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100 group flex flex-col">
                                <div class="relative overflow-hidden aspect-[4/3]">
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @if ($product->is_featured)
                                        <span
                                            class="absolute top-2 left-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow">⭐
                                            Featured</span>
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
                                        {{ $category->name }}</p>
                                    <h3
                                        class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 group-hover:text-blue-600 transition leading-tight flex-grow">
                                        <a
                                            href="{{ route('customer.products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>

                                    <div class="flex items-center justify-between mb-2 mt-auto">
                                        <div>
                                            <span
                                                class="text-base font-bold text-gray-900">₹{{ number_format($product->price_per_unit) }}</span>
                                            <span
                                                class="text-[10px] text-gray-500">/{{ str_replace('_', ' ', $product->rental_type) }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 bg-amber-50 px-1.5 py-0.5 rounded">
                                            <svg class="w-3 h-3 text-amber-500 fill-current" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span class="text-[10px] font-semibold text-gray-700">4.8</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('customer.products.show', $product->slug) }}"
                                        class="block w-full text-center bg-gray-900 text-white py-2 rounded-lg text-xs font-semibold hover:bg-gray-800 transition mt-2">
                                        View Details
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
