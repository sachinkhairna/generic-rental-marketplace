<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionManagementController extends Controller
{
    public function __construct(protected SubscriptionService $subscriptionService)
    {
    }

    public function index(Request $request)
    {
        $query = VendorSubscription::with(['vendor:id,name,email,phone,has_used_trial', 'plan:id,name,slug,price,billing_cycle'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('vendor', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $subscriptions = $query->paginate(15)->withQueryString();
        $plans = SubscriptionPlan::ordered()->get();
        $vendors = User::where('role', 'vendor')->orderBy('name')->get(['id', 'name', 'email', 'has_used_trial']);

        $stats = [
            'active' => VendorSubscription::where('status', 'active')->count(),
            'trialing' => VendorSubscription::where('status', 'trialing')->count(),
            'suspended' => VendorSubscription::where('status', 'suspended')->count(),
            'expired' => VendorSubscription::where('status', 'expired')->count(),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'plans', 'vendors', 'stats'));
    }

    public function assignPlan(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'custom_days' => 'nullable|integer|min:1|max:3650',
        ]);

        $vendor = User::where('role', 'vendor')->findOrFail($validated['vendor_id']);
        $plan = SubscriptionPlan::findOrFail($validated['plan_id']);

        $this->subscriptionService->activatePlan(
            $vendor,
            $plan,
            null,
            $validated['custom_days'] ?? null
        );

        return back()->with('success', "Assigned \"{$plan->name}\" to {$vendor->name}.");
    }

    public function extend(Request $request, VendorSubscription $subscription)
    {
        $validated = $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $this->subscriptionService->extendDays($subscription, (int) $validated['days']);

        return back()->with('success', "Extended subscription by {$validated['days']} day(s).");
    }

    public function toggleStatus(Request $request, VendorSubscription $subscription)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $updated = $this->subscriptionService->toggleSubscriptionStatus($subscription, $request->input('reason'));
        $label = $updated->status === 'suspended' ? 'suspended' : 'activated';

        return back()->with('success', "Vendor subscription has been {$label}.");
    }

    public function transactions(Request $request)
    {
        $query = PaymentTransaction::with(['user:id,name,email', 'payable'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('razorpay_order_id', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        $stats = [
            'captured_total' => PaymentTransaction::where('status', 'captured')->sum('total_amount'),
            'captured_count' => PaymentTransaction::where('status', 'captured')->count(),
            'failed_count' => PaymentTransaction::where('status', 'failed')->count(),
            'pending_count' => PaymentTransaction::where('status', 'created')->count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'stats'));
    }
}
