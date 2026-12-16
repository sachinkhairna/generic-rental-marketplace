@extends('layouts.vendor')

@section('title', 'Purchase ' . $selectedPackage['name'])
@section('header_title', 'Complete Your Purchase')
@section('header_subtitle', 'Review your order and proceed to payment.')

@section('content')
    <div class="max-w-5xl mx-auto">
        {{-- Back Button --}}
        <a href="{{ route('vendor.promotions.ads') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Packages
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="card sticky top-24">
                    <div class="text-center mb-6">
                        <div class="text-5xl mb-3">{{ $selectedPackage['icon'] }}</div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $selectedPackage['name'] }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ $selectedPackage['description'] }}</p>
                    </div>

                    <div class="border-t border-gray-200 pt-4 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Package Price</span>
                            <span class="text-lg font-bold text-gray-900">₹{{ number_format($selectedPackage['price']) }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Duration</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $selectedPackage['duration'] }} {{ $selectedPackage['duration_unit'] }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">GST (18%)</span>
                            <span class="text-sm font-semibold text-gray-900">₹{{ number_format($selectedPackage['price'] * 0.18) }}</span>
                        </div>
                        <div class="border-t border-gray-200 mt-3 pt-3">
                            <div class="flex justify-between items-center">
                                <span class="text-base font-bold text-gray-900">Total Amount</span>
                                <span class="text-2xl font-bold text-blue-600">₹{{ number_format($selectedPackage['price'] * 1.18) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-blue-800 flex items-start">
                            <svg class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Your ad will be activated immediately after payment confirmation.</span>
                        </p>
                    </div>

                    {{-- Package Features --}}
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 text-sm">What's Included:</h4>
                        <ul class="space-y-2">
                            @foreach($selectedPackage['features'] as $feature)
                                <li class="flex items-start text-sm text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Checkout Form --}}
            <div class="lg:col-span-2">
                <form action="{{ route('vendor.promotions.checkout') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="package_id" value="{{ $selectedPackage['id'] }}">

                    {{-- Product/Category Selection --}}
                    @if($selectedPackage['id'] === 'featured-product' && count($vendorProducts) > 0)
                        <div class="card">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Select Product to Feature</h3>
                            <div class="space-y-3">
                                @foreach($vendorProducts as $product)
                                    <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                        <input type="radio" name="product_id" value="{{ $product['id'] }}" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" {{ $loop->first ? 'checked' : '' }}>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $product['name'] }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('product_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    @if($selectedPackage['id'] === 'category-banner')
                        <div class="card">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Select Category</h3>
                            <select name="category_id" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Choose a category...</option>
                                <option value="1">Wedding & Events</option>
                                <option value="2">Electronics & Cameras</option>
                                <option value="3">Furniture & Decor</option>
                                <option value="4">Fashion & Attire</option>
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Payment Method --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Method</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="wallet" class="peer sr-only" checked>
                                <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">💰</div>
                                    <p class="text-sm font-semibold text-gray-900">Wallet</p>
                                    <p class="text-xs text-gray-500">Current Balance: ₹2,500</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="upi" class="peer sr-only">
                                <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">📱</div>
                                    <p class="text-sm font-semibold text-gray-900">UPI</p>
                                    <p class="text-xs text-gray-500">GPay, PhonePe, Paytm</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="card" class="peer sr-only">
                                <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">💳</div>
                                    <p class="text-sm font-semibold text-gray-900">Card</p>
                                    <p class="text-xs text-gray-500">Credit / Debit</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="netbanking" class="peer sr-only">
                                <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center hover:border-gray-300">
                                    <div class="text-2xl mb-1">🏦</div>
                                    <p class="text-sm font-semibold text-gray-900">Net Banking</p>
                                    <p class="text-xs text-gray-500">All major banks</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Terms --}}
                    <div class="card">
                        <div class="flex items-start">
                            <input type="checkbox" required class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-1">
                            <label class="ml-2 text-sm text-gray-600">
                                I agree to the <a href="#" class="text-blue-600 hover:underline">Advertising Terms</a> and confirm that my ad content complies with platform guidelines.
                            </label>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3">
                        <a href="{{ route('vendor.promotions.ads') }}" class="btn-secondary text-center">Cancel</a>
                        <button type="submit" class="btn-primary inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Pay ₹{{ number_format($selectedPackage['price'] * 1.18) }} Securely
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
