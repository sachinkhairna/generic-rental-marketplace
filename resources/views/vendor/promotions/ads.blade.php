@extends('layouts.vendor')

@section('title', 'Ad Packages')
@section('header_title', 'Advertisement Packages')
@section('header_subtitle', 'Choose an admin-configured package to boost your visibility.')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <a href="{{ route('vendor.promotions.index') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                ← Back to Overview
            </a>
            @if (isset($planState))
                <span class="text-xs font-semibold px-3 py-1.5 rounded-lg {{ $planState['is_suspended'] ? 'bg-red-100 text-red-800' : 'bg-blue-50 text-blue-800' }}">
                    Plan: {{ $planState['plan_name'] }} ({{ ucfirst(str_replace('_', ' ', $planState['status'])) }}) • {{ $planState['max_featured_products'] }} Featured Slots
                </span>
            @endif
        </div>

        @if (isset($planState) && $planState['is_suspended'])
            <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg text-sm text-red-800">
                Your subscription is currently suspended. Purchasing new advertisement packages is disabled until your account plan is reactivated.
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($packages as $package)
                @php
                    $slotsUsed = $package->activeSlotsCount();
                    $hasSlot = $package->hasAvailableSlot();
                @endphp
                <div class="card flex flex-col hover:shadow-xl transition border-t-4 border-blue-500">
                    <div class="text-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">{{ $package->name }}</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">₹{{ number_format($package->price) }}</p>
                        <p class="text-xs text-gray-500">for {{ $package->duration_days }} Days (+18% GST)</p>
                        <div class="mt-2 flex flex-wrap justify-center gap-1">
                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $package->requires_admin_approval ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                {{ $package->requires_admin_approval ? 'Admin Review' : 'Instant Live' }}
                            </span>
                            @if (!is_null($package->max_concurrent_slots))
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $hasSlot ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                    {{ max(0, $package->max_concurrent_slots - $slotsUsed) }}/{{ $package->max_concurrent_slots }} slots free
                                </span>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 text-center mb-6 flex-1">{{ $package->description }}</p>
                    @if (isset($planState) && $planState['is_suspended'])
                        <button disabled class="w-full btn-secondary opacity-50 cursor-not-allowed text-center">Plan Suspended</button>
                    @elseif (!$hasSlot)
                        <button disabled class="w-full btn-secondary opacity-50 cursor-not-allowed text-center">Slots Full</button>
                    @else
                        <a href="{{ route('vendor.promotions.purchase', $package->slug) }}"
                            class="w-full btn-primary text-center inline-block">
                            Purchase Now
                        </a>
                    @endif
                </div>
            @empty
                <div class="col-span-full card text-center py-10 text-gray-500">
                    No active advertisement packages available.
                </div>
            @endforelse
        </div>

        <div class="card">
            <h3 class="text-lg font-bold text-gray-900 mb-4">My Ad History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ends On</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total Paid</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($myAds as $ad)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ad->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad->type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ad->end_date?->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">₹{{ number_format($ad->total_amount ?: $ad->amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $ad->status === 'active' ? 'bg-green-100 text-green-800' : ($ad->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($ad->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst($ad->status) }}
                                    </span>
                                    @if ($ad->status === 'rejected' && $ad->rejection_reason)
                                        <p class="text-[11px] text-red-600 mt-1">{{ $ad->rejection_reason }}</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">You have not purchased any ads yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
