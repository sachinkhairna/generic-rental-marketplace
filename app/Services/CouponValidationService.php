<?php

namespace App\Services;

use App\Models\Advertisement;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class CouponValidationService
{
    public const CONTEXT_BOOKING = 'customer_booking';
    public const CONTEXT_SUBSCRIPTION = 'subscription_plan';
    public const CONTEXT_ADVERTISEMENT = 'advertisement_package';

    /**
     * Validate a coupon code for a user/context and calculate the exact discount.
     *
     * @return array{coupon: Coupon, discount_amount: float, free_delivery: bool, message: string}
     */
    public function validateAndCalculate(
        string $rawCode,
        User $user,
        string $context,
        float $subtotal,
        float $deliveryCharge = 0.0
    ): array {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            throw new RuntimeException('Please enter a coupon code.');
        }

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [$code])->first();
        if (!$coupon) {
            throw new RuntimeException('Invalid coupon code.');
        }

        if ($coupon->status !== 'active') {
            throw new RuntimeException('This coupon is currently inactive.');
        }

        $today = now()->toDateString();
        if ($coupon->start_date && $coupon->start_date->toDateString() > $today) {
            throw new RuntimeException('This coupon is not active yet.');
        }
        if ($coupon->expiry_date && $coupon->expiry_date->toDateString() < $today) {
            throw new RuntimeException('This coupon has expired.');
        }

        if (!in_array($coupon->applicable_to, ['all', $context], true)) {
            throw new RuntimeException("This coupon is valid only for {$coupon->target_label}.");
        }

        if (!is_null($coupon->usage_limit) && $coupon->usage_count >= $coupon->usage_limit) {
            throw new RuntimeException('This coupon has reached its maximum redemption limit.');
        }

        if (Schema::hasTable('coupon_usages')) {
            $userUsages = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', $user->id)
                ->count();
            $perUserLimit = max(1, (int) ($coupon->per_user_limit ?? 1));
            if ($userUsages >= $perUserLimit) {
                throw new RuntimeException('You have already used this coupon the maximum number of times.');
            }
        }

        if ($coupon->first_order_only) {
            $hasPrior = match ($context) {
                self::CONTEXT_BOOKING => Booking::where('customer_id', $user->id)->exists(),
                self::CONTEXT_SUBSCRIPTION => VendorSubscription::where('vendor_id', $user->id)
                    ->where('total_paid', '>', 0)
                    ->exists(),
                self::CONTEXT_ADVERTISEMENT => Advertisement::where('vendor_id', $user->id)
                    ->where('payment_status', 'paid')
                    ->exists(),
                default => false,
            };

            if ($hasPrior) {
                throw new RuntimeException('This coupon is valid only on your first order/purchase.');
            }
        }

        if ($subtotal < (float) $coupon->min_order_amount) {
            throw new RuntimeException(
                'Minimum order amount of ₹' . number_format((float) $coupon->min_order_amount, 2) . ' is required for this coupon.'
            );
        }

        $discountAmount = 0.0;
        $freeDelivery = false;

        if ($coupon->discount_type === 'free_delivery') {
            if ($context !== self::CONTEXT_BOOKING) {
                throw new RuntimeException('Free Delivery coupons can only be applied to customer rental bookings.');
            }
            $freeDelivery = true;
            $discountAmount = round(max(0, $deliveryCharge), 2);
        } elseif ($coupon->discount_type === 'percentage') {
            $rawDiscount = ($subtotal * (float) $coupon->discount_value) / 100;
            if (!is_null($coupon->max_discount_amount) && (float) $coupon->max_discount_amount > 0) {
                $rawDiscount = min($rawDiscount, (float) $coupon->max_discount_amount);
            }
            $discountAmount = round(min($subtotal, max(0, $rawDiscount)), 2);
        } elseif ($coupon->discount_type === 'fixed_amount') {
            $discountAmount = round(min($subtotal, max(0, (float) $coupon->discount_value)), 2);
        }

        return [
            'coupon' => $coupon,
            'discount_amount' => $discountAmount,
            'free_delivery' => $freeDelivery,
            'message' => "Coupon {$coupon->code} applied ({$coupon->formatted_discount}).",
        ];
    }

    /**
     * Atomically record a coupon redemption inside an active DB transaction.
     */
    public function redeem(
        int $couponId,
        User $user,
        string $context,
        float $discountAmount,
        ?Model $redeemable = null
    ): ?CouponUsage {
        if (!Schema::hasTable('coupon_usages')) {
            return null;
        }

        if ($redeemable) {
            $alreadyRecorded = CouponUsage::where('coupon_id', $couponId)
                ->where('redeemable_type', $redeemable->getMorphClass())
                ->where('redeemable_id', $redeemable->getKey())
                ->first();

            if ($alreadyRecorded) {
                return $alreadyRecorded;
            }
        }

        $coupon = Coupon::where('id', $couponId)->lockForUpdate()->first();
        if (!$coupon) {
            return null;
        }

        if (!is_null($coupon->usage_limit) && $coupon->usage_count >= $coupon->usage_limit) {
            throw new RuntimeException('Coupon redemption limit reached while completing payment.');
        }

        $coupon->increment('usage_count');

        return CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'redeemable_type' => $redeemable?->getMorphClass(),
            'redeemable_id' => $redeemable?->getKey(),
            'context' => $context,
            'discount_amount' => $discountAmount,
            'used_at' => now(),
        ]);
    }
}
