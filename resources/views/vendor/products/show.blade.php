@extends('layouts.vendor')

@section('title', $product->name)
@section('header_title', $product->name)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Back Button -->
    <div class="flex justify-between items-center">
        <a href="{{ route('vendor.products.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Products
        </a>

        <div class="flex gap-3">
            <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Product
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Images & Video -->
        <div class="space-y-4">
            <!-- Main Image -->
            <div class="aspect-w-16 aspect-h-12 bg-gray-100 rounded-xl overflow-hidden">
                @if($product->images && count($product->images) > 0)
                    <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}"
                         class="w-full h-full object-cover"
                         alt="{{ $product->name }}">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        <svg class="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Thumbnail Gallery -->
            @if($product->images && count($product->images) > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $index => $image)
                        <button onclick="changeMainImage('{{ asset('storage/' . $image) }}')"
                                class="aspect-square rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-blue-500' : 'border-gray-200' }} hover:border-blue-400 transition">
                            <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover" alt="Thumbnail">
                        </button>
                    @endforeach
                </div>
            @endif

            <!-- Video Section -->
            @if($product->video_url)
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Product Video</h3>
                    @if($product->video_type === 'uploaded')
                        <video controls class="w-full rounded-lg">
                            <source src="{{ asset('storage/' . $product->video_url) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @elseif($product->video_type === 'youtube')
                        <div class="aspect-w-16 aspect-h-9">
                            <iframe src="{{ $product->video_embed_url }}" frameborder="0" allowfullscreen class="w-full rounded-lg"></iframe>
                        </div>
                    @elseif($product->video_type === 'vimeo')
                        <div class="aspect-w-16 aspect-h-9">
                            <iframe src="{{ $product->video_embed_url }}" frameborder="0" allowfullscreen class="w-full rounded-lg"></iframe>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="space-y-6">
            <div class="card p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                        @if($product->is_featured)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 mt-2">
                                ⭐ Featured Product
                            </span>
                        @endif
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                        {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($product->status) }}
                    </span>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-sm text-gray-500">Category</p>
                            <p class="font-semibold text-gray-900">{{ $product->category->name ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-sm text-gray-500">Rental Type</p>
                            <p class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $product->rental_type)) }}</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Pricing</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Price per {{ $product->rental_type }}</span>
                                <span class="font-bold text-gray-900">{{ number_format($product->price_per_unit) }}</span>
                            </div>
                            @if($product->security_deposit > 0)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Security Deposit</span>
                                    <span class="font-semibold text-gray-900">₹{{ number_format($product->security_deposit) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Availability</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Available Quantity</span>
                            <span class="text-2xl font-bold {{ $product->available_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->available_quantity }}
                            </span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                        <p class="text-gray-700 whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>
@endsection
