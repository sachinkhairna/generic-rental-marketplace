<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdvertisementPackageRequest;
use App\Http\Requests\SubscriptionPlanRequest;
use App\Models\AdvertisementPackage;
use App\Models\SubscriptionPlan;
use App\Models\VendorSubscription;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $subscriptionPlans = SubscriptionPlan::withCount([
            'subscriptions as active_subscribers_count' => fn ($q) => $q->whereIn('status', ['active', 'trialing']),
        ])->ordered()->get();

        $adPackages = AdvertisementPackage::withCount([
            'advertisements as active_ads_count' => fn ($q) => $q->where('status', 'active'),
        ])->ordered()->get();

        $stats = [
            'total_plans' => $subscriptionPlans->count() + $adPackages->count(),
            'active_plans' => $subscriptionPlans->where('status', 'active')->count() + $adPackages->where('status', 'active')->count(),
            'suspended_plans' => $subscriptionPlans->where('status', 'suspended')->count() + $adPackages->where('status', 'suspended')->count(),
            'active_subscribers' => VendorSubscription::whereIn('status', ['active', 'trialing'])->count(),
        ];

        return view('admin.plans.index', compact('subscriptionPlans', 'adPackages', 'stats'));
    }

    public function storeSubscriptionPlan(SubscriptionPlanRequest $request)
    {
        $data = $this->preparePlanPayload($request->validated(), $request);
        SubscriptionPlan::create($data);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Subscription plan created successfully.');
    }

    public function updateSubscriptionPlan(SubscriptionPlanRequest $request, SubscriptionPlan $plan)
    {
        $data = $this->preparePlanPayload($request->validated(), $request, $plan);
        $plan->update($data);

        return redirect()->route('admin.plans.index')
            ->with('success', "Subscription plan \"{$plan->name}\" updated successfully.");
    }

    public function toggleSubscriptionPlanStatus(SubscriptionPlan $plan)
    {
        $isSuspending = $plan->status === 'active';
        $plan->update([
            'status' => $isSuspending ? 'suspended' : 'active',
            'is_active' => !$isSuspending,
        ]);

        $label = $isSuspending ? 'suspended' : 'activated';
        return back()->with('success', "Plan \"{$plan->name}\" has been {$label}.");
    }

    public function destroySubscriptionPlan(SubscriptionPlan $plan)
    {
        $activeCount = $plan->subscriptions()->whereIn('status', ['active', 'trialing'])->count();
        if ($activeCount > 0) {
            return back()->with('error', "Cannot delete \"{$plan->name}\" while {$activeCount} vendor(s) are subscribed. Suspend it instead.");
        }

        $plan->delete();
        return back()->with('success', "Plan \"{$plan->name}\" deleted.");
    }

    public function storeAdPackage(AdvertisementPackageRequest $request)
    {
        $data = $this->prepareAdPackagePayload($request->validated(), $request);
        AdvertisementPackage::create($data);

        return redirect()->route('admin.plans.index', ['tab' => 'ads'])
            ->with('success', 'Advertisement package created successfully.');
    }

    public function updateAdPackage(AdvertisementPackageRequest $request, AdvertisementPackage $package)
    {
        $data = $this->prepareAdPackagePayload($request->validated(), $request, $package);
        $package->update($data);

        return redirect()->route('admin.plans.index', ['tab' => 'ads'])
            ->with('success', "Advertisement package \"{$package->name}\" updated successfully.");
    }

    public function toggleAdPackageStatus(AdvertisementPackage $package)
    {
        $isSuspending = $package->status === 'active';
        $package->update([
            'status' => $isSuspending ? 'suspended' : 'active',
            'is_active' => !$isSuspending,
        ]);

        $label = $isSuspending ? 'suspended' : 'activated';
        return redirect()->route('admin.plans.index', ['tab' => 'ads'])
            ->with('success', "Ad package \"{$package->name}\" has been {$label}.");
    }

    public function destroyAdPackage(AdvertisementPackage $package)
    {
        $package->delete();
        return redirect()->route('admin.plans.index', ['tab' => 'ads'])
            ->with('success', "Ad package \"{$package->name}\" deleted.");
    }

    private function preparePlanPayload(array $validated, SubscriptionPlanRequest $request, ?SubscriptionPlan $existing = null): array
    {
        $features = $this->linesToArray($validated['features_text'] ?? '');
        $limitations = $this->linesToArray($validated['limitations_text'] ?? '');

        unset($validated['features_text'], $validated['limitations_text']);

        $validated['slug'] = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : ($existing?->slug ?? Str::slug($validated['name']));
        $validated['trial_days'] = $validated['trial_days'] ?? 0;
        $validated['max_featured_products'] = $validated['max_featured_products'] ?? 0;
        $validated['features'] = $features;
        $validated['limitations'] = $limitations;
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $validated['status'] === 'active';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }

    private function prepareAdPackagePayload(array $validated, AdvertisementPackageRequest $request, ?AdvertisementPackage $existing = null): array
    {
        $features = $this->linesToArray($validated['features_text'] ?? '');
        unset($validated['features_text']);

        $validated['slug'] = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : ($existing?->slug ?? Str::slug($validated['name']));
        $validated['features'] = $features;
        $validated['requires_admin_approval'] = $request->boolean('requires_admin_approval');
        $validated['is_active'] = $validated['status'] === 'active';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }

    private function linesToArray(?string $text): array
    {
        if (empty($text)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
