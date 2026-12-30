@extends('layouts.vendor')

@section('title', 'Subscription & Plans')
@section('header_title', 'Subscription & Plans')
@section('header_subtitle', 'Upgrade your plan or start a 3-day free trial to grow your rental business.')

@section('content')
    <div class="space-y-6">

        {{-- Current Plan Status --}}
        @php
            $isSuspended = $currentPlan['is_suspended'] ?? false;
            $isPendingPay = ($currentPlan['status'] ?? '') === 'pending_payment';
            $isPlanSuspended = ($currentPlan['status'] ?? '') === 'plan_suspended';
            $bannerClasses = $isSuspended
                ? 'from-red-50 to-rose-50 border-red-500'
                : ($isPendingPay || $isPlanSuspended ? 'from-amber-50 to-orange-50 border-amber-500' : 'from-amber-50 to-orange-50 border-amber-400');
        @endphp
        <div class="card bg-gradient-to-r {{ $bannerClasses }} border-l-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start space-x-4">
                    <div class="p-3 {{ $isSuspended ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600' }} rounded-lg">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-gray-900">Your Current Plan: {{ $currentPlan['name'] }}</h3>
                            @if ($isSuspended)
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-800">SUSPENDED</span>
                            @elseif ($currentPlan['is_trial'])
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">3-Day Free Trial</span>
                            @elseif ($isPendingPay)
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-800">PAYMENT PENDING</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-green-100 text-green-800">{{ strtoupper(str_replace('_', ' ', $currentPlan['status'])) }}</span>
                            @endif
                        </div>

                        @if ($isSuspended && !empty($currentPlan['suspension_reason']))
                            <p class="text-sm text-red-700 mt-1 font-medium">Reason: {{ $currentPlan['suspension_reason'] }}</p>
                        @endif

                        <p class="text-sm text-gray-700 mt-1">
                            @if (!is_null($currentPlan['days_remaining']))
                                Expires in <strong>{{ $currentPlan['days_remaining'] }} day(s)</strong> ({{ $currentPlan['expires_at'] }}) •
                            @endif
                            Commission: <strong>{{ $currentPlan['commission_rate'] }}%</strong> •
                            Products: <strong>{{ $planState['products_count'] }} / {{ $planState['max_products'] ?? 'Unlimited' }}</strong> •
                            Leads/mo: <strong>{{ $planState['monthly_quotes_count'] }} / {{ $planState['max_leads_per_month'] ?? 'Unlimited' }}</strong>
                        </p>
                    </div>
                </div>
                @if ($isPendingPay && $activeSub?->plan)
                    <a href="{{ route('vendor.subscription.checkout', $activeSub->plan->slug) }}"
                        class="btn-primary inline-flex items-center whitespace-nowrap bg-amber-600 hover:bg-amber-700">
                        Complete {{ $activeSub->plan->name }} Payment →
                    </a>
                @else
                    <a href="#pricing" class="btn-primary inline-flex items-center whitespace-nowrap">
                        View Plans
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        {{-- 3-Day Free Trial CTA --}}
        @if ($trialPlan && !$hasUsedTrial && !$currentPlan['is_trial'])
            <div class="card bg-gradient-to-r from-emerald-600 to-teal-700 text-white border-0 shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                            One-Time Offer
                        </span>
                        <h3 class="text-2xl font-bold">{{ $trialPlan->name }} — ₹0 for {{ $trialPlan->duration_days }} Days</h3>
                        <p class="text-emerald-100 text-sm mt-1">
                            {{ $trialPlan->description ?? 'Try lower commission, more listings, and lead quotes free for 3 days. No card required.' }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('vendor.subscription.trial') }}">
                        @csrf
                        <button type="submit"
                            class="px-6 py-3 bg-white text-emerald-700 font-bold rounded-xl shadow-lg hover:bg-emerald-50 transition whitespace-nowrap">
                            Start 3-Day Free Trial →
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Pricing Cards --}}
        <div id="pricing" class="scroll-mt-20">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Choose Your Plan</h2>
                <p class="text-gray-500 mt-2">Lower platform commission and unlock higher quotas as you scale.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($plans as $plan)
                    <div class="card relative {{ $plan->is_popular ? 'ring-2 ring-purple-500 shadow-xl' : '' }} flex flex-col">
                        @if ($plan->is_popular)
                            <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                <span class="bg-gradient-to-r from-purple-600 to-pink-600 text-white text-xs font-bold px-4 py-1 rounded-full shadow-lg">
                                    MOST POPULAR
                                </span>
                            </div>
                        @endif

                        <div class="text-center pt-4 pb-6 border-b border-gray-100">
                            <h3 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $plan->tagline }}</p>

                            <div class="mt-4">
                                <span class="text-4xl font-bold text-gray-900">
                                    {{ (float) $plan->price == 0 ? 'Free' : '₹' . number_format($plan->price) }}
                                </span>
                                @if ($plan->billing_cycle !== 'lifetime')
                                    <span class="text-gray-500 text-sm">/{{ $plan->period_label }}</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold text-emerald-700 mt-2">
                                You keep {{ $plan->seller_keep_percent }}% of every booking
                            </p>
                        </div>

                        <div class="flex-1 py-6 px-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Included:</p>
                            <ul class="space-y-2">
                                @foreach ($plan->features ?? [] as $feature)
                                    <li class="flex items-start text-sm text-gray-700">
                                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if (!empty($plan->limitations))
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mt-4 mb-2">Limits:</p>
                                <ul class="space-y-1.5">
                                    @foreach ($plan->limitations as $limitation)
                                        <li class="flex items-start text-xs text-gray-500">
                                            <span class="mr-2 text-red-400">✕</span>
                                            <span>{{ $limitation }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            @if ($currentPlan['id'] === $plan->slug)
                                <button class="w-full btn-primary text-center bg-green-600 hover:bg-green-700 cursor-default" disabled>
                                    ✓ Current Plan
                                </button>
                            @else
                                <a href="{{ route('vendor.subscription.checkout', $plan->slug) }}"
                                    class="block w-full {{ $plan->is_popular ? 'btn-primary' : 'btn-secondary' }} text-center">
                                    {{ (float) $plan->price == 0 ? 'Switch to ' . $plan->name : 'Upgrade to ' . $plan->name }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Subscription History --}}
        @if ($history->count() > 0)
            <div class="card">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Subscription History</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Plan</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Starts</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Ends</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Paid</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($history as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->plan->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $item->starts_at?->format('d M Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $item->ends_at?->format('d M Y') ?? 'Lifetime' }}</td>
                                    <td class="px-4 py-3 font-semibold">₹{{ number_format($item->total_paid, 2) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
