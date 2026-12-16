<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Auth is handled by middleware
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:Festival,Seasonal,Flash Sale,Weekend Offer',
            'discount_type' => 'required|in:Percentage,Fixed Amount,Free Delivery',
            'discount_value' => 'required_if:discount_type,Percentage,Fixed Amount|nullable|numeric|min:0',
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'target_cities' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:draft,scheduled,active,completed,cancelled',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Campaign name is required.',
            'name.max' => 'Campaign name cannot exceed 255 characters.',
            'type.required' => 'Please select a campaign type.',
            'type.in' => 'Invalid campaign type selected.',
            'discount_type.required' => 'Please select a discount type.',
            'discount_type.in' => 'Invalid discount type selected.',
            'discount_value.required_if' => 'Discount value is required when discount type is Percentage or Fixed Amount.',
            'discount_value.numeric' => 'Discount value must be a valid number.',
            'discount_value.min' => 'Discount value cannot be negative.',
            'start_date.required' => 'Start date is required.',
            'start_date.before_or_equal' => 'Start date must be before or equal to the end date.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be after or equal to the start date.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'status.required' => 'Campaign status is required.',
            'status.in' => 'Invalid status selected.',
            'banner_image.image' => 'The banner must be a valid image file.',
            'banner_image.mimes' => 'The banner must be a file of type: jpeg, png, jpg, or webp.',
            'banner_image.max' => 'The banner image may not be greater than 2MB.',
        ];
    }
}
