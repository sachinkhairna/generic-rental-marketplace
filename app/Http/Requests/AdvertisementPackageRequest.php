<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdvertisementPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $packageId = $this->route('package')?->id ?? $this->route('id');

        return [
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:140|unique:advertisement_packages,slug,' . ($packageId ?? 'NULL'),
            'ad_type' => 'required|in:Featured Product,Category Banner,Homepage Banner,Featured Vendor,Search Promotion',
            'icon' => 'nullable|string|max:20',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1|max:365',
            'max_concurrent_slots' => 'nullable|integer|min:1',
            'requires_admin_approval' => 'nullable|boolean',
            'features_text' => 'nullable|string',
            'status' => 'required|in:active,suspended',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}
