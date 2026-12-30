<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\PaymentTransaction;
use App\Models\SubscriptionPlan;
use App\Services\CouponValidationService;
use App\Services\PlanQuotaService;
use App\Services\RazorpayService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService,
        protected RazorpayService $razorpay,
        protected PlanQuotaService $quotaService,
        protected CouponValidationService $couponService
    ) {
    }

    public function index()
    {
        $vendor = Auth::user();
        $planState = $this->quotaService->getVendorPlanState($vendor);
        $activeSub = $planState['subscription'];
        $hasUsedTrial = $vendor->hasUsedTrial();

        $trialPlan = SubscriptionPlan::active()
            ->where(fn ($q) => $q->where('slug', '3-day-free-trial')->orWhere('billing_cycle', 'trial'))
            ->first();

        $plans = SubscriptionPlan::active()
            ->where('billing_cycle', '!=', 'trial')
            ->ordered()
            ->get();

        $currentPlan = [
            'id' => $planState['plan_slug'],
            'name' => $planState['plan_name'],
            'status' => $planState['status'],
            'price' => (float) ($planState['plan']?->price ?? 0),
            'expires_at' => $planState['expires_at'] ?? 'No Expiry',
            'days_remaining' => $planState['days_remaining'],
            'is_trial' => $planState['is_trial'],
            'is_suspended' => $planState['is_suspended'],
            'commission_rate' => $planState['commission_rate'],
            'suspension_reason' => $activeSub?->suspension_reason,
        ];

        $history = $vendor->subscriptions()->with('plan')->take(10)->get();

        return view('vendor.subscription.index', compact(
            'currentPlan',
            'planState',
            'activeSub',
            'plans',
            'trialPlan',
            'hasUsedTrial',
            'history'
        ));
    }

    public function activateTrial()
    {
        try {
            $sub = $this->subscriptionService->activateFreeTrial(Auth::user());

            return redirect()->route('vendor.subscription.success', [
                'plan' => $sub->plan->slug,
                'trial' => 1,
            ])->with('success', 'Your 3-Day Free Trial is now active!');
        } catch (\Throwable $e) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', $e->getMessage());
        }
    }

    public function checkout(string $planSlug)
    {
        $plan = SubscriptionPlan::active()
            ->where('slug', $planSlug)
            ->firstOrFail();

        if ($plan->isTrialPlan()) {
            return $this->activateTrial();
        }

        if ($plan->isFreePlan()) {
            $this->subscriptionService->activatePlan(Auth::user(), $plan);
            return redirect()->route('vendor.subscription.index')
                ->with('success', 'Switched to Free plan.');
        }

        $subtotal = (float) $plan->price;
        $gst = round($subtotal * 0.18, 2);
        $total = round($subtotal + $gst, 2);

        $razorpayConfigured = $this->razorpay->isConfigured();
        $razorpayKey = $this->razorpay->key();
        $isTestMode = $this->razorpay->isTestMode();

        $availableCoupons = Schema::hasTable('coupons')
            ? Coupon::active()->forContext(CouponValidationService::CONTEXT_SUBSCRIPTION)->take(4)->get()
            : collect();

        return view('vendor.subscription.checkout', compact(
            'plan',
            'subtotal',
            'gst',
            'total',
            'razorpayConfigured',
            'razorpayKey',
            'isTestMode',
            'availableCoupons'
        ));
    }

    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'coupon_code' => 'required|string|max:50',
        ]);

        $plan = SubscriptionPlan::active()->findOrFail($validated['plan_id']);
        $subtotal = (float) $plan->price;

        try {
            $result = $this->couponService->validateAndCalculate(
                $validated['coupon_code'],
                Auth::user(),
                CouponValidationService::CONTEXT_SUBSCRIPTION,
                $subtotal
            );

            $discount = $result['discount_amount'];
            $discountedSubtotal = max(0, $subtotal - $discount);
            $gst = round($discountedSubtotal * 0.18, 2);
            $total = round($discountedSubtotal + $gst, 2);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'coupon_code' => $result['coupon']->code,
                'discount_amount' => $discount,
                'gst' => $gst,
                'total' => $total,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'nullable|in:upi,card,netbanking,wallet',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $plan = SubscriptionPlan::active()->findOrFail($validated['plan_id']);
        if ((float) $plan->price <= 0) {
            return response()->json(['message' => 'Free or trial plans do not require payment.'], 422);
        }

        $subtotal = (float) $plan->price;
        $coupon = null;
        $discount = 0.0;

        if (!empty($validated['coupon_code'])) {
            try {
                $couponResult = $this->couponService->validateAndCalculate(
                    $validated['coupon_code'],
                    Auth::user(),
                    CouponValidationService::CONTEXT_SUBSCRIPTION,
                    $subtotal
                );
                $coupon = $couponResult['coupon'];
                $discount = $couponResult['discount_amount'];
            } catch (\Throwable $e) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
        }

        $discountedSubtotal = max(0, $subtotal - $discount);
        $gst = round($discountedSubtotal * 0.18, 2);
        $total = round($discountedSubtotal + $gst, 2);

        // 100% coupon discount (zero payable): activate directly without Razorpay
        if ($total < 1) {
            $subscription = DB::transaction(function () use ($plan, $coupon, $subtotal, $discount) {
                $txn = PaymentTransaction::create([
                    'user_id' => Auth::id(),
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'gateway' => 'coupon',
                    'amount' => $subtotal,
                    'discount_amount' => $discount,
                    'tax_amount' => 0,
                    'total_amount' => 0,
                    'currency' => 'INR',
                    'method' => 'coupon',
                    'status' => 'captured',
                    'notes' => [
                        'purpose' => 'subscription',
                        'plan_id' => $plan->id,
                        'plan_name' => $plan->name,
                        'coupon_id' => $coupon?->id,
                        'coupon_code' => $coupon?->code,
                    ],
                    'paid_at' => now(),
                ]);

                $sub = $this->subscriptionService->activatePlan(Auth::user(), $plan, $txn, null, [
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'discount_amount' => $discount,
                ]);

                if ($coupon) {
                    $this->couponService->redeem(
                        $coupon->id,
                        Auth::user(),
                        CouponValidationService::CONTEXT_SUBSCRIPTION,
                        $discount,
                        $sub
                    );
                }

                return $sub;
            });

            return response()->json([
                'zero_payment' => true,
                'redirect_url' => route('vendor.subscription.success', [
                    'plan' => $plan->slug,
                    'txn' => 'COUPON-' . ($coupon?->code ?? $subscription->id),
                ]),
            ]);
        }

        $receipt = 'SUB_' . Auth::id() . '_' . strtoupper(Str::random(8));

        try {
            $order = $this->razorpay->createOrder($total, $receipt, [
                'purpose' => 'subscription',
                'vendor_id' => (string) Auth::id(),
                'plan_id' => (string) $plan->id,
                'plan_slug' => $plan->slug,
                'coupon_code' => $coupon?->code ?? '',
            ]);

            PaymentTransaction::create([
                'user_id' => Auth::id(),
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'gateway' => 'razorpay',
                'razorpay_order_id' => $order['id'],
                'amount' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $gst,
                'total_amount' => $total,
                'currency' => 'INR',
                'method' => $validated['payment_method'] ?? 'razorpay',
                'status' => 'created',
                'notes' => [
                    'purpose' => 'subscription',
                    'plan_id' => $plan->id,
                    'plan_name' => $plan->name,
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'discount_amount' => $discount,
                ],
                'gateway_payload' => $order,
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
                'key' => $this->razorpay->key(),
                'name' => config('app.name', 'RentalPro'),
                'description' => "{$plan->name} Subscription Plan",
                'prefill' => [
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'contact' => Auth::user()->phone ?? '',
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        if (!$this->razorpay->verifyPaymentSignature(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        )) {
            return response()->json(['success' => false, 'message' => 'Invalid Razorpay payment signature.'], 403);
        }

        $paymentDetails = $this->razorpay->fetchPayment($validated['razorpay_payment_id']);

        $result = DB::transaction(function () use ($validated, $paymentDetails) {
            $transaction = PaymentTransaction::where('razorpay_order_id', $validated['razorpay_order_id'])
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->status !== 'captured') {
                $transaction->update([
                    'razorpay_payment_id' => $validated['razorpay_payment_id'],
                    'razorpay_signature' => $validated['razorpay_signature'],
                    'method' => $paymentDetails['method'] ?? $transaction->method,
                    'status' => 'captured',
                    'gateway_payload' => $paymentDetails ?? $transaction->gateway_payload,
                    'paid_at' => now(),
                ]);
            }

            $plan = SubscriptionPlan::findOrFail($transaction->notes['plan_id']);
            $subscription = $this->subscriptionService->activatePlan(Auth::user(), $plan, $transaction);

            if ($transaction->coupon_id) {
                $this->couponService->redeem(
                    $transaction->coupon_id,
                    Auth::user(),
                    CouponValidationService::CONTEXT_SUBSCRIPTION,
                    (float) $transaction->discount_amount,
                    $subscription
                );
            }

            return ['plan' => $plan, 'transaction' => $transaction, 'subscription' => $subscription];
        });

        return response()->json([
            'success' => true,
            'redirect_url' => route('vendor.subscription.success', [
                'plan' => $result['plan']->slug,
                'txn' => $result['transaction']->razorpay_payment_id,
            ]),
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::active()->findOrFail($request->plan_id);
        if ($plan->isTrialPlan()) {
            return $this->activateTrial();
        }

        return redirect()->route('vendor.subscription.checkout', $plan->slug)
            ->with('error', 'Please complete payment via Razorpay Checkout.');
    }

    public function success(Request $request)
    {
        $planSlug = $request->get('plan', 'pro');
        $plan = SubscriptionPlan::where('slug', $planSlug)->first();

        if (!$plan) {
            $plan = new SubscriptionPlan([
                'name' => ucfirst($planSlug),
                'slug' => $planSlug,
                'price' => 0,
                'duration_days' => 30,
                'features' => ['Subscription activated'],
            ]);
        }

        $transactionId = $request->get('txn', 'TRIAL-' . strtoupper(Str::random(8)));

        return view('vendor.subscription.success', compact('plan', 'transactionId'));
    }

    public function cancel()
    {
        return redirect()->route('vendor.subscription.index')
            ->with('info', 'Subscription upgrade was cancelled.');
    }
}
