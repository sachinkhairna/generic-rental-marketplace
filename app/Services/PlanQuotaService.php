<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorQuote;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Schema;

class PlanQuotaService
{
    /**
     * Resolve the vendor's effective plan, status, usage, and limits.
     */
    public function getVendorPlanState(User $vendor): array
    {
        if (!Schema::hasTable('subscription_plans') || !Schema::hasTable('vendor_subscriptions')) {
            return $this->fallbackState();
        }

        // Auto-expire if past ends_at
        VendorSubscription::where('vendor_id', $vendor->id)
            ->whereIn('status', ['trialing', 'active'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->update(['status' => 'expired']);

        $latestSub = VendorSubscription::with('plan')
            ->where('vendor_id', $vendor->id)
            ->latest('id')
            ->first();

        $freePlan = SubscriptionPlan::where('slug', 'free')->first();
        $activePlan = null;
        $status = 'free';
        $alert = null;

        if ($latestSub) {
            if ($latestSub->status === 'suspended') {
                $status = 'suspended';
                $activePlan = $latestSub->plan;
                $alert = [
                    'type' => 'danger',
                    'title' => 'Subscription Suspended',
                    'message' => $latestSub->suspension_reason ?: 'Your subscription plan is currently suspended by Admin. New product listings, lead quotes, and promotions are paused.',
                    'cta_text' => 'View Plan Status',
                    'cta_url' => route('vendor.subscription.index'),
                ];
            } elseif ($latestSub->status === 'pending_payment') {
                $status = 'pending_payment';
                $activePlan = $freePlan ?? $latestSub->plan;
                $alert = [
                    'type' => 'warning',
                    'title' => 'Complete Plan Payment',
                    'message' => "Your vendor account is approved! Complete Razorpay payment for your selected {$latestSub->plan?->name} plan to unlock full limits.",
                    'cta_text' => 'Complete Payment',
                    'cta_url' => $latestSub->plan ? route('vendor.subscription.checkout', $latestSub->plan->slug) : route('vendor.subscription.index'),
                ];
            } elseif (in_array($latestSub->status, ['trialing', 'active'], true) && $latestSub->isUsable()) {
                // Check if Master Plan itself was suspended by Admin
                if ($latestSub->plan && $latestSub->plan->status === 'suspended') {
                    $status = 'plan_suspended';
                    $activePlan = $latestSub->plan;
                    $alert = [
                        'type' => 'warning',
                        'title' => 'Plan Discontinued / Suspended',
                        'message' => "The \"{$latestSub->plan->name}\" master plan has been suspended by Admin. Please switch to an active plan.",
                        'cta_text' => 'Choose Active Plan',
                        'cta_url' => route('vendor.subscription.index'),
                    ];
                } else {
                    $status = $latestSub->status; // 'trialing' or 'active'
                    $activePlan = $latestSub->plan;
                    if ($status === 'trialing') {
                        $daysLeft = $latestSub->daysRemaining();
                        $alert = [
                            'type' => 'info',
                            'title' => '3-Day Free Trial Active',
                            'message' => "You have {$daysLeft} day(s) remaining in your free trial. Upgrade anytime to keep your lower commission and limits.",
                            'cta_text' => 'Upgrade Plan',
                            'cta_url' => route('vendor.subscription.index'),
                        ];
                    }
                }
            } elseif ($latestSub->status === 'expired') {
                $status = 'expired';
                $activePlan = $freePlan;
                $alert = [
                    'type' => 'warning',
                    'title' => 'Subscription Expired',
                    'message' => "Your previous {$latestSub->plan?->name} plan has expired. You are currently on Free tier limits.",
                    'cta_text' => 'Renew / Upgrade',
                    'cta_url' => route('vendor.subscription.index'),
                ];
            } else {
                $activePlan = $freePlan;
            }
        } else {
            $activePlan = $freePlan;
            if (!$vendor->hasUsedTrial()) {
                $alert = [
                    'type' => 'info',
                    'title' => 'Unlock Your 3-Day Free Trial',
                    'message' => 'Activate your one-time 3-day free trial to list up to 15 products, quote 10 leads, and pay only 10% commission.',
                    'cta_text' => 'Start 3-Day Trial',
                    'cta_url' => route('vendor.subscription.index'),
                ];
            }
        }

        $productsCount = Product::where('vendor_id', $vendor->id)->count();
        $featuredCount = Product::where('vendor_id', $vendor->id)->where('is_featured', true)->count();
        $monthlyQuotesCount = VendorQuote::where('vendor_id', $vendor->id)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $maxProducts = $activePlan?->max_products;
        $maxLeads = $activePlan?->max_leads_per_month;
        $maxFeatured = (int) ($activePlan?->max_featured_products ?? 0);

        $commissionInfo = app(CommissionResolverService::class)->resolveForVendor(
            $vendor,
            $latestSub,
            $activePlan,
            $status
        );
        $commissionRate = $commissionInfo['commission_rate'];

        $isSuspended = $status === 'suspended';
        $canCreateProduct = !$isSuspended && (is_null($maxProducts) || $productsCount < $maxProducts);
        $canSubmitLeadQuote = !$isSuspended && (is_null($maxLeads) || $monthlyQuotesCount < $maxLeads);
        $canPurchaseAds = !$isSuspended;

        return [
            'subscription' => $latestSub,
            'plan' => $activePlan,
            'plan_name' => $activePlan?->name ?? 'Free',
            'plan_slug' => $activePlan?->slug ?? 'free',
            'status' => $status, // trialing, active, suspended, plan_suspended, pending_payment, expired, free
            'is_suspended' => $isSuspended,
            'is_trial' => $status === 'trialing',
            'days_remaining' => ($latestSub && $latestSub->isUsable()) ? $latestSub->daysRemaining() : null,
            'expires_at' => $latestSub?->ends_at?->format('d M Y'),
            'commission_rate' => $commissionRate,
            'seller_keep_percent' => $commissionInfo['seller_keep_percent'],
            'commission_source' => $commissionInfo['source'],
            'commission_label' => $commissionInfo['label'],
            'is_commission_override' => $commissionInfo['is_override'],
            'flat_platform_charge' => $commissionInfo['flat_platform_charge'],
            'products_count' => $productsCount,
            'max_products' => $maxProducts,
            'featured_count' => $featuredCount,
            'max_featured_products' => $maxFeatured,
            'monthly_quotes_count' => $monthlyQuotesCount,
            'max_leads_per_month' => $maxLeads,
            'can_create_product' => $canCreateProduct,
            'can_submit_lead_quote' => $canSubmitLeadQuote,
            'can_purchase_ads' => $canPurchaseAds,
            'alert' => $alert,
        ];
    }

    private function fallbackState(): array
    {
        return [
            'subscription' => null,
            'plan' => null,
            'plan_name' => 'Free',
            'plan_slug' => 'free',
            'status' => 'free',
            'is_suspended' => false,
            'is_trial' => false,
            'days_remaining' => null,
            'expires_at' => null,
            'commission_rate' => 15.00,
            'seller_keep_percent' => '85',
            'commission_source' => 'inactive_fallback',
            'commission_label' => 'Default Non-Subscribed Rate (15%)',
            'is_commission_override' => false,
            'flat_platform_charge' => 0.0,
            'products_count' => 0,
            'max_products' => 5,
            'featured_count' => 0,
            'max_featured_products' => 0,
            'monthly_quotes_count' => 0,
            'max_leads_per_month' => 3,
            'can_create_product' => true,
            'can_submit_lead_quote' => true,
            'can_purchase_ads' => true,
            'alert' => null,
        ];
    }
}
