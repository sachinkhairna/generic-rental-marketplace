@if (isset($relatedProducts) && $relatedProducts->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 border-t border-gray-200 mt-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 mb-2">
                    {{ __('Recommended Rentals') }}
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    {{ __($relatedTitle ?? 'Products related to this') }}
                </h2>
                @if (!empty($relatedSubtitle))
                    <p class="text-sm text-gray-600 mt-1">{{ $relatedSubtitle }}</p>
                @endif
            </div>
            <a href="{{ route('customer.search', ['location' => 'Surat']) }}"
                class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition whitespace-nowrap">
                {{ __('Explore Surat Wedding Rentals') }}
                <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($relatedProducts as $related)
                <a href="{{ route('customer.products.show', $related->slug ?? $related->id) }}"
                    class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col">
                    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                        <img src="{{ $related->first_image_url }}" alt="{{ $related->name }}" loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @if ($related->is_featured)
                            <span
                                class="absolute top-2.5 left-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow">
                                {{ __('Featured') }}
                            </span>
                        @endif
                        @if ($related->vendor?->city?->name)
                            <span
                                class="absolute bottom-2.5 right-2.5 bg-black/70 backdrop-blur-sm text-white text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                {{ $related->vendor->city->name }}
                            </span>
                        @endif
                    </div>

                    <div class="p-4 flex flex-col flex-grow">
                        <p class="text-[11px] text-blue-600 font-semibold uppercase tracking-wide mb-1">
                            {{ $related->category->name ?? 'Rental' }}
                        </p>
                        <h3 class="font-semibold text-gray-900 text-sm line-clamp-2 group-hover:text-blue-600 transition mb-1">
                            {{ $related->name }}
                        </h3>
                        <p class="text-xs text-gray-500 line-clamp-1 mb-3">
                            {{ $related->vendor->name ?? 'Verified Vendor' }}
                        </p>
                        <div class="mt-auto pt-2 border-t border-gray-100 flex items-baseline justify-between gap-2">
                            @include('customer.partials.product-price', ['product' => $related, 'compact' => true])
                            <span class="text-xs font-semibold text-[#00898F] group-hover:underline shrink-0">View →</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
