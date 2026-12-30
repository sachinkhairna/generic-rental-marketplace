<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use App\Services\CommissionResolverService;
use App\Services\CouponValidationService;
use App\Services\RazorpayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        protected CouponValidationService $couponService,
        protected RazorpayService $razorpay,
        protected CommissionResolverService $commissionResolver
    ) {
    }

    /**
     * Show the checkout page with calculated totals
     */
    public function index(Request $request, $slug)
    {
        $product = Product::visibleOnWeb()->where('slug', $slug)->with(['vendor', 'category'])->firstOrFail();

        $orderType = ($request->get('mode') === 'buy' && in_array($product->listing_type, ['buy', 'both'], true))
            ? 'buy'
            : 'rent';

        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d', strtotime('+1 day')));
        $quantity = max(1, (int) $request->get('quantity', 1));

        $quote = $this->calculateCheckoutQuote(
            $product,
            $orderType,
            $startDate,
            $endDate,
            $quantity,
            Auth::user(),
            null
        );

        $availableCoupons = Schema::hasTable('coupons')
            ? Coupon::active()->forContext(CouponValidationService::CONTEXT_BOOKING)->take(4)->get()
            : collect();

        $razorpayConfigured = $this->razorpay->isConfigured();
        $isTestMode = $this->razorpay->isTestMode();
        $idempotencyKey = (string) Str::uuid();

        return view('customer.checkout.index', [
            'product' => $product,
            'orderType' => $orderType,
            'unitPrice' => $quote['unit_price'],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'quantity' => $quantity,
            'days' => $quote['days'],
            'totalPrice' => $quote['subtotal'],
            'deposit' => $quote['security_deposit'],
            'platformFee' => $quote['platform_fee'],
            'taxAmount' => $quote['tax_amount'],
            'grandTotal' => $quote['total_amount'],
            'availableCoupons' => $availableCoupons,
            'razorpayConfigured' => $razorpayConfigured,
            'isTestMode' => $isTestMode,
            'idempotencyKey' => $idempotencyKey,
        ]);
    }

    /**
     * AJAX endpoint to validate and preview a coupon on customer checkout
     */
    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'order_type' => 'nullable|in:rent,buy',
            'coupon_code' => 'required|string|max:50',
        ]);

        $product = Product::visibleOnWeb()->findOrFail($validated['product_id']);
        $orderType = ($validated['order_type'] ?? 'rent') === 'buy' && in_array($product->listing_type, ['buy', 'both'], true)
            ? 'buy'
            : 'rent';

        try {
            $quote = $this->calculateCheckoutQuote(
                $product,
                $orderType,
                $validated['start_date'],
                $validated['end_date'],
                (int) $validated['quantity'],
                Auth::user(),
                $validated['coupon_code']
            );

            return response()->json([
                'success' => true,
                'message' => $quote['coupon_message'] ?? 'Coupon applied!',
                'coupon_code' => $quote['coupon_code'],
                'discount_amount' => $quote['discount_amount'],
                'platform_fee' => $quote['platform_fee'],
                'tax_amount' => $quote['tax_amount'],
                'grand_total' => $quote['total_amount'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Create a Razorpay Order for customer booking/purchase without creating an unpaid Booking row first.
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'quantity' => 'required|integer|min:1',
            'order_type' => 'nullable|in:rent,buy',
            'fulfillment' => 'nullable|in:delivery,pickup',
            'coupon_code' => 'nullable|string|max:50',
            'idempotency_key' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        $idemKey = $validated['idempotency_key'] ?? null;

        if ($idemKey && Cache::has($this->idempotencyCacheKey($user->id, $idemKey))) {
            return response()->json([
                'zero_payment' => true,
                'redirect_url' => route('customer.bookings'),
                'message' => 'This booking has already been processed.',
            ]);
        }

        $product = Product::visibleOnWeb()->findOrFail($validated['product_id']);
        $orderType = ($validated['order_type'] ?? 'rent') === 'buy' && in_array($product->listing_type, ['buy', 'both'], true)
            ? 'buy'
            : 'rent';

        try {
            $this->assertNoDuplicateOrStockConflict(
                $user->id,
                $product,
                $validated['start_date'],
                $validated['end_date'],
                (int) $validated['quantity'],
                $orderType
            );

            $quote = $this->calculateCheckoutQuote(
                $product,
                $orderType,
                $validated['start_date'],
                $validated['end_date'],
                (int) $validated['quantity'],
                $user,
                $validated['coupon_code'] ?? null
            );
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        // Zero-payable (100% coupon discount): create paid booking directly
        if ($quote['total_amount'] < 1) {
            try {
                $booking = DB::transaction(function () use ($user, $product, $orderType, $validated, $quote, $idemKey) {
                    $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
                    $this->assertNoDuplicateOrStockConflict(
                        $user->id,
                        $lockedProduct,
                        $validated['start_date'],
                        $validated['end_date'],
                        (int) $validated['quantity'],
                        $orderType
                    );

                    $booking = $this->createBookingRecord(
                        $user,
                        $lockedProduct,
                        $orderType,
                        $validated['start_date'],
                        $validated['end_date'],
                        (int) $validated['quantity'],
                        $quote,
                        [
                            'payment_status' => 'paid',
                            'payment_method' => 'coupon',
                            'transaction_id' => 'COUPON-' . ($quote['coupon_code'] ?? strtoupper(Str::random(6))),
                            'paid_at' => now(),
                            'delivery_address' => ($validated['fulfillment'] ?? 'delivery') === 'pickup'
                                ? 'Self Pickup from Vendor Location'
                                : null,
                        ]
                    );

                    PaymentTransaction::create([
                        'user_id' => $user->id,
                        'coupon_id' => $quote['coupon_id'],
                        'coupon_code' => $quote['coupon_code'],
                        'payable_type' => Booking::class,
                        'payable_id' => $booking->id,
                        'gateway' => 'coupon',
                        'amount' => $quote['subtotal'],
                        'discount_amount' => $quote['discount_amount'],
                        'tax_amount' => 0,
                        'total_amount' => 0,
                        'currency' => 'INR',
                        'method' => 'coupon',
                        'status' => 'captured',
                        'notes' => ['purpose' => 'booking', 'booking_id' => $booking->id],
                        'paid_at' => now(),
                    ]);

                    if ($idemKey) {
                        Cache::put($this->idempotencyCacheKey($user->id, $idemKey), $booking->id, now()->addMinutes(15));
                    }

                    return $booking;
                });

                session()->flash('success', "Booking {$booking->booking_number} confirmed with coupon!");

                return response()->json([
                    'zero_payment' => true,
                    'redirect_url' => route('customer.bookings'),
                ]);
            } catch (\Throwable $e) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
        }

        $receipt = 'BK_' . $user->id . '_' . strtoupper(Str::random(8));

        try {
            $order = $this->razorpay->createOrder($quote['total_amount'], $receipt, [
                'purpose' => 'booking',
                'customer_id' => (string) $user->id,
                'product_id' => (string) $product->id,
                'order_type' => $orderType,
                'coupon_code' => $quote['coupon_code'] ?? '',
            ]);

            PaymentTransaction::create([
                'user_id' => $user->id,
                'coupon_id' => $quote['coupon_id'],
                'coupon_code' => $quote['coupon_code'],
                'gateway' => 'razorpay',
                'razorpay_order_id' => $order['id'],
                'amount' => $quote['subtotal'],
                'discount_amount' => $quote['discount_amount'],
                'tax_amount' => $quote['tax_amount'],
                'total_amount' => $quote['total_amount'],
                'currency' => 'INR',
                'method' => 'razorpay',
                'status' => 'created',
                'notes' => [
                    'purpose' => 'booking',
                    'product_id' => $product->id,
                    'order_type' => $orderType,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'quantity' => (int) $validated['quantity'],
                    'fulfillment' => $validated['fulfillment'] ?? 'delivery',
                    'unit_price' => $quote['unit_price'],
                    'subtotal' => $quote['subtotal'],
                    'security_deposit' => $quote['security_deposit'],
                    'platform_fee' => $quote['platform_fee'],
                    'commission_rate_applied' => $quote['commission_rate_applied'],
                    'commission_source' => $quote['commission_source'],
                    'platform_flat_fee' => $quote['platform_flat_fee'],
                    'tax_amount' => $quote['tax_amount'],
                    'discount_amount' => $quote['discount_amount'],
                    'delivery_charge' => $quote['delivery_charge'],
                    'total_amount' => $quote['total_amount'],
                    'vendor_payout' => $quote['vendor_payout'],
                    'coupon_id' => $quote['coupon_id'],
                    'coupon_code' => $quote['coupon_code'],
                    'idempotency_key' => $idemKey,
                ],
                'gateway_payload' => $order,
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
                'key' => $this->razorpay->key(),
                'name' => config('app.name', 'RentalPro'),
                'description' => Str::limit($product->name, 80) . ($orderType === 'buy' ? ' (Buy)' : ' (Rental)'),
                'prefill' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'contact' => $user->phone ?? '',
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Verify Razorpay signature and create the Booking once idempotently.
     */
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

        try {
            $booking = DB::transaction(function () use ($validated, $paymentDetails) {
                $transaction = PaymentTransaction::where('razorpay_order_id', $validated['razorpay_order_id'])
                    ->where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();

                return $this->finalizePaidBookingFromTransaction(
                    $transaction,
                    $validated['razorpay_payment_id'],
                    $validated['razorpay_signature'],
                    $paymentDetails
                );
            });

            session()->flash('success', "Payment successful! Booking {$booking->booking_number} has been placed.");

            return response()->json([
                'success' => true,
                'booking_number' => $booking->booking_number,
                'redirect_url' => route('customer.bookings'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Shared idempotent booking creator called by both Checkout verify & Webhook.
     */
    public function finalizePaidBookingFromTransaction(
        PaymentTransaction $transaction,
        string $paymentId,
        ?string $signature = null,
        ?array $paymentDetails = null
    ): Booking {
        if ($transaction->status === 'captured' && $transaction->payable_id) {
            $existing = Booking::find($transaction->payable_id);
            if ($existing) {
                return $existing;
            }
        }

        // Prevent duplicate bookings if the same Razorpay payment ID was already recorded
        $existingByTxn = Booking::where('transaction_id', $paymentId)->first();
        if ($existingByTxn) {
            return $existingByTxn;
        }

        $notes = $transaction->notes ?? [];
        $product = Product::where('id', $notes['product_id'] ?? 0)->lockForUpdate()->firstOrFail();
        $user = User::findOrFail($transaction->user_id);

        $orderType = ($notes['order_type'] ?? 'rent') === 'buy' ? 'buy' : 'rent';
        $startDate = $notes['start_date'];
        $endDate = $notes['end_date'];
        $quantity = max(1, (int) ($notes['quantity'] ?? 1));

        $this->assertNoDuplicateOrStockConflict(
            $user->id,
            $product,
            $startDate,
            $endDate,
            $quantity,
            $orderType
        );

        $quote = [
            'unit_price' => (float) ($notes['unit_price'] ?? $product->price_per_unit),
            'subtotal' => (float) ($notes['subtotal'] ?? $transaction->amount),
            'security_deposit' => (float) ($notes['security_deposit'] ?? 0),
            'platform_fee' => (float) ($notes['platform_fee'] ?? 0),
            'commission_rate_applied' => isset($notes['commission_rate_applied']) ? (float) $notes['commission_rate_applied'] : null,
            'commission_source' => $notes['commission_source'] ?? null,
            'platform_flat_fee' => (float) ($notes['platform_flat_fee'] ?? 0),
            'tax_amount' => (float) ($notes['tax_amount'] ?? $transaction->tax_amount),
            'discount_amount' => (float) ($notes['discount_amount'] ?? $transaction->discount_amount),
            'delivery_charge' => (float) ($notes['delivery_charge'] ?? 0),
            'total_amount' => (float) ($notes['total_amount'] ?? $transaction->total_amount),
            'vendor_payout' => (float) ($notes['vendor_payout'] ?? 0),
            'coupon_id' => $transaction->coupon_id,
            'coupon_code' => $transaction->coupon_code,
        ];

        $booking = $this->createBookingRecord(
            $user,
            $product,
            $orderType,
            $startDate,
            $endDate,
            $quantity,
            $quote,
            [
                'payment_status' => 'paid',
                'payment_method' => $paymentDetails['method'] ?? 'razorpay',
                'transaction_id' => $paymentId,
                'paid_at' => now(),
                'delivery_address' => ($notes['fulfillment'] ?? 'delivery') === 'pickup'
                    ? 'Self Pickup from Vendor Location'
                    : null,
            ]
        );

        $transaction->update([
            'payable_type' => Booking::class,
            'payable_id' => $booking->id,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature ?? $transaction->razorpay_signature,
            'method' => $paymentDetails['method'] ?? $transaction->method,
            'status' => 'captured',
            'gateway_payload' => $paymentDetails ?? $transaction->gateway_payload,
            'paid_at' => now(),
        ]);

        if (!empty($notes['idempotency_key'])) {
            Cache::put(
                $this->idempotencyCacheKey($user->id, (string) $notes['idempotency_key']),
                $booking->id,
                now()->addMinutes(15)
            );
        }

        return $booking;
    }

    /**
     * Direct form submission endpoint (used for Wallet / fallback checkout, with duplicate guard).
     */
    public function process(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'quantity' => 'required|integer|min:1',
            'order_type' => 'nullable|in:rent,buy',
            'fulfillment' => 'nullable|in:delivery,pickup',
            'coupon_code' => 'nullable|string|max:50',
            'idempotency_key' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        $idemKey = $request->input('idempotency_key');
        if ($idemKey && Cache::has($this->idempotencyCacheKey($user->id, $idemKey))) {
            return redirect()->route('customer.bookings')
                ->with('info', 'This booking was already submitted.');
        }

        $product = Product::visibleOnWeb()->findOrFail($request->product_id);

        if ($product->available_quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough units available.'])->withInput();
        }

        $orderType = ($request->input('order_type') === 'buy' && in_array($product->listing_type, ['buy', 'both'], true))
            ? 'buy'
            : 'rent';

        try {
            $quote = $this->calculateCheckoutQuote(
                $product,
                $orderType,
                $request->start_date,
                $request->end_date,
                (int) $request->quantity,
                $user,
                $request->filled('coupon_code') ? $request->coupon_code : null
            );
        } catch (\Throwable $e) {
            return back()->withErrors(['coupon_code' => $e->getMessage()])->withInput();
        }

        DB::beginTransaction();
        try {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            $this->assertNoDuplicateOrStockConflict(
                $user->id,
                $lockedProduct,
                $request->start_date,
                $request->end_date,
                (int) $request->quantity,
                $orderType
            );

            $booking = $this->createBookingRecord(
                $user,
                $lockedProduct,
                $orderType,
                $request->start_date,
                $request->end_date,
                (int) $request->quantity,
                $quote,
                [
                    'payment_status' => 'pending',
                    'payment_method' => $request->payment ?? 'razorpay',
                    'delivery_address' => $request->input('fulfillment') === 'pickup'
                        ? 'Self Pickup from Vendor Location'
                        : null,
                ]
            );

            if ($idemKey) {
                Cache::put($this->idempotencyCacheKey($user->id, $idemKey), $booking->id, now()->addMinutes(15));
            }

            DB::commit();

            return redirect()->route('customer.bookings')
                ->with('success', $quote['coupon_code']
                    ? "Booking created with coupon {$quote['coupon_code']} (saved ₹" . number_format($quote['discount_amount'], 2) . ")!"
                    : 'Booking created successfully! Please complete payment.');
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Booking failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    protected function calculateCheckoutQuote(
        Product $product,
        string $orderType,
        string $startDate,
        string $endDate,
        int $quantity,
        User $user,
        ?string $couponCode
    ): array {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $orderType === 'buy' ? 1 : max(1, $start->diffInDays($end));
        $unitPrice = $orderType === 'buy' ? $product->effective_sale_price : (float) $product->price_per_unit;

        $subtotal = round($unitPrice * $quantity * $days, 2);
        $securityDeposit = $orderType === 'buy' ? 0.0 : round((float) $product->security_deposit * $quantity, 2);
        $deliveryCharge = 0.0;

        $couponId = null;
        $appliedCouponCode = null;
        $couponMessage = null;
        $discountAmount = 0.0;
        $fundedBy = 'platform';

        if (!empty($couponCode)) {
            $couponResult = $this->couponService->validateAndCalculate(
                $couponCode,
                $user,
                CouponValidationService::CONTEXT_BOOKING,
                $subtotal,
                $deliveryCharge
            );
            $coupon = $couponResult['coupon'];
            $couponId = $coupon->id;
            $appliedCouponCode = $coupon->code;
            $couponMessage = $couponResult['message'];
            $discountAmount = $couponResult['discount_amount'];
            $fundedBy = $coupon->discount_funded_by ?? 'platform';
            if ($couponResult['free_delivery']) {
                $deliveryCharge = 0.0;
            }
        }

        $discountedSubtotal = max(0, $subtotal - $discountAmount);
        $vendor = $product->vendor ?? User::find($product->vendor_id);
        $resolvedCommission = $vendor
            ? $this->commissionResolver->resolveForVendor($vendor)
            : [
                'commission_rate' => 5.00,
                'flat_platform_charge' => 0.0,
                'source' => 'default',
                'is_override' => false,
                'buyer_fee_rate' => 5.00,
                'apply_seller_commission_at_checkout' => false,
            ];

        $platformFee = round($subtotal * ($resolvedCommission['buyer_fee_rate'] / 100), 2);
        $useResolvedForVendorPayout = $resolvedCommission['is_override']
            || $resolvedCommission['apply_seller_commission_at_checkout']
            || $resolvedCommission['flat_platform_charge'] > 0;

        $commissionRateApplied = $useResolvedForVendorPayout
            ? $resolvedCommission['commission_rate']
            : $resolvedCommission['buyer_fee_rate'];
        $commissionSource = $useResolvedForVendorPayout ? $resolvedCommission['source'] : 'standard_fee';
        $platformFlatFee = $useResolvedForVendorPayout ? $resolvedCommission['flat_platform_charge'] : 0.0;

        $sellerCommissionDeduction = round($subtotal * ($commissionRateApplied / 100), 2) + $platformFlatFee;
        $taxAmount = round($discountedSubtotal * 0.18, 2);
        $totalAmount = round($discountedSubtotal + $securityDeposit + $deliveryCharge + $platformFee + $taxAmount, 2);
        $vendorPayout = $fundedBy === 'vendor'
            ? max(0, round($subtotal - $discountAmount - $sellerCommissionDeduction, 2))
            : max(0, round($subtotal - $sellerCommissionDeduction, 2));

        return [
            'days' => $days,
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal,
            'security_deposit' => $securityDeposit,
            'delivery_charge' => $deliveryCharge,
            'platform_fee' => $platformFee,
            'commission_rate_applied' => $commissionRateApplied,
            'commission_source' => $commissionSource,
            'platform_flat_fee' => $platformFlatFee,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'vendor_payout' => $vendorPayout,
            'coupon_id' => $couponId,
            'coupon_code' => $appliedCouponCode,
            'coupon_message' => $couponMessage,
        ];
    }

    protected function assertNoDuplicateOrStockConflict(
        int $customerId,
        Product $product,
        string $startDate,
        string $endDate,
        int $quantity,
        string $orderType
    ): void {
        if ($product->available_quantity < $quantity) {
            throw new RuntimeException('Not enough units available.');
        }

        // Prevent duplicate booking for the same customer, product, and overlapping dates
        $duplicateQuery = Booking::where('customer_id', $customerId)
            ->where('product_id', $product->id)
            ->where('order_type', $orderType)
            ->whereNotIn('status', ['cancelled', 'rejected']);

        if ($orderType === 'rent') {
            $duplicateQuery->where(function ($q) use ($startDate, $endDate) {
                $q->whereDate('start_date', '<=', $endDate)
                    ->whereDate('end_date', '>=', $startDate);
            });
        } else {
            $duplicateQuery->whereDate('start_date', $startDate)
                ->whereDate('end_date', $endDate);
        }

        $existing = $duplicateQuery->first();
        if ($existing) {
            throw new RuntimeException(
                "Duplicate booking prevented: you already have booking {$existing->booking_number} for this product on overlapping dates."
            );
        }

        // Prevent exceeding available stock for overlapping rental dates
        if ($orderType === 'rent') {
            $reservedQty = (int) Booking::where('product_id', $product->id)
                ->where('order_type', 'rent')
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->sum('quantity');

            if (($reservedQty + $quantity) > $product->available_quantity) {
                throw new RuntimeException('Selected dates do not have enough units available.');
            }
        }
    }

    protected function createBookingRecord(
        User $user,
        Product $product,
        string $orderType,
        string $startDate,
        string $endDate,
        int $quantity,
        array $quote,
        array $paymentFields
    ): Booking {
        $booking = Booking::create(array_merge([
            'booking_number' => 'BK-' . strtoupper(Str::random(8)),
            'customer_id' => $user->id,
            'product_id' => $product->id,
            'vendor_id' => $product->vendor_id,
            'coupon_id' => $quote['coupon_id'],
            'coupon_code' => $quote['coupon_code'],
            'rental_type' => $product->rental_type,
            'order_type' => $orderType,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'quantity' => $quantity,
            'price_per_unit' => $quote['unit_price'],
            'subtotal' => $quote['subtotal'],
            'security_deposit' => $quote['security_deposit'],
            'platform_fee' => $quote['platform_fee'],
            'commission_rate_applied' => $quote['commission_rate_applied'] ?? null,
            'commission_source' => $quote['commission_source'] ?? null,
            'platform_flat_fee' => $quote['platform_flat_fee'] ?? 0,
            'tax_amount' => $quote['tax_amount'],
            'discount_amount' => $quote['discount_amount'],
            'delivery_charge' => $quote['delivery_charge'],
            'total_amount' => $quote['total_amount'],
            'vendor_payout' => $quote['vendor_payout'],
            'status' => 'pending',
        ], $paymentFields));

        if (!empty($quote['coupon_id'])) {
            $this->couponService->redeem(
                $quote['coupon_id'],
                $user,
                CouponValidationService::CONTEXT_BOOKING,
                $quote['discount_amount'],
                $booking
            );
        }

        return $booking;
    }

    protected function idempotencyCacheKey(int $userId, string $key): string
    {
        return "checkout_idem_{$userId}_" . sha1($key);
    }
}
