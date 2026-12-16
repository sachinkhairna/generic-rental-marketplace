@extends('layouts.admin')

@section('title', 'Vendor Details')
@section('header_title', 'Vendor: ' . $vendor['name'])

@section('content')
    <div class="space-y-6">
        <a href="{{ route('admin.vendors.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Vendors
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="flex items-center mb-6">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white text-2xl font-bold">
                            {{ substr($vendor['name'], 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <h2 class="text-xl font-bold text-gray-900">{{ $vendor['name'] }}</h2>
                            <p class="text-sm text-gray-500">{{ $vendor['email'] }} • {{ $vendor['phone'] }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                {{ ucfirst($vendor['status']) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Products</p>
                            <p class="text-lg font-bold text-gray-900">{{ $vendor['products'] }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Bookings</p>
                            <p class="text-lg font-bold text-gray-900">{{ $vendor['total_bookings'] }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Revenue</p>
                            <p class="text-lg font-bold text-gray-900">₹{{ number_format($vendor['total_revenue']) }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Commission Paid</p>
                            <p class="text-lg font-bold text-gray-900">₹{{ number_format($vendor['commission_paid']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Business Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">GST Number</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['gst'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">PAN Number</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['pan'] }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs text-gray-500">Address</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['address'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Bank Details</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Bank Name</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['bank_name'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Account Number</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['account_number'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">IFSC Code</p>
                            <p class="text-sm font-medium text-gray-900">{{ $vendor['ifsc'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Trust Score</h3>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-green-100">
                            <span class="text-3xl font-bold text-green-700">{{ $vendor['trust_score'] }}</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Out of 100</p>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Rating</span>
                            <span class="font-medium">⭐ {{ $vendor['rating'] }}/5</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Member Since</span>
                            <span class="font-medium">{{ $vendor['joined'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-2">
                        <button class="w-full btn-secondary">Suspend Vendor</button>
                        <button class="w-full btn-secondary">Send Message</button>
                        <button class="w-full btn-secondary text-red-600">Delete Account</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
