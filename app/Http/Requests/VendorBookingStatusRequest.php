<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorBookingStatusRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'status' => 'required|in:confirmed,rejected,active,completed,cancelled',
            'vendor_notes' => 'nullable|string|max:500',
        ];

        // Only require rejection_reason for rejected/cancelled statuses
        if (in_array($this->input('status'), ['rejected', 'cancelled'])) {
            $rules['rejection_reason'] = 'required|string|min:10|max:500';
        } else {
            $rules['rejection_reason'] = 'nullable|string|max:500';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'status.required' => 'Please select a valid status.',
            'status.in' => 'Invalid status transition.',
            'rejection_reason.required' => 'You must provide a reason when rejecting or cancelling a booking.',
            'rejection_reason.min' => 'The rejection reason must be at least 10 characters.',
        ];
    }
}
