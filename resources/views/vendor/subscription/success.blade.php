@extends('layouts.vendor')

@section('title', 'Payment Successful')
@section('header_title', 'Payment Successful')

@section('content')
    <div class="max-w-2xl mx-auto text-center">
        <div class="card">
            <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-2"> Congratulations!</h2>
            <p class="text-gray-600 mb-6">
                You have successfully upgraded to the <strong class="text-purple-600">{{ $plan['name'] }}</strong> plan.
            </p>

            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-6 mb-6 text-left">
                <h3 class="font-semibold text-gray-900 mb-3">Your New Benefits:</h3>
                <ul class="space-y-2">
                    <li class="flex items-start text-sm text-gray-700">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Unlimited product listings activated</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-700">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Featured placement enabled</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-700">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Advanced analytics dashboard unlocked</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-700">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Next billing date: {{ now()->addMonth()->format('d M Y') }}</span>
                    </li>
                </ul>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800">
                    <strong>Transaction ID:</strong> TXN{{ strtoupper(substr(md5(time()), 0, 12)) }}<br>
                    <strong>Invoice:</strong> A GST-compliant invoice has been sent to your email.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('vendor.dashboard') }}" class="btn-primary inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001m-6 0h6" />
                    </svg>
                    Go to Dashboard
                </a>
                <a href="{{ route('vendor.products.index') }}" class="btn-secondary inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Add Products
                </a>
            </div>
        </div>
    </div>
@endsection