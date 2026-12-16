@extends('layouts.customer')

@section('title', 'My Wishlist')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">My Wishlist</h1>
                <p class="text-sm text-gray-500 mt-1">Items you've saved for later</p>
            </div>
            <a href="{{ route('customer.home') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Continue Shopping
            </a>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @php
                        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                        $imageUrl = !empty($images) ? asset('storage/' . $images[0]) : 'https://via.placeholder.com/400x300';
                    @endphp

                    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100 group flex flex-col">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <a href="{{ route('customer.products.show', $product->slug) }}">
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </a>

                            {{-- Remove from Wishlist Button --}}
                            <button onclick="toggleLike({{ $product->id }}, this)" class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm p-2 rounded-full shadow hover:bg-red-50 transition" title="Remove from wishlist">
                                <svg class="w-5 h-5 text-red-500 fill-current" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-4 flex flex-col flex-grow">
                            <p class="text-[10px] text-blue-600 font-semibold uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Category' }}</p>
                            <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 group-hover:text-blue-600 transition leading-tight flex-grow">
                                <a href="{{ route('customer.products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="flex items-center justify-between mb-3 mt-auto">
                                <div>
                                    <span class="text-base font-bold text-gray-900">₹{{ number_format($product->price_per_unit) }}</span>
                                    <span class="text-[10px] text-gray-500">/{{ str_replace('_', ' ', $product->rental_type) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('customer.products.show', $product->slug) }}" class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg text-xs font-semibold hover:bg-blue-700 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900">Your wishlist is empty</h3>
                <p class="text-gray-500 mt-1 mb-6">Save items you love to easily find them later.</p>
                <a href="{{ route('customer.home') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Start Browsing
                </a>
            </div>
        @endif
    </div>
</div>

{{-- JavaScript to handle removing items from wishlist via AJAX --}}
<script>
function toggleLike(productId, btn) {
    fetch(`/customer/products/${productId}/like`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (!data.liked) {
                // Animate removal
                const card = btn.closest('.group');
                card.style.opacity = '0';
                card.style.transform = 'scale(0.9)';

                setTimeout(() => {
                    card.remove();
                    // Reload if it was the last item to show empty state
                    if(document.querySelectorAll('.group').length === 0) {
                        window.location.reload();
                    }
                }, 300);
            }
        } else {
            window.location.href = '/login';
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
