<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $planId = $this->route('plan')?->id ?? $this->route('id');

        return [
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:140|unique:subscription_plans,slug,' . ($planId ?? 'NULL'),
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:trial,monthly,quarterly,yearly,lifetime',
            'duration_days' => 'required|integer|min:1|max:36500',
            'trial_days' => 'nullable|integer|min:0|max:90',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'max_products' => 'nullable|integer|min:1',
            'max_leads_per_month' => 'nullable|integer|min:1',
            'max_featured_products' => 'nullable|integer|min:0',
            'features_text' => 'nullable|string',
            'limitations_text' => 'nullable|string',
            'badge_color' => 'nullable|in:gray,blue,purple,amber,emerald,red',
            'razorpay_plan_id' => 'nullable|string|max:100',
            'is_popular' => 'nullable|boolean',
            'status' => 'required|in:active,suspended,draft',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}
