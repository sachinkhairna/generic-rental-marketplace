@extends('layouts.vendor')

@section('title', 'Create Manual Booking')
@section('header_title', 'Create Manual Booking')
@section('header_subtitle', 'Create a booking for walk-in customers, phone orders, or offline deals.')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Back Button -->
        <div>
            <a href="{{ route('vendor.bookings.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Bookings
            </a>
        </div>

        <form action="{{ route('vendor.bookings.store') }}" method="POST" id="bookingForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: Booking Details -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- 1. Customer & Product -->
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Customer & Product
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select Customer <span class="text-red-500">*</span></label>
                                <select name="customer_id" id="customer_id" required class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('customer_id') border-red-500 @enderror">
                                    <option value="">-- Choose a Customer --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select Product <span class="text-red-500">*</span></label>
                                <select name="product_id" id="product_id" required class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('product_id') border-red-500 @enderror">
                                    <option value="">-- Choose a Product --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            data-price="{{ $product->price_per_unit }}"
                                            data-deposit="{{ $product->security_deposit }}"
                                            data-rental="{{ $product->rental_type }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} (₹{{ number_format($product->price_per_unit) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 2. Rental Details -->
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Rental Details
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rental Type <span class="text-red-500">*</span></label>
                                <select name="rental_type" id="rental_type" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('rental_type') border-red-500 @enderror">
                                    <option value="daily" {{ old('rental_type') == 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly" {{ old('rental_type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('rental_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="event_based" {{ old('rental_type') == 'event_based' ? 'selected' : '' }}>Event Based</option>
                                    <option value="hourly" {{ old('rental_type') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                                <input type="date" name="start_date" value="{{ old('start_date') }}" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('start_date') border-red-500 @enderror">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
                                <input type="date" name="end_date" value="{{ old('end_date') }}" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('end_date') border-red-500 @enderror">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('quantity') border-red-500 @enderror">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Delivery Details -->
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Delivery Details
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Address <span class="text-red-500">*</span></label>
                                <textarea name="delivery_address" rows="2" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('delivery_address') border-red-500 @enderror" placeholder="Full delivery address">{{ old('delivery_address') }}</textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Scheduled Delivery Time</label>
                                    <input type="datetime-local" name="scheduled_time" value="{{ old('scheduled_time') }}" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Notes</label>
                                    <input type="text" name="delivery_notes" value="{{ old('delivery_notes') }}" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., Call before arrival">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Pricing & Actions -->
                <div class="space-y-6">
                    <div class="card p-6 sticky top-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Pricing Summary
                        </h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Price per Unit (₹)</span>
                                <input type="number" name="price_per_unit" id="price_per_unit" value="{{ old('price_per_unit', 0) }}" step="0.01" required class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Security Deposit (₹)</span>
                                <input type="number" name="security_deposit" id="security_deposit" value="{{ old('security_deposit', 0) }}" step="0.01" class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Delivery Charge (₹)</span>
                                <input type="number" name="delivery_charge" id="delivery_charge" value="{{ old('delivery_charge', 0) }}" step="0.01" class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Platform Fee (₹)</span>
                                <input type="number" name="platform_fee" id="platform_fee" value="{{ old('platform_fee', 0) }}" step="0.01" class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax Amount (₹)</span>
                                <input type="number" name="tax_amount" id="tax_amount" value="{{ old('tax_amount', 0) }}" step="0.01" class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div class="flex justify-between text-green-600">
                                <span>Discount (₹)</span>
                                <input type="number" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', 0) }}" step="0.01" class="w-24 text-right px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-green-500 text-green-700">
                            </div>

                            <div class="border-t border-gray-200 pt-3 mt-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-base font-bold text-gray-900">Total Amount (₹)</span>
                                    <input type="number" name="total_amount" id="total_amount" value="{{ old('total_amount', 0) }}" step="0.01" required readonly class="w-28 text-right px-2 py-1 bg-gray-100 border border-gray-300 rounded font-bold text-gray-900">
                                </div>
                                <p class="text-xs text-gray-500 mt-1 text-right">Calculated automatically</p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status <span class="text-red-500">*</span></label>
                                <select name="payment_status" required class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('payment_status') border-red-500 @enderror">
                                    <option value="pending" {{ old('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="partial" {{ old('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                                <select name="payment_method" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select Method</option>
                                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="UPI" {{ old('payment_method') == 'UPI' ? 'selected' : '' }}>UPI</option>
                                    <option value="Card" {{ old('payment_method') == 'Card' ? 'selected' : '' }}>Card</option>
                                    <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" class="w-full btn-primary flex items-center justify-center py-3">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Create Booking
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('product_id');
            const priceInput = document.getElementById('price_per_unit');
            const depositInput = document.getElementById('security_deposit');
            const quantityInput = document.getElementById('quantity');

            const deliveryInput = document.getElementById('delivery_charge');
            const platformInput = document.getElementById('platform_fee');
            const taxInput = document.getElementById('tax_amount');
            const discountInput = document.getElementById('discount_amount');
            const totalInput = document.getElementById('total_amount');

            function calculateTotal() {
                const price = parseFloat(priceInput.value) || 0;
                const qty = parseInt(quantityInput.value) || 1;
                const deposit = parseFloat(depositInput.value) || 0;
                const delivery = parseFloat(deliveryInput.value) || 0;
                const platform = parseFloat(platformInput.value) || 0;
                const tax = parseFloat(taxInput.value) || 0;
                const discount = parseFloat(discountInput.value) || 0;

                const subtotal = price * qty;
                const total = subtotal + deposit + delivery + platform + tax - discount;

                totalInput.value = total.toFixed(2);
            }

            // Auto-fill price and deposit when product is selected
            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    priceInput.value = selectedOption.getAttribute('data-price') || 0;
                    depositInput.value = selectedOption.getAttribute('data-deposit') || 0;
                    document.getElementById('rental_type').value = selectedOption.getAttribute('data-rental') || 'daily';
                    if (window.syncSelect2) window.syncSelect2('#rental_type');
                } else {
                    priceInput.value = 0;
                    depositInput.value = 0;
                }
                calculateTotal();
            });

            // Attach calculateTotal to all numeric inputs
            [priceInput, depositInput, quantityInput, deliveryInput, platformInput, taxInput, discountInput].forEach(input => {
                input.addEventListener('input', calculateTotal);
            });

            // Initial calculation
            calculateTotal();
        });
    </script>
    @endpush
@endsection
