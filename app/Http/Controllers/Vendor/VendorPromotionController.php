<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AdvertisementPackage;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Services\CouponValidationService;
use App\Services\PlanQuotaService;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class VendorPromotionController extends Controller
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected PlanQuotaService $quotaService,
        protected CouponValidationService $couponService
    ) {
    }

    public function index()
    {
        $vendor = Auth::user();
        $vendorId = $vendor->id;
        $planState = $this->quotaService->getVendorPlanState($vendor);

        $vendorAds = Advertisement::where('vendor_id', $vendorId)->latest()->get();
        $activeAds = $vendorAds->where('status', 'active');

        $stats = [
            'total_spent' => $vendorAds->where('payment_status', 'paid')->sum('total_amount'),
            'active_ads' => $activeAds->count(),
            'total_impressions' => $vendorAds->sum('views'),
            'total_clicks' => $vendorAds->sum('clicks'),
        ];

        return view('vendor.promotions.index', compact('stats', 'activeAds', 'planState'));
    }

    public function ads()
    {
        $planState = $this->quotaService->getVendorPlanState(Auth::user());
        $packages = AdvertisementPackage::active()->ordered()->get();
        $myAds = Advertisement::with('package')
            ->where('vendor_id', Auth::id())
            ->latest()
            ->get();

        return view('vendor.promotions.ads', compact('packages', 'myAds', 'planState'));
    }

    public function campaigns()
    {
        $dbCampaigns = \App\Models\Campaign::where('status', 'active')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('end_date')
            ->get();

        $availableCampaigns = $dbCampaigns->map(fn ($c) => [
            'id'             => $c->id,
            'name'           => $c->name,
            'description'    => $c->description ?? 'Platform-wide promotional campaign.',
            'fee'            => 0,
            'starts'         => $c->start_date?->format('Y-m-d') ?? now()->toDateString(),
            'ends'           => $c->end_date?->format('Y-m-d') ?? now()->addDays(30)->toDateString(),
            'vendors_joined' => \App\Models\Advertisement::where('status', 'active')->count(),
        ])->toArray();

        $myCampaigns = Advertisement::where('vendor_id', Auth::id())
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($ad) => [
                'id'              => $ad->id,
                'name'            => $ad->title,
                'status'          => $ad->status,
                'spent'           => (float) $ad->total_amount,
                'leads_generated' => (int) $ad->clicks,
            ])->toArray();

        return view('vendor.promotions.campaigns', compact('availableCampaigns', 'myCampaigns'));
    }

    public function purchase(string $packageSlug)
    {
        $planState = $this->quotaService->getVendorPlanState(Auth::user());
        if (!$planState['can_purchase_ads']) {
            return redirect()->route('vendor.promotions.ads')
                ->with('error', 'Your subscription is currently suspended. Purchasing new advertisements is paused.');
        }

        $selectedPackage = AdvertisementPackage::active()
            ->where('slug', $packageSlug)
            ->firstOrFail();

        if (!$selectedPackage->hasAvailableSlot()) {
            return redirect()->route('vendor.promotions.ads')
                ->with('error', "All {$selectedPackage->max_concurrent_slots} concurrent slots for \"{$selectedPackage->name}\" are currently occupied.");
        }

        $vendorProducts = Product::where('vendor_id', Auth::id())
            ->where('status', 'active')
            ->get(['id', 'name']);

        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        $subtotal = (float) $selectedPackage->price;
        $gst = round($subtotal * 0.18, 2);
        $total = round($subtotal + $gst, 2);

        $razorpayConfigured = $this->razorpay->isConfigured();
        $razorpayKey = $this->razorpay->key();
        $isTestMode = $this->razorpay->isTestMode();

        $availableCoupons = Schema::hasTable('coupons')
            ? Coupon::active()->forContext(CouponValidationService::CONTEXT_ADVERTISEMENT)->take(4)->get()
            : collect();

        return view('vendor.promotions.purchase', compact(
            'selectedPackage',
            'vendorProducts',
            'categories',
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
            'package_id' => 'required|exists:advertisement_packages,id',
            'coupon_code' => 'required|string|max:50',
        ]);

        $package = AdvertisementPackage::active()->findOrFail($validated['package_id']);
        $subtotal = (float) $package->price;

        try {
            $result = $this->couponService->validateAndCalculate(
                $validated['coupon_code'],
                Auth::user(),
                CouponValidationService::CONTEXT_ADVERTISEMENT,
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
        $planState = $this->quotaService->getVendorPlanState(Auth::user());
        if (!$planState['can_purchase_ads']) {
            return response()->json(['message' => 'Your subscription is suspended. Ad purchases are paused.'], 403);
        }

        $validated = $request->validate([
            'package_id' => 'required|exists:advertisement_packages,id',
            'title' => 'required|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'category_id' => 'nullable|exists:categories,id',
            'image_url' => 'nullable|url|max:500',
            'payment_method' => 'nullable|in:upi,card,netbanking,wallet',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $package = AdvertisementPackage::active()->findOrFail($validated['package_id']);

        if (!$package->hasAvailableSlot()) {
            return response()->json(['message' => 'No slots currently available for this package.'], 422);
        }

        if ($package->ad_type === 'Featured Product' && empty($validated['product_id'])) {
            return response()->json(['message' => 'Please select a product to feature.'], 422);
        }

        if ($package->ad_type === 'Category Banner' && empty($validated['category_id'])) {
            return response()->json(['message' => 'Please select a target category.'], 422);
        }

        $subtotal = (float) $package->price;
        $coupon = null;
        $discount = 0.0;

        if (!empty($validated['coupon_code'])) {
            try {
                $couponResult = $this->couponService->validateAndCalculate(
                    $validated['coupon_code'],
                    Auth::user(),
                    CouponValidationService::CONTEXT_ADVERTISEMENT,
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

        // 100% coupon discount (zero payable): create and activate without Razorpay
        if ($total < 1) {
            $ad = DB::transaction(function () use ($validated, $package, $coupon, $subtotal, $discount) {
                $requiresApproval = (bool) $package->requires_admin_approval;

                $ad = Advertisement::create([
                    'vendor_id' => Auth::id(),
                    'ad_package_id' => $package->id,
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'title' => $validated['title'],
                    'type' => $package->ad_type,
                    'target_category_id' => $validated['category_id'] ?? null,
                    'target_product_id' => $validated['product_id'] ?? null,
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addDays($package->duration_days)->toDateString(),
                    'amount' => $subtotal,
                    'discount_amount' => $discount,
                    'gst_amount' => 0,
                    'total_amount' => 0,
                    'payment_status' => 'paid',
                    'status' => $requiresApproval ? 'pending' : 'active',
                    'image_url' => $validated['image_url'] ?? null,
                ]);

                $txn = PaymentTransaction::create([
                    'user_id' => Auth::id(),
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'payable_type' => Advertisement::class,
                    'payable_id' => $ad->id,
                    'gateway' => 'coupon',
                    'amount' => $subtotal,
                    'discount_amount' => $discount,
                    'tax_amount' => 0,
                    'total_amount' => 0,
                    'currency' => 'INR',
                    'method' => 'coupon',
                    'status' => 'captured',
                    'notes' => [
                        'purpose' => 'advertisement',
                        'ad_id' => $ad->id,
                        'package_id' => $package->id,
                        'coupon_id' => $coupon?->id,
                        'coupon_code' => $coupon?->code,
                    ],
                    'paid_at' => now(),
                ]);

                $ad->update(['payment_transaction_id' => $txn->id]);

                if ($coupon) {
                    $this->couponService->redeem(
                        $coupon->id,
                        Auth::user(),
                        CouponValidationService::CONTEXT_ADVERTISEMENT,
                        $discount,
                        $ad
                    );
                }

                Cache::forget('homepage_data');
                return $ad;
            });

            return response()->json([
                'zero_payment' => true,
                'redirect_url' => route('vendor.promotions.success', [
                    'package' => $package->slug,
                    'amount' => $ad->amount,
                    'total' => 0,
                    'txn' => 'COUPON-' . ($coupon?->code ?? $ad->id),
                    'status' => $ad->status,
                ]),
            ]);
        }

        $receipt = 'AD_' . Auth::id() . '_' . strtoupper(Str::random(8));

        try {
            $order = $this->razorpay->createOrder($total, $receipt, [
                'purpose' => 'advertisement',
                'vendor_id' => (string) Auth::id(),
                'package_id' => (string) $package->id,
                'coupon_code' => $coupon?->code ?? '',
            ]);

            DB::transaction(function () use ($validated, $package, $order, $coupon, $subtotal, $discount, $gst, $total) {
                $ad = Advertisement::create([
                    'vendor_id' => Auth::id(),
                    'ad_package_id' => $package->id,
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'title' => $validated['title'],
                    'type' => $package->ad_type,
                    'target_category_id' => $validated['category_id'] ?? null,
                    'target_product_id' => $validated['product_id'] ?? null,
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addDays($package->duration_days)->toDateString(),
                    'amount' => $subtotal,
                    'discount_amount' => $discount,
                    'gst_amount' => $gst,
                    'total_amount' => $total,
                    'payment_status' => 'unpaid',
                    'status' => 'draft',
                    'image_url' => $validated['image_url'] ?? null,
                ]);

                $txn = PaymentTransaction::create([
                    'user_id' => Auth::id(),
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'payable_type' => Advertisement::class,
                    'payable_id' => $ad->id,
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
                        'purpose' => 'advertisement',
                        'ad_id' => $ad->id,
                        'package_id' => $package->id,
                        'coupon_id' => $coupon?->id,
                        'coupon_code' => $coupon?->code,
                    ],
                    'gateway_payload' => $order,
                ]);

                $ad->update(['payment_transaction_id' => $txn->id]);
            });

            return response()->json([
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
                'key' => $this->razorpay->key(),
                'name' => config('app.name', 'RentalPro'),
                'description' => "{$package->name} ({$package->duration_days} days)",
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

        $ad = DB::transaction(function () use ($validated, $paymentDetails) {
            $txn = PaymentTransaction::where('razorpay_order_id', $validated['razorpay_order_id'])
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($txn->status !== 'captured') {
                $txn->update([
                    'razorpay_payment_id' => $validated['razorpay_payment_id'],
                    'razorpay_signature' => $validated['razorpay_signature'],
                    'method' => $paymentDetails['method'] ?? $txn->method,
                    'status' => 'captured',
                    'gateway_payload' => $paymentDetails ?? $txn->gateway_payload,
                    'paid_at' => now(),
                ]);
            }

            $ad = Advertisement::with('package')->findOrFail($txn->payable_id);
            $requiresApproval = (bool) ($ad->package?->requires_admin_approval ?? true);

            $ad->update([
                'payment_status' => 'paid',
                'status' => $requiresApproval ? 'pending' : 'active',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays($ad->package?->duration_days ?? 7)->toDateString(),
            ]);

            if ($txn->coupon_id) {
                $this->couponService->redeem(
                    $txn->coupon_id,
                    Auth::user(),
                    CouponValidationService::CONTEXT_ADVERTISEMENT,
                    (float) $txn->discount_amount,
                    $ad
                );
            }

            Cache::forget('homepage_data');

            return $ad;
        });

        return response()->json([
            'success' => true,
            'redirect_url' => route('vendor.promotions.success', [
                'package' => $ad->package?->slug ?? 'ad',
                'amount' => $ad->amount,
                'total' => $ad->total_amount,
                'txn' => $validated['razorpay_payment_id'],
                'status' => $ad->status,
            ]),
        ]);
    }

    public function checkout(Request $request)
    {
        return redirect()->route('vendor.promotions.ads')
            ->with('error', 'Please complete payment using Razorpay Checkout.');
    }

    public function success(Request $request)
    {
        $packageSlug = $request->get('package', 'featured-product');
        $package = AdvertisementPackage::where('slug', $packageSlug)->first();

        return view('vendor.promotions.success', [
            'packageName' => $package?->name ?? ucfirst(str_replace('-', ' ', $packageSlug)),
            'amount' => (float) $request->get('amount', $package?->price ?? 0),
            'totalPaid' => $request->get('total'),
            'transactionId' => $request->get('txn', 'TXN' . strtoupper(uniqid())),
            'adStatus' => $request->get('status', 'pending'),
        ]);
    }
}
