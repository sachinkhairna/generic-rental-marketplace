<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $isUpdate = $this->routeIs('vendor.products.update');

        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'rental_type' => 'required|in:hourly,daily,weekly,monthly,event_based',
            'price_per_unit' => 'required|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0',
            'available_quantity' => 'required|integer|min:1',
            'description' => 'required|string',
            // Only require images on create, not on update
            'images' => $isUpdate ? 'nullable|array|max:5' : 'required|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // Max 5MB per image
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'string',
            'is_featured' => 'nullable|boolean',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Product name is required.',
            'category_id.required' => 'Please select a category.',
            'rental_type.required' => 'Please select a rental type.',
            'price_per_unit.required' => 'Price per unit is required.',
            'available_quantity.required' => 'Available quantity is required.',
            'available_quantity.min' => 'Quantity must be at least 1.',
            'description.required' => 'Product description is required.',
            'images.required' => 'At least one product image is required.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.image' => 'Each file must be an image.',
            'images.*.mimes' => 'Images must be of type: jpeg, png, jpg, webp.',
            'images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }
}
