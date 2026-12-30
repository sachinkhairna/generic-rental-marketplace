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

        <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Secure Checkout') }}</h1>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.checkout.process') }}" method="POST" id="checkoutForm">
            @csrf

            {{-- Hidden fields required by CheckoutController --}}
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="order_type" value="{{ $orderType ?? 'rent' }}">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            <input type="hidden" name="total_amount" value="{{ $grandTotal }}">
            <input type="hidden" name="idempotency_key" id="checkoutIdempotencyKey" value="{{ $idempotencyKey }}">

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
                        <h2 class="text-lg font-bold text-gray-900 mb-4">2. {{ __('Apply Coupon') }}</h2>
                        <div class="flex space-x-2">
                            <input type="text" name="coupon_code" id="customerCouponInput" value="{{ old('coupon_code') }}"
                                placeholder="Enter coupon code (e.g., WELCOME100)"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg uppercase focus:ring-2 focus:ring-blue-500 outline-none">
                            <button type="button" onclick="applyCustomerCoupon()" id="applyCustomerCouponBtn"
                                class="bg-gray-800 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-900 transition">{{ __('Apply') }}</button>
                            <button type="button" onclick="removeCustomerCoupon()" id="removeCustomerCouponBtn"
                                class="hidden bg-red-50 text-red-600 px-4 py-2 rounded-lg font-medium hover:bg-red-100 transition">{{ __('Remove') }}</button>
                        </div>
                        <p id="customerCouponMsg" class="hidden mt-2 text-xs font-medium"></p>

                        @if (isset($availableCoupons) && $availableCoupons->count() > 0)
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($availableCoupons as $c)
                                    <button type="button" onclick="selectCustomerCoupon('{{ $c->code }}')"
                                        class="px-2.5 py-1 text-xs rounded-lg border border-dashed border-blue-400 bg-blue-50 text-blue-800 hover:bg-blue-100 transition">
                                        <span class="font-mono font-bold">{{ $c->code }}</span> — {{ $c->formatted_discount }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- 3. Payment Method --}}
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-bold text-gray-900">3. Payment Method</h2>
                            @if (!empty($isTestMode))
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Razorpay Test Mode</span>
                            @endif
                        </div>
                        @if (empty($razorpayConfigured))
                            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 text-amber-800 text-xs rounded-lg">
                                Razorpay test keys are not configured. Set <code>RAZORPAY_KEY</code> and <code>RAZORPAY_SECRET</code> in <code>.env</code>.
                            </div>
                        @endif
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
                        <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('Order Summary') }}</h3>

                        {{-- Product Info --}}
                        <div class="flex items-start mb-4 pb-4 border-b border-gray-200">
                            @php
                                $img = $product->first_image_url;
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
                                <span>₹{{ number_format($totalPrice, 2) }}</span>
                            </div>
                            <div id="discountRow" class="hidden flex justify-between text-green-700 font-semibold">
                                <span>Coupon Discount (<span id="appliedCouponTag"></span>)</span>
                                <span>-₹<span id="discountVal">0.00</span></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Delivery Charge</span>
                                <span>₹0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Platform Fee (5%)</span>
                                <span>₹<span id="platformFeeVal">{{ number_format($platformFee, 2) }}</span></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">GST (18%)</span>
                                <span>₹<span id="taxVal">{{ number_format($taxAmount, 2) }}</span></span>
                            </div>
                        </div>

                        @if($deposit > 0)
                        <div class="border-t border-gray-200 pt-3 mb-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Refundable Security Deposit</span>
                                <span>₹{{ number_format($deposit, 2) }}</span>
                            </div>
                        </div>
                        @endif

                        {{-- Total --}}
                        <div class="border-t border-gray-200 pt-3 mb-4">
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>{{ __('Total to Pay') }}</span>
                                <span>₹<span id="grandTotalVal">{{ number_format($grandTotal, 2) }}</span></span>
                            </div>
                        </div>

                        <div id="checkoutErrorBox" class="hidden mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs font-medium rounded-lg"></div>

                        {{-- Submit Button --}}
                        <button type="submit" id="checkoutPayBtn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md flex items-center justify-center disabled:opacity-60 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span id="payBtnText">Pay ₹{{ number_format($grandTotal, 2) }} Securely</span>
                        </button>

                        <div class="mt-4 flex items-center justify-center text-xs text-gray-500 space-x-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>{{ __('100% Secure Payment') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        const baseTax = {{ $taxAmount }};
        const baseTotal = {{ $grandTotal }};
        let appliedCustomerCoupon = '';
        let currentGrandTotal = {{ $grandTotal }};
        let isSubmittingCheckout = false;

        function formatInr(val) {
            return Number(val).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function showCheckoutError(message) {
            const box = document.getElementById('checkoutErrorBox');
            box.textContent = message;
            box.classList.remove('hidden');
        }

        function clearCheckoutError() {
            const box = document.getElementById('checkoutErrorBox');
            box.textContent = '';
            box.classList.add('hidden');
        }

        function setPayButtonState(disabled, label) {
            const btn = document.getElementById('checkoutPayBtn');
            btn.disabled = disabled;
            document.getElementById('payBtnText').textContent = label;
        }

        function selectCustomerCoupon(code) {
            document.getElementById('customerCouponInput').value = code;
            applyCustomerCoupon();
        }

        async function applyCustomerCoupon() {
            const input = document.getElementById('customerCouponInput');
            const msg = document.getElementById('customerCouponMsg');
            const code = input.value.trim();

            if (!code) return;

            const res = await fetch("{{ route('customer.checkout.apply-coupon') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: {{ $product->id }},
                    order_type: "{{ $orderType ?? 'rent' }}",
                    start_date: "{{ $startDate }}",
                    end_date: "{{ $endDate }}",
                    quantity: {{ $quantity }},
                    coupon_code: code
                })
            });

            const data = await res.json();
            msg.classList.remove('hidden');

            if (res.ok && data.success) {
                appliedCustomerCoupon = data.coupon_code;
                currentGrandTotal = Number(data.grand_total);
                msg.className = 'mt-2 text-xs font-semibold text-green-700';
                msg.textContent = data.message;
                input.value = data.coupon_code;

                document.getElementById('discountRow').classList.remove('hidden');
                document.getElementById('appliedCouponTag').textContent = data.coupon_code;
                document.getElementById('discountVal').textContent = formatInr(data.discount_amount);
                document.getElementById('taxVal').textContent = formatInr(data.tax_amount);
                document.getElementById('grandTotalVal').textContent = formatInr(data.grand_total);
                document.getElementById('payBtnText').textContent = currentGrandTotal < 1
                    ? 'Confirm Free Booking (100% Off)'
                    : `Pay ₹${formatInr(data.grand_total)} Securely`;
                document.getElementById('removeCustomerCouponBtn').classList.remove('hidden');
            } else {
                msg.className = 'mt-2 text-xs font-semibold text-red-600';
                msg.textContent = data.message || 'Invalid coupon code.';
                removeCustomerCoupon(false);
            }
        }

        function removeCustomerCoupon(clearInput = true) {
            appliedCustomerCoupon = '';
            currentGrandTotal = baseTotal;
            if (clearInput) {
                document.getElementById('customerCouponInput').value = '';
                document.getElementById('customerCouponMsg').classList.add('hidden');
            }
            document.getElementById('discountRow').classList.add('hidden');
            document.getElementById('taxVal').textContent = formatInr(baseTax);
            document.getElementById('grandTotalVal').textContent = formatInr(baseTotal);
            document.getElementById('payBtnText').textContent = `Pay ₹${formatInr(baseTotal)} Securely`;
            document.getElementById('removeCustomerCouponBtn').classList.add('hidden');
        }

        document.getElementById('checkoutForm').addEventListener('submit', async function (e) {
            const paymentMethod = document.querySelector('input[name="payment"]:checked')?.value || 'razorpay';

            if (paymentMethod !== 'razorpay') {
                if (isSubmittingCheckout) {
                    e.preventDefault();
                    return;
                }
                isSubmittingCheckout = true;
                setPayButtonState(true, 'Processing Booking...');
                return;
            }

            e.preventDefault();
            clearCheckoutError();

            if (isSubmittingCheckout) {
                return;
            }
            isSubmittingCheckout = true;
            setPayButtonState(true, 'Opening Razorpay...');

            try {
                const fulfillment = document.querySelector('input[name="fulfillment"]:checked')?.value || 'delivery';
                const couponCode = appliedCustomerCoupon || document.getElementById('customerCouponInput').value.trim() || null;
                const idempotencyKey = document.getElementById('checkoutIdempotencyKey').value;

                const orderRes = await fetch("{{ route('customer.checkout.create-order') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: {{ $product->id }},
                        order_type: "{{ $orderType ?? 'rent' }}",
                        start_date: "{{ $startDate }}",
                        end_date: "{{ $endDate }}",
                        quantity: {{ $quantity }},
                        fulfillment: fulfillment,
                        coupon_code: couponCode,
                        idempotency_key: idempotencyKey
                    })
                });

                const orderData = await orderRes.json();
                if (!orderRes.ok) {
                    throw new Error(orderData.message || 'Unable to initialize Razorpay checkout.');
                }

                if (orderData.zero_payment && orderData.redirect_url) {
                    window.location.href = orderData.redirect_url;
                    return;
                }

                if (typeof Razorpay === 'undefined') {
                    throw new Error('Razorpay script failed to load. Please check your internet connection and retry.');
                }

                const rzp = new Razorpay({
                    key: orderData.key,
                    amount: orderData.amount,
                    currency: orderData.currency,
                    name: orderData.name,
                    description: orderData.description,
                    order_id: orderData.order_id,
                    prefill: orderData.prefill,
                    theme: { color: '#00898F' },
                    handler: async function (response) {
                        setPayButtonState(true, 'Verifying Payment...');
                        const verifyRes = await fetch("{{ route('customer.checkout.verify') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(response)
                        });
                        const verifyData = await verifyRes.json();
                        if (verifyRes.ok && verifyData.success) {
                            window.location.href = verifyData.redirect_url;
                        } else {
                            showCheckoutError(verifyData.message || 'Payment verification failed.');
                            isSubmittingCheckout = false;
                            setPayButtonState(false, `Pay ₹${formatInr(currentGrandTotal)} Securely`);
                        }
                    },
                    modal: {
                        ondismiss: function () {
                            isSubmittingCheckout = false;
                            setPayButtonState(false, `Pay ₹${formatInr(currentGrandTotal)} Securely`);
                        }
                    }
                });

                rzp.on('payment.failed', function (resp) {
                    showCheckoutError(resp.error?.description || 'Payment failed in Razorpay. No booking was created.');
                    isSubmittingCheckout = false;
                    setPayButtonState(false, `Pay ₹${formatInr(currentGrandTotal)} Securely`);
                });

                rzp.open();
            } catch (err) {
                showCheckoutError(err.message);
                isSubmittingCheckout = false;
                setPayButtonState(false, `Pay ₹${formatInr(currentGrandTotal)} Securely`);
            }
        });
    </script>
@endsection
