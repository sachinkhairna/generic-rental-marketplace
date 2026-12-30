<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubscriptionService
{
    /**
     * Activate the one-time 3-day free trial for a vendor.
     */
    public function activateFreeTrial(User $vendor, ?SubscriptionPlan $trialPlan = null): VendorSubscription
    {
        if ($vendor->hasUsedTrial()) {
            throw new RuntimeException('You have already used your one-time free trial.');
        }

        $trialPlan ??= SubscriptionPlan::active()
            ->where(function ($q) {
                $q->where('slug', '3-day-free-trial')
                  ->orWhere('billing_cycle', 'trial');
            })
            ->first();

        if (!$trialPlan) {
            throw new RuntimeException('3-Day Free Trial plan is currently unavailable.');
        }

        return DB::transaction(function () use ($vendor, $trialPlan) {
            $days = max(1, (int) ($trialPlan->duration_days ?: 3));
            $now = now();

            // Supersede any existing active/trialing/pending subscription
            VendorSubscription::where('vendor_id', $vendor->id)
                ->whereIn('status', ['trialing', 'active', 'pending_payment', 'suspended'])
                ->update(['status' => 'cancelled', 'cancelled_at' => $now]);

            $subscription = VendorSubscription::create([
                'vendor_id' => $vendor->id,
                'plan_id' => $trialPlan->id,
                'status' => 'trialing',
                'starts_at' => $now,
                'trial_ends_at' => $now->copy()->addDays($days),
                'ends_at' => $now->copy()->addDays($days),
                'auto_renew' => false,
                'amount_paid' => 0,
                'gst_amount' => 0,
                'total_paid' => 0,
            ]);

            $vendor->update(['has_used_trial' => true]);

            return $subscription;
        });
    }

    /**
     * Activate a paid or admin-assigned plan for a vendor.
     */
    public function activatePlan(
        User $vendor,
        SubscriptionPlan $plan,
        ?PaymentTransaction $transaction = null,
        ?int $customDays = null,
        array $couponData = []
    ): VendorSubscription {
        return DB::transaction(function () use ($vendor, $plan, $transaction, $customDays, $couponData) {
            $now = now();
            $days = $customDays ?? max(1, (int) $plan->duration_days);

            VendorSubscription::where('vendor_id', $vendor->id)
                ->whereIn('status', ['trialing', 'active', 'pending_payment', 'suspended'])
                ->update(['status' => 'cancelled', 'cancelled_at' => $now]);

            $status = $plan->isTrialPlan() ? 'trialing' : 'active';

            $subscription = VendorSubscription::create([
                'vendor_id' => $vendor->id,
                'plan_id' => $plan->id,
                'payment_transaction_id' => $transaction?->id,
                'coupon_id' => $couponData['coupon_id'] ?? $transaction?->coupon_id,
                'coupon_code' => $couponData['coupon_code'] ?? $transaction?->coupon_code,
                'status' => $status,
                'starts_at' => $now,
                'trial_ends_at' => $status === 'trialing' ? $now->copy()->addDays($days) : null,
                'ends_at' => $plan->billing_cycle === 'lifetime' ? null : $now->copy()->addDays($days),
                'auto_renew' => false,
                'amount_paid' => $transaction?->amount ?? (float) $plan->price,
                'discount_amount' => $couponData['discount_amount'] ?? $transaction?->discount_amount ?? 0,
                'gst_amount' => $transaction?->tax_amount ?? 0,
                'total_paid' => $transaction?->total_amount ?? 0,
            ]);

            if ($status === 'trialing' && !$vendor->has_used_trial) {
                $vendor->update(['has_used_trial' => true]);
            }

            if ($transaction) {
                $transaction->update([
                    'payable_type' => VendorSubscription::class,
                    'payable_id' => $subscription->id,
                ]);
            }

            return $subscription;
        });
    }

    /**
     * Suspend or reactivate a vendor subscription from Admin.
     */
    public function toggleSubscriptionStatus(VendorSubscription $subscription, ?string $reason = null): VendorSubscription
    {
        if ($subscription->status === 'suspended') {
            $newStatus = $subscription->trial_ends_at && $subscription->trial_ends_at->isFuture()
                ? 'trialing'
                : 'active';

            $subscription->update([
                'status' => $newStatus,
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);
        } else {
            $subscription->update([
                'status' => 'suspended',
                'suspended_at' => now(),
                'suspension_reason' => $reason ?: 'Suspended by platform administrator.',
            ]);
        }

        return $subscription->fresh();
    }

    /**
     * Extend subscription validity by N days.
     */
    public function extendDays(VendorSubscription $subscription, int $days): VendorSubscription
    {
        $base = ($subscription->ends_at && $subscription->ends_at->isFuture())
            ? $subscription->ends_at->copy()
            : now();

        $updates = [
            'ends_at' => $base->addDays($days),
        ];

        if ($subscription->status === 'expired') {
            $updates['status'] = 'active';
        }

        if ($subscription->trial_ends_at && $subscription->status === 'trialing') {
            $trialBase = $subscription->trial_ends_at->isFuture() ? $subscription->trial_ends_at->copy() : now();
            $updates['trial_ends_at'] = $trialBase->addDays($days);
        }

        $subscription->update($updates);
        return $subscription->fresh();
    }

    /**
     * Expire overdue trialing/active subscriptions.
     */
    public function expireOverdue(): int
    {
        return VendorSubscription::whereIn('status', ['trialing', 'active'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->update(['status' => 'expired']);
    }
}
