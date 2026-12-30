<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadItem;
use App\Models\User;
use App\Models\VendorQuote;
use Illuminate\Support\Collection;

class LeadMatchingService
{
    /**
     * Find and score matching vendors for a lead
     */
    public function findMatchingVendors(Lead $lead): Collection
    {
        $leadItems = $lead->items()->with(['category', 'subcategory'])->get();

        if ($leadItems->isEmpty()) {
            return collect();
        }

        // Get all unique category IDs from lead items
        $categoryIds = $leadItems->pluck('category_id')->unique()->values();
        $subcategoryIds = $leadItems->pluck('subcategory_id')->filter()->unique()->values();

        // Find vendors who have products in these categories
        $vendorIds = \DB::table('products')
            ->whereIn('category_id', $categoryIds)
            ->where('status', 'active')
            ->pluck('vendor_id')
            ->unique();

        $vendors = User::whereIn('id', $vendorIds)
            ->where('role', 'vendor')
            ->where('status', 'active')
            ->get();

        // Score each vendor
        $scoredVendors = $vendors->map(function ($vendor) use ($lead, $leadItems) {
            $score = $this->calculateMatchScore($vendor, $lead, $leadItems);
            return [
                'vendor' => $vendor,
                'score' => $score,
            ];
        })->sortByDesc('score')->values();

        return $scoredVendors;
    }

    /**
     * Calculate match score (0-100) for a vendor against a lead
     */
    public function calculateMatchScore(User $vendor, Lead $lead, Collection $leadItems): int
{
    $score = 0;

    // 1. Category Match (30 points)
    $vendorCategoryIds = \DB::table('products')
        ->where('vendor_id', $vendor->id)
        ->where('status', 'active')
        ->pluck('category_id')
        ->unique();

    $matchedCategories = $leadItems->pluck('category_id')->unique()->intersect($vendorCategoryIds);
    $categoryMatchRatio = $matchedCategories->count() / max($leadItems->pluck('category_id')->unique()->count(), 1);
    $score += (int) ($categoryMatchRatio * 30);

    // 2. Subcategory Match (20 points)
    $vendorSubcategoryIds = \DB::table('products')
        ->where('vendor_id', $vendor->id)
        ->where('status', 'active')
        ->whereNotNull('subcategory_id')
        ->pluck('subcategory_id')
        ->unique();

    $leadSubcategoryIds = $leadItems->pluck('subcategory_id')->filter()->unique();
    if ($leadSubcategoryIds->count() > 0) {
        $matchedSubcategories = $leadSubcategoryIds->intersect($vendorSubcategoryIds);
        $subcatMatchRatio = $matchedSubcategories->count() / $leadSubcategoryIds->count();
        $score += (int) ($subcatMatchRatio * 20);
    } else {
        $score += 10; // Partial credit if no subcategory specified
    }

    // 3. Location Match (20 points)
    $rawCity = is_object($vendor->city) ? ($vendor->city->name ?? '') : ($vendor->city ?? '');
    $vendorCity = strtolower((string) $rawCity);
    $leadLocation = strtolower((string) $lead->location);

    if (!empty($vendorCity) && !empty($leadLocation)) {
        if (str_contains($vendorCity, $leadLocation) || str_contains($leadLocation, $vendorCity)) {
            $score += 20;
        } else {
            $score += 5; // Partial credit
        }
    }

    // 4. Product/Service Match (15 points)
    $vendorProductNames = \DB::table('products')
        ->where('vendor_id', $vendor->id)
        ->where('status', 'active')
        ->pluck('name')
        ->map(fn($name) => strtolower($name));

    $leadItemNames = $leadItems->pluck('item_name')->map(fn($name) => strtolower($name));

    $productMatches = 0;
    foreach ($leadItemNames as $leadItemName) {
        foreach ($vendorProductNames as $vendorProductName) {
            if (str_contains($vendorProductName, $leadItemName) ||
                str_contains($leadItemName, $vendorProductName)) {
                $productMatches++;
                break;
            }
        }
    }

    $productMatchRatio = $productMatches / max($leadItemNames->count(), 1);
    $score += (int) ($productMatchRatio * 15);

    // 5. Availability (10 points) - Only if columns exist
    if ($lead->event_date &&
        property_exists($vendor, 'available_from') &&
        property_exists($vendor, 'available_to')) {
        if ($vendor->available_from && $vendor->available_to) {
            if ($lead->event_date->between($vendor->available_from, $vendor->available_to)) {
                $score += 10;
            }
        } else {
            $score += 5;
        }
    } else {
        $score += 5; // Assume available if no dates set
    }

    // 6. Vendor Rating/Trust (5 points) - Use reviews if available
    $vendorRating = 0;
    if (property_exists($vendor, 'average_rating') && $vendor->average_rating) {
        $vendorRating = $vendor->average_rating;
    } else {
        // Fallback: Calculate from reviews if relationship exists
        if (method_exists($vendor, 'reviews')) {
            $vendorRating = $vendor->reviews()->avg('rating') ?? 0;
        }
    }
    $score += (int) (($vendorRating / 5) * 5);

    return min($score, 100);
}

    /**
     * Notify matching vendors about a new lead
     */
    public function notifyMatchingVendors(Lead $lead, int $maxVendors = 10): void
    {
        $matchingVendors = $this->findMatchingVendors($lead)->take($maxVendors);

        foreach ($matchingVendors as $match) {
            if ($match['score'] < 30) continue; // Skip low matches

            // TODO: Send notification (email, in-app, SMS)
            // Notification::send($match['vendor'], new NewLeadNotification($lead, $match['score']));

            // Store the match for vendor dashboard
            \DB::table('lead_vendor_matches')->insert([
                'lead_id' => $lead->id,
                'vendor_id' => $match['vendor']->id,
                'match_score' => $match['score'],
                'notified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
