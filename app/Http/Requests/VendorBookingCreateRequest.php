<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;

class VendorBookingCreateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_id' => 'required|exists:users,id',
            'product_id' => [
                'required',
                'exists:products,id',
                function ($attribute, $value, $fail) {
                    $product = Product::find($value);
                    if (!$product || $product->vendor_id !== auth()->id()) {
                        $fail('You can only create bookings for your own products.');
                    }
                }
            ],
            'rental_type' => 'required|in:hourly,daily,weekly,monthly,event_based',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quantity' => 'required|integer|min:1',
            'price_per_unit' => 'required|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0',
            'delivery_charge' => 'nullable|numeric|min:0',
            'platform_fee' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,refunded,partial',
            'payment_method' => 'nullable|string|max:50',
            'delivery_address' => 'required|string|max:500',
            'delivery_latitude' => 'nullable|numeric',
            'delivery_longitude' => 'nullable|numeric',
            'scheduled_time' => 'nullable|date',
            'delivery_notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'product_id.exists' => 'The selected product is invalid.',
            'start_date.after_or_equal' => 'Start date must be today or in the future.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
        ];
    }
}
