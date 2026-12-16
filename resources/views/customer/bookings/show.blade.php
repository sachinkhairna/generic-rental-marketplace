@extends('layouts.customer')

@section('title', 'Booking Details - ' . $booking->booking_number)

@section('content')
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
                <a href="{{ route('customer.home') }}" class="hover:text-blue-600 transition">Home</a>
                <span>/</span>
                <a href="{{ route('customer.bookings') }}" class="hover:text-blue-600 transition">My Bookings</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">{{ $booking->booking_number }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left Column: Main Details --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Status Banner --}}
                    @php
                        $statusColors = [
                            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'confirmed' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'active' => 'bg-purple-100 text-purple-800 border-purple-200',
                            'completed' => 'bg-green-100 text-green-800 border-green-200',
                            'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                            'rejected' => 'bg-gray-100 text-gray-800 border-gray-200',
                        ];
                        $statusClass = $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                    @endphp

                    <div
                        class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Booking {{ $booking->booking_number }}</h1>
                            <p class="text-sm text-gray-500 mt-1">Placed on
                                {{ $booking->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <span class="px-4 py-2 text-sm font-bold rounded-full border whitespace-nowrap {{ $statusClass }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    {{-- Product & Rental Details --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Rental Details</h2>
                        </div>
                        <div class="p-6">
                            <div class="flex flex-col sm:flex-row gap-6">
                                @php
                                    $images =
                                        $booking->product && $booking->product->images
                                            ? (is_string($booking->product->images)
                                                ? json_decode($booking->product->images, true)
                                                : $booking->product->images)
                                            : [];
                                    $imageUrl = !empty($images)
                                        ? asset('storage/' . $images[0])
                                        : 'https://via.placeholder.com/120';
                                @endphp

                                <img src="{{ $imageUrl }}" alt="{{ $booking->product->name ?? 'Product' }}"
                                    class="w-full sm:w-32 h-32 object-cover rounded-lg border border-gray-200">

                                <div class="flex-1 space-y-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">
                                            {{ $booking->product->name ?? 'Unknown Product' }}</h3>
                                        <p class="text-sm text-gray-500">Vendor:
                                            {{ $booking->vendor->name ?? 'Unknown Vendor' }}</p>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wide">Start Date</p>
                                            <p class="font-semibold text-gray-900">
                                                {{ $booking->start_date->format('d M Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wide">End Date</p>
                                            <p class="font-semibold text-gray-900">
                                                {{ $booking->end_date->format('d M Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wide">Quantity</p>
                                            <p class="font-semibold text-gray-900">{{ $booking->quantity }} Units</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Delivery / Pickup Info --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Delivery Information</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        {{ $booking->delivery_address ?? 'Self Pickup from Vendor Location' }}</p>
                                    @if ($booking->scheduled_time)
                                        <p class="text-sm text-gray-500 mt-1">Scheduled for:
                                            {{ \Carbon\Carbon::parse($booking->scheduled_time)->format('d M Y, h:i A') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            @if ($booking->delivery_notes)
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-2">
                                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Delivery Notes</p>
                                    <p class="text-sm text-gray-700">{{ $booking->delivery_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Rejection Message (if any) --}}
                    @if ($booking->status === 'rejected' && $booking->rejection_message)
                        <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                            <h3 class="text-red-800 font-bold mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Vendor Rejection Reason
                            </h3>
                            <p class="text-red-700 text-sm">{{ $booking->rejection_message }}</p>
                        </div>
                    @endif
                    {{-- 👇 REVIEW FORM (Only shows if booking is completed and not yet reviewed) --}}
                    @if ($booking->status === 'completed')
                        @php
                            // Check if user already reviewed this specific booking
                            $hasReviewed = \App\Models\Review::where('booking_id', $booking->id)->exists();
                        @endphp

                        @if (!$hasReviewed)
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                                <h3 class="text-lg font-bold text-blue-900 mb-2 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                    How was your rental experience?
                                </h3>
                                <p class="text-sm text-blue-700 mb-4">Your feedback helps other customers and improves our
                                    vendors.</p>

                                <form action="{{ route('customer.products.review', $booking->product_id) }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                                    {{-- Star Rating --}}
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                        <div class="flex gap-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="rating" value="{{ $i }}"
                                                        class="sr-only peer" required>
                                                    <svg class="w-8 h-8 text-gray-300 peer-checked:text-amber-400 peer-hover:text-amber-300 transition"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                    {{-- Comment --}}
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                                        <textarea name="comment" rows="3" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                            placeholder="Share your experience with this product and vendor..."></textarea>
                                    </div>

                                    <button type="submit"
                                        class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-sm">
                                        Submit Review
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-3">
                                <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-green-800 font-medium">You have already reviewed this booking. Thank you!
                                </p>
                            </div>
                        @endif
                    @endif
                </div>

                {{-- Right Column: Summary & Actions --}}
                <div class="lg:col-span-1 space-y-6">

                    {{-- Order Summary --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-24">
                        <div class="p-6 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Order Summary</h2>
                        </div>
                        <div class="p-6 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Rental Amount ({{ $booking->quantity }} x
                                    ₹{{ number_format($booking->price_per_unit) }})</span>
                                <span class="font-medium">₹{{ number_format($booking->subtotal) }}</span>
                            </div>
                            @if ($booking->delivery_charge > 0)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Delivery Charge</span>
                                    <span class="font-medium">₹{{ number_format($booking->delivery_charge) }}</span>
                                </div>
                            @endif
                            @if ($booking->tax_amount + $booking->platform_fee > 0)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Taxes & Platform Fee</span>
                                    <span
                                        class="font-medium">₹{{ number_format($booking->tax_amount + $booking->platform_fee) }}</span>
                                </div>
                            @endif
                            @if ($booking->discount_amount > 0)
                                <div class="flex justify-between text-green-600">
                                    <span>Discount</span>
                                    <span>-₹{{ number_format($booking->discount_amount) }}</span>
                                </div>
                            @endif

                            <div class="border-t border-gray-200 pt-3 mt-3">
                                <div class="flex justify-between text-base font-bold text-gray-900">
                                    <span>Total Amount</span>
                                    <span>₹{{ number_format($booking->total_amount) }}</span>
                                </div>
                            </div>

                            @if ($booking->security_deposit > 0)
                                <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mt-4">
                                    <p class="text-xs text-blue-800 font-medium flex items-start gap-1">
                                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Includes ₹{{ number_format($booking->security_deposit) }} refundable security
                                        deposit
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Payment Info --}}
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 space-y-2">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Payment Status</span>
                                <span
                                    class="font-semibold {{ $booking->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }}">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </div>
                            @if ($booking->payment_method)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-600">Method</span>
                                    <span
                                        class="font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $booking->payment_method) }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        <div class="p-6 space-y-3 border-t border-gray-200">
                            @if ($booking->status === 'pending')
                                <form action="#" method="POST"
                                    onsubmit="return confirm('Are you sure you want to cancel this booking request?');">
                                    @csrf
                                    @method('DELETE') {{-- Update with your actual cancel route --}}
                                    <button type="submit"
                                        class="w-full border border-red-300 text-red-700 py-2.5 rounded-lg font-medium hover:bg-red-50 transition">
                                        Cancel Booking
                                    </button>
                                </form>
                            @endif

                            @if (in_array($booking->status, ['confirmed', 'active']))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->vendor->phone ?? '') }}?text=Hi, regarding my booking {{ $booking->booking_number }}"
                                    target="_blank"
                                    class="block w-full text-center bg-green-600 text-white py-2.5 rounded-lg font-medium hover:bg-green-700 transition flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.514-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                    </svg>
                                    Contact Vendor
                                </a>
                            @endif

                            <button
                                class="w-full border border-gray-300 text-gray-700 py-2.5 rounded-lg font-medium hover:bg-gray-50 transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Download Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ========================================== --}}
    {{-- REVIEW MODAL --}}
    {{-- ========================================== --}}
    <div id="reviewModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" onclick="closeReviewModal()"></div>

        {{-- Modal Panel --}}
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">

                    {{-- Modal Header --}}
                    <div class="bg-blue-600 px-6 py-4 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2" id="modal-title">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Write a Review
                        </h3>
                        <button onclick="closeReviewModal()" class="text-blue-200 hover:text-white transition">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Body (Form) --}}
                    <form action="{{ route('customer.products.review', $booking->product_id) }}" method="POST"
                        class="p-6 space-y-5">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        {{-- Star Rating --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Overall Rating <span
                                    class="text-red-500">*</span></label>
                            <div class="flex gap-2" id="starContainer">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="rating" value="{{ $i }}"
                                            class="sr-only peer" required>
                                        <svg class="w-8 h-8 text-gray-300 peer-checked:text-amber-400 peer-hover:text-amber-300 transition-colors duration-200"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </label>
                                @endfor
                            </div>
                            <p id="ratingText" class="text-xs text-gray-500 mt-1 h-4"></p>
                        </div>

                        {{-- Comment --}}
                        <div>
                            <label for="reviewComment" class="block text-sm font-semibold text-gray-900 mb-2">Your Review
                                <span class="text-red-500">*</span></label>
                            <textarea id="reviewComment" name="comment" rows="4" required minlength="10"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-none"
                                placeholder="What did you like or dislike about the product and vendor? (Minimum 10 characters)"></textarea>
                            <p class="text-xs text-gray-500 mt-1 text-right"><span id="charCount">0</span>/1000 characters
                            </p>
                        </div>

                        {{-- Modal Footer / Actions --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button" onclick="closeReviewModal()"
                                class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition shadow-sm flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Modal Toggle Functions
        function openReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scrolling
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeReviewModal();
            }
        });

        // Interactive Star Rating Text
        const ratingTexts = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
        const ratingInputs = document.querySelectorAll('input[name="rating"]');
        const ratingTextElement = document.getElementById('ratingText');

        ratingInputs.forEach(input => {
            input.addEventListener('change', function() {
                ratingTextElement.textContent = ratingTexts[this.value];
                ratingTextElement.classList.add('text-blue-600', 'font-medium');
            });
        });

        // Character Counter for Review
        const commentTextarea = document.getElementById('reviewComment');
        const charCount = document.getElementById('charCount');

        commentTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
            if (this.value.length >= 1000) {
                this.value = this.value.substring(0, 1000);
                charCount.textContent = 1000;
            }
        });
    </script>
@endsection
