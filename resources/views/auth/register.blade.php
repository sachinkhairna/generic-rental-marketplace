@extends('layouts.auth')

@section('title', 'Register')
@section('auth_max_width', 'max-w-2xl')

@section('content')
    @php
        $initialRole = old('role', $defaultRole ?? 'customer');
        $defaultPlanId = old('selected_plan_id', $preselectedPlanId ?? null);
        if (!$defaultPlanId && isset($plans) && $plans->count() > 0) {
            $trial = $plans->first(fn ($p) => $p->isTrialPlan());
            $defaultPlanId = ($trial ?? $plans->first())->id;
        }
    @endphp

    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-lg border border-gray-100">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Create Account') }}</h2>
        <p class="text-gray-500 mb-6">{{ __('Join our marketplace today.') }}</p>

        @if ($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg text-sm text-red-700">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Role Selection -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="customer" class="peer sr-only"
                        {{ $initialRole === 'customer' ? 'checked' : '' }} onchange="toggleVendorPlans(false)">
                    <div
                        class="p-4 rounded-lg border-2 border-gray-200 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition text-center">
                        <p class="font-semibold text-gray-900">{{ __('Customer') }}</p>
                        <p class="text-xs text-gray-500">{{ __('I want to rent') }}</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="vendor" class="peer sr-only"
                        {{ $initialRole === 'vendor' ? 'checked' : '' }} onchange="toggleVendorPlans(true)">
                    <div
                        class="p-4 rounded-lg border-2 border-gray-200 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition text-center">
                        <p class="font-semibold text-gray-900">{{ __('Become a Seller') }}</p>
                        <p class="text-xs text-gray-500">{{ __('I want to sell/rent out') }}</p>
                    </div>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Full Name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Address') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Password') }}</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Confirm Password') }}</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                </div>
            </div>

            {{-- Vendor Payout Bank Details --}}
            <div id="vendorBankSection" class="{{ $initialRole === 'vendor' ? '' : 'hidden' }} pt-4 border-t border-gray-100 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Bank Details for Rental Payouts</h3>
                        <p class="text-xs text-gray-500">Required for seller verification and settling booking earnings to your account.</p>
                    </div>
                    <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-blue-50 text-blue-700">
                        Seller KYC
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name <span class="text-red-500">*</span></label>
                        <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder') }}"
                            data-vendor-required="1" {{ $initialRole === 'vendor' ? 'required' : 'disabled' }}
                            placeholder="e.g., Rajwadi Decorators Pvt Ltd"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name <span class="text-red-500">*</span></label>
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}"
                            data-vendor-required="1" {{ $initialRole === 'vendor' ? 'required' : 'disabled' }}
                            placeholder="e.g., HDFC Bank"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Account Number <span class="text-red-500">*</span></label>
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}"
                            data-vendor-required="1" {{ $initialRole === 'vendor' ? 'required' : 'disabled' }}
                            inputmode="numeric" minlength="9" maxlength="18" placeholder="9 to 18 digits"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code <span class="text-red-500">*</span></label>
                        <input type="text" name="bank_ifsc_code" value="{{ old('bank_ifsc_code') }}"
                            data-vendor-required="1" {{ $initialRole === 'vendor' ? 'required' : 'disabled' }}
                            maxlength="11" placeholder="e.g., HDFC0001234"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 uppercase focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name (Optional)</label>
                        <input type="text" name="bank_branch_name" value="{{ old('bank_branch_name') }}"
                            {{ $initialRole === 'vendor' ? '' : 'disabled' }}
                            placeholder="e.g., Vesu, Surat"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID (Optional)</label>
                        <input type="text" name="upi_id" value="{{ old('upi_id') }}"
                            {{ $initialRole === 'vendor' ? '' : 'disabled' }}
                            placeholder="e.g., business@okhdfcbank"
                            class="vendor-bank-input w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-gray-800">Shop GPS Coordinates (Optional — for Nearby Search)</p>
                        <p id="regGpsStatus" class="text-[11px] text-gray-500">Captured free via Browser GPS (no Google Maps needed).</p>
                    </div>
                    <button type="button" onclick="detectVendorSignupLocation()"
                        class="px-3.5 py-2 rounded-lg bg-[#E6F7F7] hover:bg-[#00898F] text-[#00898F] hover:text-white text-xs font-bold transition shrink-0">
                        Use Current Shop Location
                    </button>
                    <input type="hidden" name="latitude" id="regLatInput" value="{{ old('latitude') }}" class="vendor-bank-input" {{ $initialRole === 'vendor' ? '' : 'disabled' }}>
                    <input type="hidden" name="longitude" id="regLngInput" value="{{ old('longitude') }}" class="vendor-bank-input" {{ $initialRole === 'vendor' ? '' : 'disabled' }}>
                </div>
            </div>

            {{-- Vendor Subscription Plans Showcase --}}
            @if (isset($plans) && $plans->count() > 0)
                <div id="vendorPlansSection" class="{{ $initialRole === 'vendor' ? '' : 'hidden' }} pt-3 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Choose Your Starting Seller Plan</h3>
                            <p class="text-xs text-gray-500">Your selected plan activates after admin approval (paid plans complete payment after approval).</p>
                        </div>
                        <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-emerald-100 text-emerald-800">
                            3-Day Trial Available
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-72 overflow-y-auto pr-1">
                        @foreach ($plans as $plan)
                            <label class="cursor-pointer block">
                                <input type="radio" name="selected_plan_id" value="{{ $plan->id }}" class="peer sr-only"
                                    {{ (string) $defaultPlanId === (string) $plan->id ? 'checked' : '' }}>
                                <div class="p-3.5 rounded-xl border-2 border-gray-200 peer-checked:border-primary-600 peer-checked:bg-primary-50/70 hover:border-gray-300 transition h-full flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-sm text-gray-900">{{ $plan->name }}</span>
                                            @if ($plan->isTrialPlan())
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-800">FREE TRIAL</span>
                                            @elseif ($plan->is_popular)
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-purple-100 text-purple-800">POPULAR</span>
                                            @endif
                                        </div>
                                        <p class="text-lg font-extrabold text-primary-700 mt-1">
                                            {{ (float) $plan->price == 0 ? '₹0' : '₹' . number_format($plan->price) }}
                                            <span class="text-xs font-normal text-gray-500">/{{ $plan->period_label }}</span>
                                        </p>
                                        <p class="text-xs font-bold text-emerald-700 mt-1">
                                            You keep {{ $plan->seller_keep_percent }}%
                                        </p>
                                        <p class="text-[11px] text-gray-600 mt-0.5">
                                            {{ $plan->max_products ?? 'Unlimited' }} products •
                                            {{ $plan->max_leads_per_month ?? 'Unlimited' }} leads/mo
                                        </p>
                                    </div>
                                    @php
                                        $displayFeatures = collect($plan->features ?? [])
                                            ->reject(fn ($f) => str_contains(strtolower((string) $f), 'commission'))
                                            ->take(2);
                                    @endphp
                                    @if ($displayFeatures->isNotEmpty())
                                        <ul class="mt-2 pt-2 border-t border-gray-200/70 space-y-0.5 text-[11px] text-gray-600">
                                            @foreach ($displayFeatures as $feat)
                                                <li>✓ {{ $feat }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <button type="submit"
                class="w-full bg-primary-600 text-white py-3 rounded-lg font-semibold hover:bg-primary-700 transition shadow-md hover:shadow-lg">
                {{ __('Create Account') }}
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:text-primary-700">{{ __('Sign In') }}</a>
        </p>
    </div>

    <script>
        function toggleVendorPlans(isVendor) {
            const plansSection = document.getElementById('vendorPlansSection');
            if (plansSection) {
                plansSection.classList.toggle('hidden', !isVendor);
            }

            const bankSection = document.getElementById('vendorBankSection');
            if (bankSection) {
                bankSection.classList.toggle('hidden', !isVendor);
                bankSection.querySelectorAll('.vendor-bank-input').forEach((input) => {
                    input.disabled = !isVendor;
                    if (input.dataset.vendorRequired === '1') {
                        input.required = isVendor;
                    }
                });
            }
        }

        function detectVendorSignupLocation() {
            const statusEl = document.getElementById('regGpsStatus');
            if (!navigator.geolocation) {
                if (statusEl) statusEl.textContent = 'Browser Geolocation is not supported in this browser.';
                return;
            }
            if (statusEl) statusEl.textContent = 'Detecting shop GPS coordinates...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('regLatInput').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('regLngInput').value = pos.coords.longitude.toFixed(6);
                    if (statusEl) statusEl.textContent = `Detected: ${pos.coords.latitude.toFixed(4)}, ${pos.coords.longitude.toFixed(4)}`;
                },
                (err) => {
                    if (statusEl) statusEl.textContent = 'Location permission denied or unavailable (' + err.message + ').';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    </script>
@endsection
