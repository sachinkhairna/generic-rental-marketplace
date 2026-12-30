<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CouponService;
use App\Services\LoyaltyService;
use App\Services\ReferralService;
use Illuminate\Http\Request;

class GrowthController extends Controller
{
    protected $couponService, $loyaltyService, $referralService;

    public function __construct(CouponService $couponService, LoyaltyService $loyaltyService, ReferralService $referralService)
    {
        $this->couponService = $couponService;
        $this->loyaltyService = $loyaltyService;
        $this->referralService = $referralService;
    }

   public function coupons()
    {
        $coupons = $this->couponService->getAll();
        return view('admin.growth.coupons', compact('coupons'));
    }

    public function createCoupon()
    {
        return view('admin.growth.coupons.create');
    }

    public function storeCoupon(Request $request)
    {
        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper(trim($request->code))]);
        }

        $validated = $request->validate([
            'code' => 'nullable|string|max:50|unique:coupons,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:Welcome,First Booking,Festival,Birthday,Vendor,Custom',
            'applicable_to' => 'required|in:all,customer_booking,subscription_plan,advertisement_package',
            'discount_type' => 'required|in:percentage,fixed_amount,free_delivery',
            'discount_value' => [
                'nullable',
                'required_if:discount_type,percentage,fixed_amount',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->discount_type === 'percentage' && (float) $value > 100) {
                        $fail('Percentage discount cannot exceed 100%.');
                    }
                },
            ],
            'min_order_amount' => 'required|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'first_order_only' => 'nullable|boolean',
            'discount_funded_by' => 'nullable|in:platform,vendor',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,scheduled,expired,disabled',
            'description' => 'nullable|string',
        ]);

        $validated['discount_value'] = $validated['discount_type'] === 'free_delivery' ? 0 : ($validated['discount_value'] ?? 0);
        $validated['per_user_limit'] = $validated['per_user_limit'] ?? 1;
        $validated['first_order_only'] = $request->boolean('first_order_only');
        $validated['discount_funded_by'] = $validated['discount_funded_by'] ?? 'platform';

        $this->couponService->create($validated);
        return redirect()->route('admin.growth.coupons')->with('success', 'Coupon created successfully.');
    }

    public function editCoupon($id)
    {
        $coupon = $this->couponService->findById($id);
        return view('admin.growth.coupons.edit', compact('coupon'));
    }

    public function updateCoupon(Request $request, $id)
    {
        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper(trim($request->code))]);
        }

        $validated = $request->validate([
            'code' => 'nullable|string|max:50|unique:coupons,code,' . $id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:Welcome,First Booking,Festival,Birthday,Vendor,Custom',
            'applicable_to' => 'required|in:all,customer_booking,subscription_plan,advertisement_package',
            'discount_type' => 'required|in:percentage,fixed_amount,free_delivery',
            'discount_value' => [
                'nullable',
                'required_if:discount_type,percentage,fixed_amount',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->discount_type === 'percentage' && (float) $value > 100) {
                        $fail('Percentage discount cannot exceed 100%.');
                    }
                },
            ],
            'min_order_amount' => 'required|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'first_order_only' => 'nullable|boolean',
            'discount_funded_by' => 'nullable|in:platform,vendor',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,scheduled,expired,disabled',
            'description' => 'nullable|string',
        ]);

        $validated['discount_value'] = $validated['discount_type'] === 'free_delivery' ? 0 : ($validated['discount_value'] ?? 0);
        $validated['per_user_limit'] = $validated['per_user_limit'] ?? 1;
        $validated['first_order_only'] = $request->boolean('first_order_only');
        $validated['discount_funded_by'] = $validated['discount_funded_by'] ?? 'platform';

        $this->couponService->update($id, $validated);
        return redirect()->route('admin.growth.coupons')->with('success', 'Coupon updated successfully.');
    }

    public function toggleCouponStatus($id)
    {
        $coupon = $this->couponService->findById($id);
        $newStatus = $coupon->status === 'active' ? 'disabled' : 'active';
        $this->couponService->update($id, ['status' => $newStatus]);

        return back()->with('success', "Coupon {$coupon->code} marked as {$newStatus}.");
    }

    public function destroyCoupon($id)
    {
        $this->couponService->delete($id);
        return redirect()->route('admin.growth.coupons')->with('success', 'Coupon deleted successfully.');
    }

    // ==================== LOYALTY PROGRAM ====================
    public function loyalty()
    {
        $tiers = $this->loyaltyService->getAll();
        return view('admin.growth.loyalty.index', compact('tiers'));
    }

    public function createLoyalty() { return view('admin.growth.loyalty.create'); }

    public function storeLoyalty(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'min_bookings' => 'required|integer|min:0',
            'max_bookings' => 'nullable|integer|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'benefits' => 'required|string',
            'is_active' => 'boolean',
        ]);
        $this->loyaltyService->create($validated);
        return redirect()->route('admin.growth.loyalty')->with('success', 'Loyalty tier created successfully.');
    }

    public function editLoyalty($id)
    {
        $tier = $this->loyaltyService->findById($id);
        return view('admin.growth.loyalty.edit', compact('tier'));
    }

    public function updateLoyalty(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'min_bookings' => 'required|integer|min:0',
            'max_bookings' => 'nullable|integer|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'benefits' => 'required|string',
            'is_active' => 'boolean',
        ]);
        $this->loyaltyService->update($id, $validated);
        return redirect()->route('admin.growth.loyalty')->with('success', 'Loyalty tier updated successfully.');
    }

    public function destroyLoyalty($id)
    {
        $this->loyaltyService->delete($id);
        return redirect()->route('admin.growth.loyalty')->with('success', 'Loyalty tier deleted successfully.');
    }

    // ==================== REFERRAL PROGRAM ====================
    public function referrals()
    {
        $stats = $this->referralService->getStats();
        $referrals = $this->referralService->getAll();
        return view('admin.growth.referrals.index', compact('stats', 'referrals'));
    }

    public function approveReferralPayout($id)
    {
        $this->referralService->approvePayout($id);
        return back()->with('success', 'Referral payout approved and marked as paid.');
    }
}
