@extends('layouts.vendor')

@section('title', 'Subscription & Plans')
@section('header_title', 'Subscription & Plans')
@section('header_subtitle', 'Upgrade your plan to unlock more features and grow your business.')

@section('content')
    <div class="space-y-6">
        
        {{-- Current Plan Status --}}
        <div class="card bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-400">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start space-x-4">
                    <div class="p-3 bg-amber-100 rounded-lg">
                        <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-amber-900">Your Current Plan: {{ $currentPlan['name'] }}</h3>
                        <p class="text-sm text-amber-800 mt-1">
                            Your subscription expires in <strong>{{ $currentPlan['days_remaining'] }} days</strong> 
                            ({{ $currentPlan['expires_at'] }})
                        </p>
                        <p class="text-xs text-amber-700 mt-2">
                            Upgrade to <strong>Pro</strong> for better visibility, featured placement, and advanced analytics.
                        </p>
                    </div>
                </div>
                <a href="#pricing" class="btn-primary inline-flex items-center whitespace-nowrap">
                    Upgrade Now
                    <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Benefits Banner --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card p-4 text-center">
                <div class="w-12 h-12 mx-auto bg-blue-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">10x More Views</h4>
                <p class="text-xs text-gray-500 mt-1">Featured listings get more visibility</p>
            </div>
            <div class="card p-4 text-center">
                <div class="w-12 h-12 mx-auto bg-green-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">More Bookings</h4>
                <p class="text-xs text-gray-500 mt-1">Higher conversion with pro tools</p>
            </div>
            <div class="card p-4 text-center">
                <div class="w-12 h-12 mx-auto bg-purple-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Advanced Analytics</h4>
                <p class="text-xs text-gray-500 mt-1">Track performance & growth</p>
            </div>
            <div class="card p-4 text-center">
                <div class="w-12 h-12 mx-auto bg-amber-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Priority Support</h4>
                <p class="text-xs text-gray-500 mt-1">Get help when you need it</p>
            </div>
        </div>

        {{-- Pricing Cards --}}
        <div id="pricing" class="scroll-mt-20">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Choose Your Plan</h2>
                <p class="text-gray-500 mt-2">Simple, transparent pricing. Upgrade or downgrade anytime.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($plans as $plan)
                    <div class="card relative {{ $plan['popular'] ? 'ring-2 ring-purple-500 shadow-xl scale-105' : '' }} flex flex-col">
                        
                        @if($plan['popular'])
                            <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                <span class="bg-gradient-to-r from-purple-600 to-pink-600 text-white text-xs font-bold px-4 py-1 rounded-full shadow-lg">
                                    ⭐ MOST POPULAR
                                </span>
                            </div>
                        @endif

                        <div class="text-center pt-4 pb-6 border-b border-gray-100">
                            <h3 class="text-xl font-bold text-gray-900">{{ $plan['name'] }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $plan['tagline'] }}</p>
                            
                            <div class="mt-4">
                                <span class="text-4xl font-bold text-gray-900">
                                    @if($plan['price'] == 0)
                                        Free
                                    @else
                                        ₹{{ number_format($plan['price']) }}
                                    @endif
                                </span>
                                @if($plan['period'] !== 'forever')
                                    <span class="text-gray-500 text-sm">/{{ $plan['period'] }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex-1 py-6 px-4">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">What's included:</p>
                            <ul class="space-y-2">
                                @foreach($plan['features'] as $feature)
                                    <li class="flex items-start text-sm text-gray-700">
                                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if(count($plan['limitations']) > 0)
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mt-4 mb-3">Limitations:</p>
                                <ul class="space-y-2">
                                    @foreach($plan['limitations'] as $limitation)
                                        <li class="flex items-start text-sm text-gray-400">
                                            <svg class="w-5 h-5 text-red-400 flex-shrink-0 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span>{{ $limitation }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            @if($plan['id'] === 'free')
                                <button class="w-full btn-secondary text-center" disabled>
                                    Current Plan
                                </button>
                            @elseif($currentPlan['name'] === $plan['name'])
                                <button class="w-full btn-primary text-center bg-green-600 hover:bg-green-700" disabled>
                                    ✓ Active Plan
                                </button>
                            @else
                                <a href="{{ route('vendor.subscription.checkout', $plan['id']) }}" 
                                   class="block w-full {{ $plan['popular'] ? 'btn-primary' : 'btn-secondary' }} text-center">
                                    {{ $currentPlan['name'] === 'Free' ? 'Get Started' : 'Upgrade to ' . $plan['name'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Feature Comparison Table --}}
        <div class="card overflow-hidden">
            <h3 class="text-xl font-bold text-gray-900 mb-4 px-6 pt-6">Feature Comparison</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Feature</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Free</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Basic</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-purple-600 uppercase bg-purple-50">Pro ⭐</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Premium</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $comparison = [
                                ['Product Listings', '5', '25', 'Unlimited', 'Unlimited'],
                                ['Analytics Dashboard', '', 'Basic', 'Advanced', 'Advanced + AI'],
                                ['Featured Placement', '', '❌', '✅', '✅ Homepage'],
                                ['Campaign Tools', '❌', '❌', '✅', '✅ Custom'],
                                ['Lead Generation', '❌', '', '50/month', 'Unlimited'],
                                ['Support', 'Community', 'Email', 'Priority Email', '24/7 Phone'],
                                ['API Access', '❌', '', '❌', '✅'],
                                ['Vendor SaaS ERP', '❌', '❌', '❌', '✅'],
                            ];
                        @endphp
                        @foreach($comparison as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $row[0] }}</td>
                                <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $row[1] }}</td>
                                <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $row[2] }}</td>
                                <td class="px-6 py-4 text-sm text-center text-purple-700 font-semibold bg-purple-50">{{ $row[3] }}</td>
                                <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $row[4] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FAQ Section --}}
        <div class="card">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="border-b border-gray-100 pb-4">
                    <h4 class="font-semibold text-gray-900 mb-2">Can I cancel my subscription anytime?</h4>
                    <p class="text-sm text-gray-600">Yes! You can cancel or downgrade your subscription at any time. Your benefits will continue until the end of your billing cycle.</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <h4 class="font-semibold text-gray-900 mb-2">What payment methods do you accept?</h4>
                    <p class="text-sm text-gray-600">We accept UPI, Credit/Debit Cards, Net Banking, and Wallets through our secure payment gateway.</p>
                </div>
                <div class="border-b border-gray-100 pb-4">
                    <h4 class="font-semibold text-gray-900 mb-2">Is there a refund policy?</h4>
                    <p class="text-sm text-gray-600">We offer a 7-day money-back guarantee on all paid plans. No questions asked.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Do I get GST invoice?</h4>
                    <p class="text-sm text-gray-600">Yes, all subscription payments include a GST-compliant invoice that you can download from your dashboard.</p>
                </div>
            </div>
        </div>
    </div>
@endsection