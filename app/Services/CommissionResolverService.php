<?php

namespace App\Services;

use App\Models\PlatformSetting;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Schema;

class CommissionResolverService
{
    /**
     * Resolve effective commission rate & override source for a seller.
     *
     * Priority:
     * 1. Emergency Global Override (instant platform-wide rate)
     * 2. Big Vendor Custom Deal (unless Festival explicitly overrides custom deals)
     * 3. Festival Offer Override (global time-bound rate, e.g., Diwali 5%)
     * 4. Active Subscription Plan Rate (when trialing/active and not suspended)
     * 5. Inactive / Expired / Unsubscribed Fallback Commission + Optional Flat Fee
     */
    public function resolveForVendor(
        User $vendor,
        ?VendorSubscription $latestSub = null,
        ?SubscriptionPlan $activePlan = null,
        ?string $planStatus = null
    ): array {
        $settings = PlatformSetting::current();

        if ($latestSub === null && Schema::hasTable('vendor_subscriptions')) {
            $latestSub = VendorSubscription::with('plan')
                ->where('vendor_id', $vendor->id)
                ->latest('id')
                ->first();
        }

        $hasActiveSub = $planStatus !== null
            ? in_array($planStatus, ['trialing', 'active'], true)
            : ($latestSub && in_array($latestSub->status, ['trialing', 'active'], true) && $latestSub->isUsable() && ($latestSub->plan?->status !== 'suspended'));

        $resolvedPlan = $activePlan ?? ($hasActiveSub ? $latestSub?->plan : null);

        $flatCharge = !$hasActiveSub
            ? round((float) ($settings->inactive_sub_flat_fee ?? 0), 2)
            : 0.0;

        // 1. Emergency Global Override
        if ($settings->isEmergencyOverrideActiveNow()) {
            $rate = round((float) $settings->emergency_commission_rate, 2);
            return $this->buildResult(
                $rate,
                $flatCharge,
                'emergency',
                'Emergency Override: ' . ($settings->emergency_reason ?: "{$rate}% Global Rate"),
                true,
                $hasActiveSub,
                $settings
            );
        }

        $hasVendorCustom = $vendor->hasCustomCommissionOverride();
        $festivalActive = $settings->isFestivalOfferActiveNow();

        // 2. Festival overriding custom deals OR custom vendor deal inactive
        if ($festivalActive && ($settings->festival_override_custom_vendors || !$hasVendorCustom)) {
            $rate = round((float) $settings->festival_commission_rate, 2);
            $festName = $settings->festival_offer_name ?: 'Festival Offer';
            return $this->buildResult(
                $rate,
                $flatCharge,
                'festival',
                "{$festName} ({$this->formatPct($rate)}%)",
                true,
                $hasActiveSub,
                $settings
            );
        }

        // 3. Big Vendor Custom Deal
        if ($hasVendorCustom) {
            $rate = round((float) $vendor->custom_commission_rate, 2);
            $note = $vendor->custom_commission_note ? " — {$vendor->custom_commission_note}" : '';
            return $this->buildResult(
                $rate,
                0.0,
                'vendor_custom',
                "Big Vendor Custom Deal ({$this->formatPct($rate)}%{$note})",
                true,
                $hasActiveSub,
                $settings
            );
        }

        // 4. Festival Offer (when vendor had no custom deal)
        if ($festivalActive) {
            $rate = round((float) $settings->festival_commission_rate, 2);
            $festName = $settings->festival_offer_name ?: 'Festival Offer';
            return $this->buildResult(
                $rate,
                $flatCharge,
                'festival',
                "{$festName} ({$this->formatPct($rate)}%)",
                true,
                $hasActiveSub,
                $settings
            );
        }

        // 5. Active Subscription Plan
        if ($hasActiveSub && $resolvedPlan) {
            $rate = round((float) $resolvedPlan->commission_rate, 2);
            return $this->buildResult(
                $rate,
                0.0,
                'plan',
                "{$resolvedPlan->name} Plan ({$this->formatPct($rate)}%)",
                false,
                true,
                $settings
            );
        }

        // 6. Inactive / Unsubscribed / Suspended Fallback
        $fallbackRate = $settings->exists
            ? (float) $settings->inactive_sub_commission_rate
            : (float) ($resolvedPlan?->commission_rate ?? 15.00);

        $fallbackRate = round($fallbackRate, 2);

        return $this->buildResult(
            $fallbackRate,
            $flatCharge,
            'inactive_fallback',
            $flatCharge > 0
                ? "No Active Plan ({$this->formatPct($fallbackRate)}% + ₹" . number_format($flatCharge, 2) . ')'
                : "Default Non-Subscribed Rate ({$this->formatPct($fallbackRate)}%)",
            false,
            false,
            $settings
        );
    }

    protected function buildResult(
        float $rate,
        float $flatCharge,
        string $source,
        string $label,
        bool $isOverride,
        bool $hasActiveSub,
        PlatformSetting $settings
    ): array {
        $keep = max(0, min(100, 100 - $rate));

        return [
            'commission_rate' => $rate,
            'seller_keep_percent' => $this->formatPct($keep),
            'flat_platform_charge' => $flatCharge,
            'source' => $source,
            'label' => $label,
            'is_override' => $isOverride,
            'has_active_subscription' => $hasActiveSub,
            'buyer_fee_rate' => round((float) ($settings->default_buyer_fee_rate ?? 5.00), 2),
            'apply_seller_commission_at_checkout' => (bool) ($settings->apply_seller_commission_at_checkout ?? false),
        ];
    }

    protected function formatPct(float $val): string
    {
        return rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.');
    }
}
