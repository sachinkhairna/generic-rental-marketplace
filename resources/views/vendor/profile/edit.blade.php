@extends('layouts.vendor')

@section('title', 'Edit Profile')
@section('header_title', 'Business Profile')
@section('header_subtitle', 'Manage your business information and contact details.')

@section('content')
    <div class="max-w-3xl">
        <div class="card">
            <form action="{{ route('vendor.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Business / Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('name') border-red-500 @enderror">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-100 cursor-not-allowed">
                    <p class="mt-1 text-xs text-gray-500">Email cannot be changed from here.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('phone') border-red-500 @enderror" placeholder="+91 98765 43210">
                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4 border-t border-gray-200">
                    <h3 class="text-base font-bold text-gray-900 mb-1">Payout Bank Details</h3>
                    <p class="text-xs text-gray-500 mb-4">Keep your bank account information accurate for rental payout settlements.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name</label>
                            <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $user->bank_account_holder) }}"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('bank_account_holder') border-red-500 @enderror">
                            @error('bank_account_holder') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', $user->bank_name) }}"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('bank_name') border-red-500 @enderror">
                            @error('bank_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $user->bank_account_number) }}"
                                inputmode="numeric" minlength="9" maxlength="18"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('bank_account_number') border-red-500 @enderror">
                            @error('bank_account_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code</label>
                            <input type="text" name="bank_ifsc_code" value="{{ old('bank_ifsc_code', $user->bank_ifsc_code) }}"
                                maxlength="11"
                                class="block w-full px-4 py-2.5 text-gray-900 uppercase bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('bank_ifsc_code') border-red-500 @enderror">
                            @error('bank_ifsc_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                            <input type="text" name="bank_branch_name" value="{{ old('bank_branch_name', $user->bank_branch_name) }}"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID (Optional)</label>
                            <input type="text" name="upi_id" value="{{ old('upi_id', $user->upi_id) }}"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Shop GPS Location (Free Browser Geolocation)</h3>
                            <p class="text-xs text-gray-500">Customers near your location will see your rental products at the top.</p>
                        </div>
                        <button type="button" onclick="detectVendorShopLocation()"
                            class="px-4 py-2 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white text-xs font-bold transition shrink-0">
                            Use Current Location (GPS)
                        </button>
                    </div>
                    <p id="vendorGpsMsg" class="text-xs text-gray-500 mb-3"></p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                            <input type="text" name="latitude" id="vendorLatInput" value="{{ old('latitude', $user->latitude) }}"
                                placeholder="e.g., 21.1418"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('latitude') border-red-500 @enderror">
                            @error('latitude') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                            <input type="text" name="longitude" id="vendorLngInput" value="{{ old('longitude', $user->longitude) }}"
                                placeholder="e.g., 72.7709"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('longitude') border-red-500 @enderror">
                            @error('longitude') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('vendor.dashboard') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function detectVendorShopLocation() {
            const msg = document.getElementById('vendorGpsMsg');
            if (!navigator.geolocation) {
                msg.textContent = 'Browser Geolocation is not supported in this browser.';
                return;
            }
            msg.textContent = 'Fetching your GPS coordinates...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('vendorLatInput').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('vendorLngInput').value = pos.coords.longitude.toFixed(6);
                    msg.className = 'text-xs font-semibold text-green-700 mb-3';
                    msg.textContent = 'GPS detected! Click Save Changes to apply.';
                },
                (err) => {
                    msg.className = 'text-xs font-semibold text-red-600 mb-3';
                    msg.textContent = 'Unable to retrieve location: ' + err.message;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    </script>
@endsection
