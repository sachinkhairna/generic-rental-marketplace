@extends('layouts.admin')

@section('title', 'Booking Details')
@section('header_title', 'Booking: ' . $booking->booking_number)

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        {{-- Back Button --}}
        <div>
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Bookings
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column: Booking Details --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Status & Header --}}
                <div class="card p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $booking->booking_number }}</h2>
                            <p class="text-sm text-gray-500 mt-1">Created on {{ $booking->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        @php
                            $colors = [
                                'completed' => 'bg-green-100 text-green-800',
                                'active' => 'bg-blue-100 text-blue-800',
                                'confirmed' => 'bg-indigo-100 text-indigo-800',
                                'pending' => 'bg-amber-100 text-amber-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'rejected' => 'bg-gray-100 text-gray-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $colors[$booking->status] ?? 'bg-gray-100' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>

                {{-- Parties Involved --}}
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Parties Involved</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Customer</p>
                            <p class="font-medium text-gray-900">{{ $booking->customer->name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->customer->email ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->customer->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Vendor</p>
                            <p class="font-medium text-gray-900">{{ $booking->vendor->name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->vendor->email ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->vendor->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Rental Details --}}
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Rental Details</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <p class="text-xs text-gray-500">Product</p>
                            <p class="text-sm font-medium text-gray-900">{{ $booking->product->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Rental Type</p>
                            <p class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $booking->rental_type) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Quantity</p>
                            <p class="text-sm font-medium text-gray-900">{{ $booking->quantity }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Price / Unit</p>
                            <p class="text-sm font-medium text-gray-900">₹{{ number_format($booking->price_per_unit) }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-blue-50 p-4 rounded-lg">
                        <div>
                            <p class="text-xs text-blue-800 font-semibold">Start Date</p>
                            <p class="text-sm font-medium text-blue-900">{{ $booking->start_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-blue-800 font-semibold">End Date</p>
                            <p class="text-sm font-medium text-blue-900">{{ $booking->end_date->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Delivery Info --}}
                @if($booking->delivery_address)
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Information</h3>
                    <p class="text-sm text-gray-700 mb-2">{{ $booking->delivery_address }}</p>
                    @if($booking->scheduled_time)
                        <p class="text-sm text-gray-600">Scheduled: {{ $booking->scheduled_time->format('d M Y, h:i A') }}</p>
                    @endif
                    @if($booking->delivery_notes)
                        <p class="text-sm text-gray-600 mt-2 bg-gray-50 p-3 rounded">Notes: {{ $booking->delivery_notes }}</p>
                    @endif
                </div>
                @endif
            </div>

            {{-- Right Column: Financials & Actions --}}
            <div class="space-y-6">
                {{-- Financial Summary --}}
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Financial Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">₹{{ number_format($booking->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Security Deposit</span>
                            <span class="font-medium">₹{{ number_format($booking->security_deposit) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Delivery Charge</span>
                            <span class="font-medium">₹{{ number_format($booking->delivery_charge) }}</span>
                        </div>
                        @if($booking->discount_amount > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Discount</span>
                            <span class="font-medium">- ₹{{ number_format($booking->discount_amount) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax (GST)</span>
                            <span class="font-medium">₹{{ number_format($booking->tax_amount) }}</span>
                        </div>
                        <div class="flex justify-between text-blue-600 font-semibold border-t border-gray-200 pt-3">
                            <span>Platform Fee (Your Revenue)</span>
                            <span>₹{{ number_format($booking->platform_fee) }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-gray-900 border-t border-gray-200 pt-3">
                            <span>Total Amount</span>
                            <span>₹{{ number_format($booking->total_amount) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Vendor Payout</span>
                            <span>₹{{ number_format($booking->vendor_payout) }}</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs text-gray-500 mb-1">Payment Status</p>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $booking->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                        @if($booking->transaction_id)
                            <p class="text-xs text-gray-500 mt-2">Txn ID: {{ $booking->transaction_id }}</p>
                        @endif
                    </div>
                </div>

                {{-- Admin Actions --}}
                @if(in_array($booking->status, ['pending', 'confirmed', 'active']))
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Admin Actions</h3>
                    <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Update Status</label>
                            <select name="status" id="statusSelect" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="active" {{ $booking->status === 'active' ? 'selected' : '' }}>Active (Ongoing)</option>
                                <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div id="rejectionReasonDiv" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rejection / Cancellation Reason</label>
                            <textarea name="rejection_reason" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none" placeholder="Enter reason for customer/vendor..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-sm">
                            Update Status
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Show rejection reason textarea only when cancelled or rejected is selected
        document.getElementById('statusSelect').addEventListener('change', function() {
            const reasonDiv = document.getElementById('rejectionReasonDiv');
            if (this.value === 'cancelled' || this.value === 'rejected') {
                reasonDiv.classList.remove('hidden');
                reasonDiv.querySelector('textarea').setAttribute('required', 'required');
            } else {
                reasonDiv.classList.add('hidden');
                reasonDiv.querySelector('textarea').removeAttribute('required');
            }
        });

        // Trigger on load if already cancelled/rejected
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('statusSelect').dispatchEvent(new Event('change'));
        });
    </script>
@endsection
