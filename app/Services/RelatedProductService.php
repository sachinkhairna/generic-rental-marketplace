<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Lead;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class RelatedProductService
{
    /**
     * Resolve context-aware "Products related to this" for any customer portal view.
     *
     * @return array{products: Collection, subtitle: string}
     */
    public function resolveForView(array $viewData, ?Request $request = null): array
    {
        if (!Schema::hasTable('products')) {
            return ['products' => collect(), 'subtitle' => 'Curated rental picks'];
        }

        // 1. Respect controller-provided non-empty $relatedProducts (e.g. Product detail page)
        if (!empty($viewData['relatedProducts']) && $viewData['relatedProducts'] instanceof Collection && $viewData['relatedProducts']->isNotEmpty()) {
            $subtitle = $viewData['relatedSubtitle'] ?? 'Similar rentals matching your current selection';
            return ['products' => $viewData['relatedProducts'], 'subtitle' => $subtitle];
        }

        $baseQuery = fn () => Product::visibleOnWeb()
            ->with(['category:id,name,slug', 'vendor:id,name,city_id', 'vendor.city:id,name']);

        // 2. Product context (checkout or product page fallback)
        if (!empty($viewData['product']) && $viewData['product'] instanceof Product) {
            $product = $viewData['product'];
            $items = $baseQuery()
                ->where('id', '!=', $product->id)
                ->where(function ($q) use ($product) {
                    $q->where('category_id', $product->category_id);
                    if ($product->subcategory_id) {
                        $q->orWhere('subcategory_id', $product->subcategory_id);
                    }
                })
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get();

            if ($items->count() < 4) {
                $more = $baseQuery()
                    ->where('id', '!=', $product->id)
                    ->whereNotIn('id', $items->pluck('id'))
                    ->orderByDesc('is_featured')
                    ->latest()
                    ->take(4 - $items->count())
                    ->get();
                $items = $items->concat($more);
            }

            return [
                'products' => $items,
                'subtitle' => 'Based on ' . ($product->category->name ?? $product->name),
            ];
        }

        // 3. Category page context
        if (!empty($viewData['category']) && $viewData['category'] instanceof Category) {
            $category = $viewData['category'];
            $shownIds = collect();
            if (!empty($viewData['products'])) {
                $shownIds = collect(method_exists($viewData['products'], 'items') ? $viewData['products']->items() : $viewData['products'])->pluck('id');
            }

            $items = $baseQuery()
                ->when($shownIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $shownIds))
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get();

            return [
                'products' => $items,
                'subtitle' => 'Complementary rentals often booked alongside ' . $category->name,
            ];
        }

        // 4. Booking detail context
        if (!empty($viewData['booking']) && $viewData['booking'] instanceof Booking && $viewData['booking']->product) {
            $booked = $viewData['booking']->product;
            $items = $baseQuery()
                ->where('id', '!=', $booked->id)
                ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$booked->category_id])
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get();

            return [
                'products' => $items,
                'subtitle' => 'Recommended add-ons for your ' . $booked->name . ' booking',
            ];
        }

        // 5. Customer Lead / Requirement detail context
        if (!empty($viewData['lead']) && $viewData['lead'] instanceof Lead) {
            $lead = $viewData['lead'];
            $catIds = $lead->items->pluck('category_id')->filter()->unique();
            $items = $baseQuery()
                ->when($catIds->isNotEmpty(), fn ($q) => $q->whereIn('category_id', $catIds))
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get();

            if ($items->isEmpty()) {
                $items = $baseQuery()->orderByDesc('is_featured')->latest()->take(4)->get();
            }

            return [
                'products' => $items,
                'subtitle' => 'Direct rentals matching your requirement in ' . $lead->location,
            ];
        }

        // 6. Search / Event / City-aware context
        $searchLocation = $request?->get('location') ?: (!empty($viewData['event']['location']) ? $viewData['event']['location'] : '');
        $searchQuery = trim((string) ($request?->get('q', '')));
        $excludeIds = collect();

        if (!empty($viewData['products'])) {
            $excludeIds = collect(method_exists($viewData['products'], 'items') ? $viewData['products']->items() : $viewData['products'])->pluck('id');
            if ($searchQuery !== '' && method_exists($viewData['products'], 'total') && $viewData['products']->total() === 0) {
                return ['products' => collect(), 'subtitle' => ''];
            }
        }

        $itemsQuery = $baseQuery();
        if ($excludeIds->isNotEmpty()) {
            $itemsQuery->whereNotIn('id', $excludeIds);
        }

        if ($searchLocation && str_contains(strtolower($searchLocation), 'surat')) {
            $itemsQuery->whereHas('vendor.city', fn ($q) => $q->where('name', 'LIKE', '%Surat%'));
            $subtitle = 'Popular wedding & event rentals in Surat';
        } elseif (!empty($viewData['event'])) {
            $itemsQuery->whereHas('vendor.city', fn ($q) => $q->where('name', 'LIKE', '%Surat%'));
            $subtitle = 'Wedding & event equipment curated for ' . ($viewData['event']['name'] ?? 'upcoming events');
        } elseif ($searchQuery) {
            $subtitle = 'More popular rentals related to "' . $searchQuery . '"';
        } else {
            $subtitle = 'Popular Surat wedding & event rentals handpicked for you';
        }

        $items = $itemsQuery->orderByDesc('is_featured')->latest()->take(4)->get();

        // Fallback if excluding current page items left fewer than 4
        if ($items->isEmpty()) {
            $items = $baseQuery()->orderByDesc('is_featured')->latest()->take(4)->get();
        }

        return ['products' => $items, 'subtitle' => $subtitle];
    }
}
