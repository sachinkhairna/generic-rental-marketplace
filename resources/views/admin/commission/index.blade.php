@extends('layouts.admin')

@section('title', 'Commission & Overrides')
@section('header_title', 'Commission Settings & Special Overrides')

@section('content')
    <div class="space-y-6">

        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Precedence Explainer Banner --}}
        <div class="card bg-slate-900 text-white border-0">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Commission Resolution Priority Order</span>
                    <h2 class="text-lg font-bold mt-1">1. Emergency Override → 2. Big Vendor Custom Deal → 3. Festival Offer → 4. Subscription Plan → 5. Inactive Plan Fallback</h2>
                    <p class="text-xs text-slate-300 mt-1">
                        Every vendor dashboard and customer checkout resolves the live rate automatically using this priority chain.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0 text-xs font-bold">
                    <span class="px-3 py-1.5 rounded-full {{ $settings->isEmergencyOverrideActiveNow() ? 'bg-red-500 text-white' : 'bg-white/10 text-slate-300' }}">
                        Emergency: {{ $settings->isEmergencyOverrideActiveNow() ? $settings->emergency_commission_rate . '% ON' : 'OFF' }}
                    </span>
                    <span class="px-3 py-1.5 rounded-full {{ $settings->isFestivalOfferActiveNow() ? 'bg-amber-400 text-slate-950' : 'bg-white/10 text-slate-300' }}">
                        Festival: {{ $settings->isFestivalOfferActiveNow() ? $settings->festival_commission_rate . '% ON' : 'OFF' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- 1. EMERGENCY COMMISSION OVERRIDE (SUDDEN GLOBAL CHANGE) --}}
            <div class="card border-t-4 border-red-600">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700 uppercase">Priority 1 • Instant Switch</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">Emergency Commission Override</h3>
                        <p class="text-xs text-gray-500">अचानक commission बदलायचे असल्यास सर्व vendors साठी तात्काळ rate override करा.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $settings->emergency_override_enabled ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $settings->emergency_override_enabled ? 'ACTIVE NOW' : 'Inactive' }}
                    </span>
                </div>

                <form action="{{ route('admin.commission.emergency') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-red-50 border border-red-200">
                        <input type="checkbox" id="emergency_override_enabled" name="emergency_override_enabled" value="1"
                            {{ old('emergency_override_enabled', $settings->emergency_override_enabled) ? 'checked' : '' }}
                            class="h-4 w-4 text-red-600 border-gray-300 rounded">
                        <label for="emergency_override_enabled" class="text-sm font-semibold text-red-900">
                            Enable Emergency Global Commission Override (Overrides all plans &amp; offers)
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Emergency Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="emergency_commission_rate"
                                value="{{ old('emergency_commission_rate', $settings->emergency_commission_rate ?? 8) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Emergency Reason / Audit Note</label>
                            <input type="text" name="emergency_reason"
                                value="{{ old('emergency_reason', $settings->emergency_reason) }}"
                                placeholder="e.g., Peak weekend traffic support rate"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>

                    @if ($settings->emergency_activated_at)
                        <p class="text-xs text-gray-500">Activated at {{ $settings->emergency_activated_at->format('d M Y, h:i A') }}</p>
                    @endif

                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-bold transition">
                            Save Emergency Override
                        </button>
                    </div>
                </form>
            </div>

            {{-- 2. FESTIVAL OFFER COMMISSION OVERRIDE (DIWALI 5% ETC.) --}}
            <div class="card border-t-4 border-amber-500">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 uppercase">Priority 3 • Seasonal Offer</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">Festival Commission Offer</h3>
                        <p class="text-xs text-gray-500">दिवाळी किंवा सणासुदीच्या काळात सर्व vendors ना विशेष 5% सारखा कमी commission द्या.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $settings->isFestivalOfferActiveNow() ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $settings->isFestivalOfferActiveNow() ? 'LIVE NOW' : 'Inactive' }}
                    </span>
                </div>

                <form action="{{ route('admin.commission.festival') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-amber-50 border border-amber-200">
                        <input type="checkbox" id="festival_offer_enabled" name="festival_offer_enabled" value="1"
                            {{ old('festival_offer_enabled', $settings->festival_offer_enabled) ? 'checked' : '' }}
                            class="h-4 w-4 text-amber-600 border-gray-300 rounded">
                        <label for="festival_offer_enabled" class="text-sm font-semibold text-amber-900">
                            Enable Festival Commission Offer Across All Vendors
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Festival Name</label>
                            <input type="text" name="festival_offer_name" id="festNameInput"
                                value="{{ old('festival_offer_name', $settings->festival_offer_name ?? 'Diwali Festival Offer') }}"
                                placeholder="e.g., Diwali 5% Commission"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Festival Commission (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="festival_commission_rate" id="festRateInput"
                                value="{{ old('festival_commission_rate', $settings->festival_commission_rate ?? 5) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Start Date &amp; Time (Optional)</label>
                            <input type="datetime-local" name="festival_starts_at"
                                value="{{ old('festival_starts_at', $settings->festival_starts_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">End Date &amp; Time (Optional)</label>
                            <input type="datetime-local" name="festival_ends_at"
                                value="{{ old('festival_ends_at', $settings->festival_ends_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <label class="inline-flex items-center gap-2 text-xs text-gray-700">
                            <input type="checkbox" name="festival_override_custom_vendors" value="1"
                                {{ old('festival_override_custom_vendors', $settings->festival_override_custom_vendors) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-amber-600">
                            Also override Big Vendor Custom Deals during this festival
                        </label>

                        <button type="button" onclick="applyDiwaliPreset()" class="text-xs font-bold text-amber-700 hover:underline">
                            Quick Fill: Diwali 5%
                        </button>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-bold transition">
                            Save Festival Offer
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- 3. DEFAULT & INACTIVE SUBSCRIPTION PLATFORM COMMISSION SETTINGS --}}
        <div class="card border-t-4 border-blue-600">
            <div class="mb-4">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 uppercase">Priority 5 • No Active Subscription</span>
                <h3 class="text-lg font-bold text-gray-900 mt-1">Default &amp; Inactive-Subscription Commission Settings</h3>
                <p class="text-xs text-gray-500">When a seller has no active subscription (expired, free, suspended, or pending payment), apply this commission % and/or fixed platform charge.</p>
            </div>

            <form action="{{ route('admin.commission.defaults') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Inactive / No-Plan Seller Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="inactive_sub_commission_rate"
                            value="{{ old('inactive_sub_commission_rate', $settings->inactive_sub_commission_rate) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Inactive Seller Flat Platform Charge (₹ / Booking)</label>
                        <input type="number" step="0.01" min="0" max="50000" name="inactive_sub_flat_fee"
                            value="{{ old('inactive_sub_flat_fee', $settings->inactive_sub_flat_fee) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Customer Checkout Platform Fee (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="default_buyer_fee_rate"
                            value="{{ old('default_buyer_fee_rate', $settings->default_buyer_fee_rate) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <label class="inline-flex items-center gap-2 text-xs text-gray-700">
                        <input type="checkbox" name="apply_seller_commission_at_checkout" value="1"
                            {{ old('apply_seller_commission_at_checkout', $settings->apply_seller_commission_at_checkout) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600">
                        Deduct resolved plan / inactive-subscription commission directly from customer checkout vendor payout (special overrides always apply automatically)
                    </label>

                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold transition shrink-0">
                        Save Default Settings
                    </button>
                </div>
            </form>
        </div>

        {{-- 4. BIG VENDOR CUSTOM COMMISSION DEALS --}}
        <div class="card border-t-4 border-purple-700">
            <div class="mb-5">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 text-purple-800 uppercase">Priority 2 • Custom Deal</span>
                <h3 class="text-lg font-bold text-gray-900 mt-1">Big Vendor Custom Commission Deals</h3>
                <p class="text-xs text-gray-500">मोठ्या vendors साठी special negotiated rate (उदा. 3%) सेट करा.</p>
            </div>

            <form action="{{ route('admin.commission.vendor.store') }}" method="POST" class="space-y-4 pb-6 border-b border-gray-200">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-4 relative">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Select Vendor *</label>
                        <select name="vendor_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">Choose a vendor...</option>
                            @foreach ($allVendors as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->name }} ({{ $v->email }}) — {{ $v->activeSubscription?->plan?->name ?? 'Free/Inactive' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Custom Rate (%) *</label>
                        <input type="number" step="0.01" min="0" max="100" name="custom_commission_rate" value="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deal Note / Agreement</label>
                        <input type="text" name="custom_commission_note" placeholder="e.g., Big Vendor 3% Annual Deal"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Expires At (Optional)</label>
                        <input type="datetime-local" name="custom_commission_expires_at"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-purple-700 hover:bg-purple-800 text-white rounded-lg text-xs font-bold transition">
                        Assign Custom Rate
                    </button>
                </div>
            </form>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Custom Rate</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Effective Live Rate</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deal Note &amp; Expiry</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($customDealVendors as $cv)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-gray-900">{{ $cv->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $cv->email }} • {{ $cv->city?->name ?? 'City N/A' }}</p>
                                </td>
                                <td class="px-4 py-3 font-bold text-purple-700">
                                    {{ $cv->custom_commission_rate }}%
                                    <span class="block text-[11px] font-normal text-gray-500">Keep {{ 100 - (float) $cv->custom_commission_rate }}%</span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-800">
                                        {{ $cv->resolved_commission['commission_rate'] }}% ({{ ucfirst(str_replace('_', ' ', $cv->resolved_commission['source'])) }})
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    <p>{{ $cv->custom_commission_note ?: 'Custom negotiated deal' }}</p>
                                    <p class="text-gray-400">
                                        {{ $cv->custom_commission_expires_at ? 'Until ' . $cv->custom_commission_expires_at->format('d M Y H:i') : 'No expiry' }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.commission.vendor.destroy', $cv->id) }}" method="POST"
                                        onsubmit="return confirm('Reset {{ addslashes($cv->name) }} back to normal plan commission?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold">
                                            Remove Override
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-xs">
                                    No vendors currently have a custom commission override.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function applyDiwaliPreset() {
            document.getElementById('festNameInput').value = 'Diwali Festival Offer';
            document.getElementById('festRateInput').value = '5';
            document.getElementById('festival_offer_enabled').checked = true;
        }
    </script>
@endsection
