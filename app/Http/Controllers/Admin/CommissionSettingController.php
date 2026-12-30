<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use App\Models\User;
use App\Services\CommissionResolverService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommissionSettingController extends Controller
{
    public function index(CommissionResolverService $resolver)
    {
        $settings = PlatformSetting::current();

        $allVendors = User::where('role', 'vendor')
            ->with(['activeSubscription.plan:id,name,slug,commission_rate', 'city:id,name'])
            ->orderBy('name')
            ->get();

        $customDealVendors = User::where('role', 'vendor')
            ->whereNotNull('custom_commission_rate')
            ->with(['activeSubscription.plan:id,name,commission_rate', 'city:id,name'])
            ->orderBy('custom_commission_rate')
            ->get()
            ->map(function (User $vendor) use ($resolver) {
                $vendor->resolved_commission = $resolver->resolveForVendor($vendor);
                return $vendor;
            });

        return view('admin.commission.index', compact('settings', 'allVendors', 'customDealVendors'));
    }

    /**
     * Save global fallback rates when a vendor's subscription is inactive/expired/suspended.
     */
    public function updateDefaults(Request $request)
    {
        $validated = $request->validate([
            'default_buyer_fee_rate' => 'required|numeric|min:0|max:100',
            'inactive_sub_commission_rate' => 'required|numeric|min:0|max:100',
            'inactive_sub_flat_fee' => 'required|numeric|min:0|max:50000',
        ]);

        $settings = PlatformSetting::current();
        $settings->update([
            'default_buyer_fee_rate' => $validated['default_buyer_fee_rate'],
            'inactive_sub_commission_rate' => $validated['inactive_sub_commission_rate'],
            'inactive_sub_flat_fee' => $validated['inactive_sub_flat_fee'],
            'apply_seller_commission_at_checkout' => $request->boolean('apply_seller_commission_at_checkout'),
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Default & inactive-subscription commission settings updated.');
    }

    /**
     * Manage Festival Offer global commission override (e.g., Diwali 5% for all sellers).
     */
    public function updateFestivalOverride(Request $request)
    {
        $enabled = $request->boolean('festival_offer_enabled');

        $validated = $request->validate([
            'festival_offer_name' => ($enabled ? 'required' : 'nullable') . '|string|max:120',
            'festival_commission_rate' => ($enabled ? 'required' : 'nullable') . '|numeric|min:0|max:100',
            'festival_starts_at' => 'nullable|date',
            'festival_ends_at' => 'nullable|date|after_or_equal:festival_starts_at',
        ]);

        $settings = PlatformSetting::current();
        $settings->update([
            'festival_offer_enabled' => $enabled,
            'festival_offer_name' => $validated['festival_offer_name'] ?? $settings->festival_offer_name,
            'festival_commission_rate' => $validated['festival_commission_rate'] ?? $settings->festival_commission_rate,
            'festival_starts_at' => $validated['festival_starts_at'] ?? null,
            'festival_ends_at' => $validated['festival_ends_at'] ?? null,
            'festival_override_custom_vendors' => $request->boolean('festival_override_custom_vendors'),
            'updated_by' => Auth::id(),
        ]);

        $msg = $enabled
            ? "Festival Offer active ({$settings->festival_offer_name}: {$settings->festival_commission_rate}% commission)."
            : 'Festival Offer commission override disabled.';

        return back()->with('success', $msg);
    }

    /**
     * Manage Emergency instant global commission override.
     */
    public function updateEmergencyOverride(Request $request)
    {
        $enabled = $request->boolean('emergency_override_enabled');

        $validated = $request->validate([
            'emergency_commission_rate' => ($enabled ? 'required' : 'nullable') . '|numeric|min:0|max:100',
            'emergency_reason' => ($enabled ? 'required' : 'nullable') . '|string|max:255',
        ]);

        $settings = PlatformSetting::current();
        $settings->update([
            'emergency_override_enabled' => $enabled,
            'emergency_commission_rate' => $enabled ? $validated['emergency_commission_rate'] : $settings->emergency_commission_rate,
            'emergency_reason' => $enabled ? $validated['emergency_reason'] : null,
            'emergency_activated_at' => $enabled ? now() : null,
            'updated_by' => Auth::id(),
        ]);

        $msg = $enabled
            ? "Emergency Commission Override enabled globally at {$settings->emergency_commission_rate}%!"
            : 'Emergency Commission Override cleared — normal rates restored.';

        return back()->with('success', $msg);
    }

    /**
     * Assign or update a Big Vendor Custom Commission Deal (e.g., 3%).
     */
    public function storeVendorOverride(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:users,id',
            'custom_commission_rate' => 'required|numeric|min:0|max:100',
            'custom_commission_note' => 'nullable|string|max:255',
            'custom_commission_expires_at' => 'nullable|date',
        ]);

        $vendor = User::where('role', 'vendor')->findOrFail($validated['vendor_id']);
        $vendor->update([
            'custom_commission_rate' => $validated['custom_commission_rate'],
            'custom_commission_note' => $validated['custom_commission_note'] ?? null,
            'custom_commission_expires_at' => $validated['custom_commission_expires_at'] ?? null,
        ]);

        return back()->with('success', "Custom commission ({$validated['custom_commission_rate']}%) saved for {$vendor->name}.");
    }

    /**
     * Remove a Big Vendor Custom Commission Deal and revert to regular rules.
     */
    public function destroyVendorOverride(int $vendorId)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($vendorId);
        $vendor->update([
            'custom_commission_rate' => null,
            'custom_commission_note' => null,
            'custom_commission_expires_at' => null,
        ]);

        return back()->with('success', "Custom commission override removed for {$vendor->name}.");
    }
}
