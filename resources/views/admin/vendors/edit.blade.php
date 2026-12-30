@extends('layouts.admin')

@section('title', 'Edit Vendor')
@section('header_title', 'Edit Vendor: ' . $vendor->name)

@section('content')
    <div class="mx-auto">
        {{-- Breadcrumb / Back Button --}}
        <div class="mb-6">
            <a href="{{ route('admin.vendors.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Vendors
            </a>
        </div>

        {{-- Form Card --}}
        <form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST" class="card p-6 space-y-6">
            @csrf
            @method('PUT') {{-- 👈 हे PUT request साठी अत्यंत महत्त्वाचे आहे --}}
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Business Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Business Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $vendor->name) }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $vendor->email) }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $vendor->phone) }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- City -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city', $vendor->city) }}" required 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('city') border-red-500 @enderror">
                    @error('city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GST Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">GST Number</label>
                    <input type="text" name="gst" value="{{ old('gst', $vendor->gst) }}" placeholder="e.g., 24AABCU9603R1ZM"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('gst') border-red-500 @enderror">
                    @error('gst')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password (Optional for Edit) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password <span class="text-gray-400 font-normal">(Leave blank to keep current)</span></label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Custom Commission Deal (Big Vendor Override) -->
                <div class="md:col-span-2 pt-4 border-t border-gray-200">
                    <h3 class="text-sm font-bold text-gray-900 mb-1">Custom Commission Override (Big Vendor Deal)</h3>
                    <p class="text-xs text-gray-500 mb-3">Leave blank to follow normal Festival / Plan commission rules.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Custom Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="custom_commission_rate"
                                value="{{ old('custom_commission_rate', $vendor->custom_commission_rate) }}" placeholder="e.g., 3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Deal Note</label>
                            <input type="text" name="custom_commission_note"
                                value="{{ old('custom_commission_note', $vendor->custom_commission_note) }}" placeholder="e.g., Big Vendor 3% Deal"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Override Expires At (Optional)</label>
                            <input type="datetime-local" name="custom_commission_expires_at"
                                value="{{ old('custom_commission_expires_at', $vendor->custom_commission_expires_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.vendors.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition shadow-sm">
                    Update Vendor
                </button>
            </div>
        </form>
    </div>
@endsection