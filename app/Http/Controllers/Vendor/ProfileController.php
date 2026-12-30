<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('vendor.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        if ($request->filled('bank_ifsc_code')) {
            $request->merge(['bank_ifsc_code' => strtoupper(trim((string) $request->input('bank_ifsc_code')))]);
        }
        if ($request->filled('bank_account_number')) {
            $request->merge(['bank_account_number' => preg_replace('/\s+/', '', (string) $request->input('bank_account_number'))]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'bank_account_holder' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:150',
            'bank_account_number' => ['nullable', 'digits_between:9,18'],
            'bank_ifsc_code' => ['nullable', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_branch_name' => 'nullable|string|max:150',
            'upi_id' => 'nullable|string|max:120',
        ], [
            'bank_account_number.digits_between' => 'Bank account number must be 9 to 18 digits.',
            'bank_ifsc_code.regex' => 'Enter a valid 11-character IFSC code (e.g., HDFC0001234).',
        ]);

        $user = Auth::user();
        $user->update($validated);

        return redirect()->route('vendor.profile.edit')->with('success', 'Profile and bank details updated successfully!');
    }
}
