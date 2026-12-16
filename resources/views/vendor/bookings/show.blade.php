@extends('layouts.vendor')

@section('title', 'Booking Details: ' . $booking->booking_number)
@section('header_title', 'Booking Details')
@section('header_subtitle', 'Manage booking and track performance.')

@section('content')
    <div class="space-y-6">
        <!-- Back Button -->
        <div>
            <a href="{{ route('vendor.bookings.index') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Bookings
            </a>
        </div>

        <!-- Status & Actions Bar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $booking->booking_number }}</h2>
                        @php
                            $currentStatus = $booking->status;
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-800',
                                'confirmed' => 'bg-blue-100 text-blue-800',
                                'active' => 'bg-purple-100 text-purple-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'rejected' => 'bg-gray-100 text-gray-800',
                            ];

                            if (array_key_exists($currentStatus, $statusColors)) {
                                $statusClass = $statusColors[$currentStatus];
                            } else {
                                $statusClass = 'bg-gray-100 text-gray-800';
                            }
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusClass }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600">Created on {{ $booking->created_at->format('d M Y, h:i A') }}</p>
                </div>

                {{-- 👇 STATUS UPDATE BUTTONS (AJAX Enabled - NO FORM) --}}
                @if (in_array($booking->status, ['pending', 'confirmed', 'active']))
                    <div class="flex flex-col sm:flex-row gap-3">
                        @if ($booking->status === 'pending')
                            <button onclick="updateStatus('confirmed')"
                                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Accept Booking
                            </button>
                            <button onclick="openRejectModal()"
                                class="inline-flex items-center justify-center px-4 py-2 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Reject
                            </button>
                        @elseif($booking->status === 'confirmed')
                            <button onclick="updateStatus('active')"
                                class="inline-flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                Mark as Active
                            </button>
                        @elseif($booking->status === 'active')
                            <button onclick="updateStatus('completed')"
                                class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Mark as Completed
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Customer Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Customer Name</p>
                            <p class="text-base font-semibold text-gray-900">{{ $booking->customer->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Phone Number</p>
                            <p class="text-base font-semibold text-gray-900">{{ $booking->customer->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Email Address</p>
                            <p class="text-base font-semibold text-gray-900">{{ $booking->customer->email ?? 'N/A' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Delivery Address</p>
                            <p class="text-base text-gray-900">
                                {{ $booking->delivery_address ?: 'Self Pickup from Vendor Location' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Product Details
                    </h3>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $booking->product->name ?? 'Unknown Product' }}</p>
                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($booking->product->description ?? '', 150) }}
                        </p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Category</p>
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $booking->product->category->name ?? 'N/A' }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Rental Type</p>
                                <p class="text-sm font-semibold text-gray-900 capitalize">
                                    {{ str_replace('_', ' ', $booking->rental_type) }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Quantity</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $booking->quantity }} units</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Duration</p>
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $booking->start_date->diffInDays($booking->end_date) }} Days</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $booking->start_date->format('d M Y') }} -
                                {{ $booking->end_date->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Pricing & Payment -->
            <div class="space-y-6">
                <!-- Pricing Breakdown -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Pricing Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal ({{ $booking->quantity }} ×
                                ₹{{ number_format($booking->price_per_unit) }})</span>
                            <span class="font-medium">₹{{ number_format($booking->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Security Deposit</span>
                            <span class="font-medium">₹{{ number_format($booking->security_deposit) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Delivery Charge</span>
                            <span class="font-medium">₹{{ number_format($booking->delivery_charge) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Platform Fee</span>
                            <span class="font-medium">₹{{ number_format($booking->platform_fee) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-medium">₹{{ number_format($booking->tax_amount) }}</span>
                        </div>
                        @if ($booking->discount_amount > 0)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Discount</span>
                                <span>-₹{{ number_format($booking->discount_amount) }}</span>
                            </div>
                        @endif
                        <div class="border-t border-gray-200 pt-3 mt-3">
                            <div class="flex justify-between">
                                <span class="text-base font-bold text-gray-900">Total Amount</span>
                                <span
                                    class="text-lg font-bold text-blue-600">₹{{ number_format($booking->total_amount) }}</span>
                            </div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mt-3">
                            <p class="text-xs text-green-800 font-medium">Your Payout (After Commission)</p>
                            <p class="text-lg font-bold text-green-700">₹{{ number_format($booking->vendor_payout) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Payment Status</span>
                            @php
                                $payStatus =
                                    $booking->payment_status === 'paid'
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-amber-100 text-amber-800';
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $payStatus }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Payment Method</span>
                            <span
                                class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $booking->payment_method ?? 'N/A') }}</span>
                        </div>
                        @if ($booking->transaction_id)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Transaction ID</span>
                                <span class="text-sm font-mono">{{ $booking->transaction_id }}</span>
                            </div>
                        @endif
                        @if ($booking->paid_at)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Paid At</span>
                                <span class="text-sm">{{ $booking->paid_at->format('d M Y, h:i A') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Delivery Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Details</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Delivery Address</p>
                            <p class="text-sm font-medium text-gray-900">{{ $booking->delivery_address ?: 'Self Pickup' }}
                            </p>
                        </div>
                        @if ($booking->scheduled_time)
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Scheduled Time</p>
                                <p class="text-sm font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($booking->scheduled_time)->format('d M Y, h:i A') }}</p>
                            </div>
                        @endif
                        @if ($booking->delivery_notes)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <p class="text-xs text-blue-800"><strong>Note:</strong> {{ $booking->delivery_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->customer->phone ?? '') }}?text=Hi, regarding your booking {{ $booking->booking_number }}"
                            target="_blank"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.514-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            Contact Customer
                        </a>
                        <a href="#"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // Update booking status via AJAX
            function updateStatus(status) {
                let title = '';
                let text = '';
                let icon = 'question';

                if (status === 'confirmed') {
                    title = 'Accept Booking?';
                    text = 'This will confirm the booking and notify the customer.';
                    icon = 'question';
                } else if (status === 'active') {
                    title = 'Mark as Active?';
                    text = 'The rental period will start now.';
                    icon = 'info';
                } else if (status === 'completed') {
                    title = 'Mark as Completed?';
                    text = 'This will end the rental and allow the customer to leave a review.';
                    icon = 'success';
                }

                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, confirm it!',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        // 👇 USE FORM DATA HERE TOO
                        const formData = new FormData();
                        formData.append('status', status);
                        formData.append('_token', '{{ csrf_token() }}');

                        return fetch("{{ route('vendor.bookings.update-status', $booking->id) }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                    'Accept': 'application/json'
                                },
                                body: formData
                            })
                            .then(response => {
                                if (!response.ok) {
                                    return response.json().then(err => {
                                        throw new Error(err.message || 'Network response was not ok');
                                    });
                                }
                                return response.json();
                            })
                            .catch(error => {
                                Swal.showValidationMessage(`Request failed: ${error}`);
                            });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.value.message || 'Booking status updated successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    }
                });
            }

            // Open rejection modal
            function openRejectModal() {
                document.getElementById('rejectSection').classList.remove('hidden');
                // Clear previous values
                document.getElementById('rejection_reason').value = '';
                document.getElementById('rejection_message').value = '';
                document.getElementById('rejection_reason').classList.remove('border-red-500');
                document.getElementById('rejection_message').classList.remove('border-red-500');
                document.getElementById('rejection_reason_error').classList.add('hidden');
                document.getElementById('rejection_message_error').classList.add('hidden');
            }

            // Close rejection modal
            function closeRejectModal() {
                document.getElementById('rejectSection').classList.add('hidden');
            }

            // Submit rejection via AJAX
            // Submit rejection via AJAX
            function submitRejection() {
                const reasonSelect = document.getElementById('rejection_reason');
                const messageTextarea = document.getElementById('rejection_message');
                const reasonError = document.getElementById('rejection_reason_error');
                const messageError = document.getElementById('rejection_message_error');

                let hasError = false;

                // Validate Reason
                if (!reasonSelect.value) {
                    reasonError.classList.remove('hidden');
                    reasonSelect.classList.add('border-red-500');
                    hasError = true;
                } else {
                    reasonError.classList.add('hidden');
                    reasonSelect.classList.remove('border-red-500');
                }

                // Validate Message
                if (!messageTextarea.value.trim()) {
                    messageError.classList.remove('hidden');
                    messageTextarea.classList.add('border-red-500');
                    hasError = true;
                } else {
                    messageError.classList.add('hidden');
                    messageTextarea.classList.remove('border-red-500');
                }

                if (hasError) return;

                Swal.fire({
                    title: 'Rejecting Booking...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // 👇 CREATE FORM DATA INSTEAD OF JSON
                const formData = new FormData();
                formData.append('status', 'rejected');
                formData.append('rejection_reason', reasonSelect.value);
                formData.append('rejection_message', messageTextarea.value);
                formData.append('_token', '{{ csrf_token() }}');

                fetch("{{ route('vendor.bookings.update-status', $booking->id) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json',
                            //  DON'T set Content-Type - let browser set it with boundary
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw new Error(err.message || 'Network response was not ok');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Booking Rejected!',
                            text: data.message || 'The booking has been rejected and customer notified.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to reject booking: ' + error.message
                        });
                    });
            }

            // Close modal on Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeRejectModal();
                }
            });
        </script>
    @endpush
@endsection
