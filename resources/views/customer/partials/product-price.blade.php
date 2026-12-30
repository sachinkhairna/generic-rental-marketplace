@php
    $showPeriod = $showPeriod ?? true;
    $compact = $compact ?? false;
@endphp
<div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
    <span class="{{ $compact ? 'text-base' : 'text-lg' }} font-extrabold text-[#1C1C28]">
        ₹{{ number_format($product->price_per_unit) }}
    </span>
    @if ($showPeriod)
        <span class="text-[11px] font-medium text-gray-500">/{{ str_replace('_', ' ', $product->rental_type) }}</span>
    @endif
    @if ($product->has_discount)
        <span class="text-xs text-gray-400 line-through">₹{{ number_format($product->original_price) }}</span>
        <span class="inline-block text-[11px] font-extrabold text-[#00898F] bg-[#E6F7F7] px-1.5 py-0.5 rounded">
            {{ $product->discount_percentage }}% OFF
        </span>
    @endif
</div>
@if (!empty($showBuyLine) && in_array($product->listing_type ?? 'rent', ['buy', 'both'], true))
    <p class="text-[11px] font-bold text-[#311F54] mt-0.5">
        Own for ₹{{ number_format($product->effective_sale_price) }}
    </p>
@endif
