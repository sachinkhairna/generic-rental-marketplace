@extends('layouts.vendor')

@section('title', 'Checkout - ' . $plan['name'] . ' Plan')
@section('header_title', 'Checkout')
@section('header_subtitle', 'Complete your subscription upgrade')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="card sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>

                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-purple-900">{{ $plan['name'] }} Plan</span>
                            <span class="text-xs bg-purple-600 text-white px-2 py-0.5 rounded">Monthly</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">₹{{ number_format($plan['price']) }}</p>
                        <p class="text-xs text-gray-600 mt-1">+ 18% GST applicable</p>
                    </div>

                    <div class="space-y-2 text-sm border-t border-gray-100 pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">₹{{ number_format($plan['price']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">GST (18%)</span>
                            <span class="font-medium">₹{{ number_format($plan['price'] * 0.18) }}</span>
                        </div>
                        <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2 mt-2">
                            <span>Total</span>
                            <span class="text-purple-600">₹{{ number_format($plan['price'] * 1.18) }}</span>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-xs text-blue-800 flex items-start">
                            <svg class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Your subscription will auto-renew monthly. Cancel anytime.</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Payment Form --}}
            <div class="lg:col-span-2">
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Method</h3>

                    <form action="{{ route('vendor.subscription.process') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $planId }}">

                        {{-- Payment Method Selection --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="upi" class="peer sr-only" checked>
                                <div
                                    class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1"></div>
                                    <p class="text-sm font-semibold text-gray-900">UPI</p>
                                    <p class="text-xs text-gray-500">GPay, PhonePe, Paytm</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="card" class="peer sr-only">
                                <div
                                    class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">💳</div>
                                    <p class="text-sm font-semibold text-gray-900">Card</p>
                                    <p class="text-xs text-gray-500">Credit / Debit</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="netbanking" class="peer sr-only">
                                <div
                                    class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">🏦</div>
                                    <p class="text-sm font-semibold text-gray-900">Net Banking</p>
                                    <p class="text-xs text-gray-500">All major banks</p>
                                </div>
                            </label>
                        </div>

                        {{-- UPI ID Field --}}
                        <div id="upi-field">
                            <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID</label>
                            <input type="text" name="upi_id" placeholder="yourname@upi"
                                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>

                        {{-- Card Fields (hidden by default) --}}
                        <div id="card-fields" class="hidden space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Number</label>
                                <input type="text" placeholder="1234 5678 9012 3456"
                                    class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                                    <input type="text" placeholder="MM/YY"
                                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">CVV</label>
                                    <input type="password" placeholder="•••"
                                        class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                            </div>
                        </div>

                        {{-- Terms --}}
                        <div class="flex items-start">
                            <input type="checkbox" required
                                class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded mt-1">
                            <label class="ml-2 text-sm text-gray-600">
                                I agree to the <a href="#" class="text-purple-600 hover:underline">Terms of
                                    Service</a> and
                                <a href="#" class="text-purple-600 hover:underline">Auto-renewal Policy</a>
                            </label>
                        </div>

                        {{-- Actions --}}
                        <div
                            class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('vendor.subscription.index') }}" class="btn-secondary text-center">
                                ← Back to Plans
                            </a>
                            <button type="submit"
                                class="btn-primary inline-flex items-center justify-center bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Pay ₹{{ number_format($plan['price'] * 1.18) }} Securely
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Trust Badges --}}
                <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="card p-3">
                        <div class="text-2xl mb-1">🔒</div>
                        <p class="text-xs font-medium text-gray-700">SSL Secured</p>
                    </div>
                    <div class="card p-3">
                        <div class="text-2xl mb-1">✅</div>
                        <p class="text-xs font-medium text-gray-700">7-Day Refund</p>
                    </div>
                    <div class="card p-3">
                        <div class="text-2xl mb-1">📄</div>
                        <p class="text-xs font-medium text-gray-700">GST Invoice</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Payment method toggle
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                document.getElementById('upi-field').classList.toggle('hidden', e.target.value !== 'upi');
                document.getElementById('card-fields').classList.toggle('hidden', e.target.value !==
                'card');
            });
        });
    </script>
@endsection
