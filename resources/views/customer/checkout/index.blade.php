@extends('layouts.customer')

@section('title', 'Checkout - ' . $product->name)

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('customer.products.show', $product->slug) }}" class="hover:text-blue-600 transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                Back to Product
            </a>
        </nav>

        <h1 class="text-2xl font-bold text-gray-900 mb-6">Secure Checkout</h1>

        <form action="{{ route('customer.checkout.process') }}" method="POST" id="checkoutForm">
            @csrf

            {{-- 👇 Hidden fields required by CheckoutController@process --}}
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            <input type="hidden" name="total_amount" value="{{ $grandTotal }}">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Left: Checkout Details --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- 1. Fulfillment --}}
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">1. Delivery or Pickup?</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="border-2 border-blue-500 bg-blue-50 p-4 rounded-lg cursor-pointer flex items-center transition">
                                <input type="radio" name="fulfillment" value="delivery" checked class="mr-3 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <p class="font-semibold text-gray-900">Home Delivery</p>
                                    <p class="text-xs text-gray-500">We will deliver and pick up</p>
                                </div>
                            </label>
                            <label class="border-2 border-gray-200 p-4 rounded-lg cursor-pointer flex items-center hover:border-gray-300 transition">
                                <input type="radio" name="fulfillment" value="pickup" class="mr-3 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <p class="font-semibold text-gray-900">Self Pickup</p>
                                    <p class="text-xs text-gray-500">Pick up from vendor location</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- 2. Coupon --}}
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">2. Apply Coupon</h2>
                        <div class="flex space-x-2">
                            <input type="text" name="coupon_code" placeholder="Enter coupon code (e.g., WELCOME100)" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <button type="button" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-900 transition">Apply</button>
                        </div>
                    </div>

                    {{-- 3. Payment Method --}}
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">3. Payment Method</h2>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio" name="payment" value="razorpay" checked class="mr-3 text-blue-600 focus:ring-blue-500">
                                <span class="font-medium">Pay via Razorpay (UPI / Card / Netbanking)</span>
                            </label>
                            <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio" name="payment" value="wallet" class="mr-3 text-blue-600 focus:ring-blue-500">
                                <span class="font-medium">Wallet Balance (₹{{ number_format(Auth::user()->wallet_balance ?? 0) }})</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>

                        {{-- Product Info --}}
                        <div class="flex items-start mb-4 pb-4 border-b border-gray-200">
                            @php
                                $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                                $img = !empty($images) ? asset('storage/' . $images[0]) : 'https://via.placeholder.com/60';
                            @endphp
                            <img src="{{ $img }}" class="w-16 h-16 rounded-lg object-cover mr-3" alt="{{ $product->name }}">
                            <div>
                                <p class="font-semibold text-gray-900 text-sm line-clamp-2">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">Qty: {{ $quantity }} | {{ $days }} Days</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
                            </div>
                        </div>

                        {{-- Price Breakdown --}}
                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Rental Amount ({{ $days }} days)</span>
                                <span>₹{{ number_format($totalPrice) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Delivery Charge</span>
                                <span>₹0</span> {{-- Make dynamic later if needed --}}
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Platform Fee</span>
                                <span>₹0</span> {{-- Make dynamic later if needed --}}
                            </div>
                        </div>

                        @if($deposit > 0)
                        <div class="border-t border-gray-200 pt-3 mb-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Refundable Security Deposit</span>
                                <span>₹{{ number_format($deposit) }}</span>
                            </div>
                        </div>
                        @endif

                        {{-- Total --}}
                        <div class="border-t border-gray-200 pt-3 mb-4">
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>Total to Pay</span>
                                <span>₹{{ number_format($grandTotal) }}</span>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Pay ₹{{ number_format($grandTotal) }} Securely
                        </button>

                        <div class="mt-4 flex items-center justify-center text-xs text-gray-500 space-x-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>100% Secure Payment</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
