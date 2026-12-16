<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorCustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $customerId = $this->route('customer');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($customerId ?? 'NULL'),
            'phone' => 'required|string|max:20',
             'state_id' => 'nullable|exists:states,id',
        'city_id' => 'nullable|exists:cities,id',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'password' => $customerId ? 'nullable|string|min:6' : 'required|string|min:6',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Customer name is required.',
            'email.required' => 'Email address is required.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
        ];
    }
}
