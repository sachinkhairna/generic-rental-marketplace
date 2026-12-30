<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\PaymentTransaction;
use App\Models\SubscriptionPlan;
use App\Models\WebhookEvent;
use App\Services\CouponValidationService;
use App\Services\RazorpayService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected SubscriptionService $subscriptionService,
        protected CouponValidationService $couponService
    ) {
    }

    public function handle(Request $request)
    {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (!$this->razorpay->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('Razorpay webhook signature verification failed.');
            return response()->json(['status' => 'invalid_signature'], 400);
        }

        $payload = $request->all();
        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?? ($payload['event'] ?? 'evt') . '_' . md5($rawBody));
        $eventType = (string) ($payload['event'] ?? 'unknown');

        // Idempotency check
        if (WebhookEvent::where('event_id', $eventId)->exists()) {
            return response()->json(['status' => 'already_processed'], 200);
        }

        $webhookLog = WebhookEvent::create([
            'event_id' => $eventId,
            'event_type' => $eventType,
            'payload' => $payload,
            'status' => 'received',
        ]);

        try {
            $paymentEntity = $payload['payload']['payment']['entity'] ?? null;

            if ($eventType === 'payment.captured' && $paymentEntity) {
                $this->handlePaymentCaptured($paymentEntity);
            } elseif ($eventType === 'payment.failed' && $paymentEntity) {
                $this->handlePaymentFailed($paymentEntity);
            }

            $webhookLog->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

            return response()->json(['status' => 'ok'], 200);
        } catch (\Throwable $e) {
            $webhookLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            Log::error('Razorpay webhook error: ' . $e->getMessage());

            return response()->json(['status' => 'error'], 500);
        }
    }

    protected function handlePaymentCaptured(array $payment): void
    {
        $orderId = $payment['order_id'] ?? null;
        $paymentId = $payment['id'] ?? null;

        if (!$orderId || !$paymentId) {
            return;
        }

        DB::transaction(function () use ($orderId, $paymentId, $payment) {
            $transaction = PaymentTransaction::where('razorpay_order_id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$transaction || $transaction->status === 'captured') {
                return;
            }

            $transaction->update([
                'razorpay_payment_id' => $paymentId,
                'method' => $payment['method'] ?? $transaction->method,
                'status' => 'captured',
                'gateway_payload' => $payment,
                'paid_at' => now(),
            ]);

            $notes = $transaction->notes ?? [];
            $purpose = $notes['purpose'] ?? null;

            if ($purpose === 'subscription' && !empty($notes['plan_id']) && $transaction->user) {
                $plan = SubscriptionPlan::find($notes['plan_id']);
                if ($plan) {
                    $subscription = $this->subscriptionService->activatePlan($transaction->user, $plan, $transaction);
                    if ($transaction->coupon_id) {
                        $this->couponService->redeem(
                            $transaction->coupon_id,
                            $transaction->user,
                            CouponValidationService::CONTEXT_SUBSCRIPTION,
                            (float) $transaction->discount_amount,
                            $subscription
                        );
                    }
                }
            } elseif ($purpose === 'advertisement' && $transaction->payable instanceof Advertisement) {
                $ad = $transaction->payable;
                $requiresApproval = (bool) ($ad->package?->requires_admin_approval ?? true);
                $ad->update([
                    'payment_status' => 'paid',
                    'status' => $requiresApproval ? 'pending' : 'active',
                ]);
                if ($transaction->coupon_id && $transaction->user) {
                    $this->couponService->redeem(
                        $transaction->coupon_id,
                        $transaction->user,
                        CouponValidationService::CONTEXT_ADVERTISEMENT,
                        (float) $transaction->discount_amount,
                        $ad
                    );
                }
                Cache::forget('homepage_data');
            } elseif ($purpose === 'booking') {
                app(\App\Http\Controllers\Customer\CheckoutController::class)
                    ->finalizePaidBookingFromTransaction($transaction, $paymentId, null, $payment);
            }
        });
    }

    protected function handlePaymentFailed(array $payment): void
    {
        $orderId = $payment['order_id'] ?? null;
        if (!$orderId) {
            return;
        }

        PaymentTransaction::where('razorpay_order_id', $orderId)
            ->where('status', '!=', 'captured')
            ->update([
                'razorpay_payment_id' => $payment['id'] ?? null,
                'status' => 'failed',
                'gateway_payload' => $payment,
            ]);
    }
}
