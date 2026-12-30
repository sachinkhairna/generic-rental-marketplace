@extends('layouts.vendor')

@section('title', 'Checkout - ' . $plan->name . ' Plan')
@section('header_title', 'Subscription Checkout')
@section('header_subtitle', 'Complete your payment securely via Razorpay')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="card sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>

                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-purple-900">{{ $plan->name }} Plan</span>
                            <span class="text-xs bg-purple-600 text-white px-2 py-0.5 rounded capitalize">{{ $plan->billing_cycle }}</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">₹{{ number_format($subtotal, 2) }}</p>
                        <p class="text-xs text-gray-600 mt-1">Valid for {{ $plan->duration_days }} days • You keep {{ $plan->seller_keep_percent }}%</p>
                    </div>

                    <div class="space-y-2 text-sm border-t border-gray-100 pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div id="subDiscountRow" class="hidden flex justify-between text-green-700 font-semibold">
                            <span>Coupon (<span id="subCouponTag"></span>)</span>
                            <span>-₹<span id="subDiscountVal">0.00</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">GST (18%)</span>
                            <span class="font-medium">₹<span id="subGstVal">{{ number_format($gst, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2 mt-2">
                            <span>Total Payable</span>
                            <span class="text-purple-600">₹<span id="subTotalVal">{{ number_format($total, 2) }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Razorpay Payment Card --}}
            <div class="lg:col-span-2">
                <div class="card space-y-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">Razorpay Checkout</h3>
                        @if ($isTestMode)
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full">TEST MODE</span>
                        @endif
                    </div>

                    @if (!$razorpayConfigured)
                        <div class="p-4 bg-amber-50 border-l-4 border-amber-400 rounded-r-lg text-sm text-amber-900">
                            <p class="font-bold">Razorpay API keys not configured</p>
                            <p class="mt-1 text-xs">Add <code>RAZORPAY_KEY=rzp_test_...</code> and <code>RAZORPAY_SECRET=...</code> in your <code>.env</code> file to launch the Razorpay Test Checkout modal.</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="upi" class="peer sr-only" checked>
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center">
                                <p class="text-sm font-semibold text-gray-900">UPI</p>
                                <p class="text-xs text-gray-500">Test: success@razorpay</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="card" class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center">
                                <p class="text-sm font-semibold text-gray-900">Card</p>
                                <p class="text-xs text-gray-500">Visa / Mastercard / RuPay</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="netbanking" class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-purple-500 peer-checked:bg-purple-50 transition text-center">
                                <p class="text-sm font-semibold text-gray-900">Net Banking</p>
                                <p class="text-xs text-gray-500">All major banks</p>
                            </div>
                        </label>
                    </div>

                    {{-- Promo Coupon --}}
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Have a Coupon Code?</label>
                        <div class="flex gap-2">
                            <input type="text" id="subCouponInput" placeholder="e.g., TRIAL20 or PRO300"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm uppercase focus:ring-2 focus:ring-purple-500 outline-none">
                            <button type="button" onclick="applySubCoupon()" class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-lg hover:bg-gray-900">Apply</button>
                            <button type="button" id="removeSubCouponBtn" onclick="removeSubCoupon()" class="hidden px-3 py-2 bg-red-50 text-red-600 text-sm font-semibold rounded-lg">Remove</button>
                        </div>
                        <p id="subCouponMsg" class="hidden mt-2 text-xs font-semibold"></p>
                        @if (isset($availableCoupons) && $availableCoupons->count() > 0)
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                @foreach ($availableCoupons as $c)
                                    <button type="button" onclick="document.getElementById('subCouponInput').value='{{ $c->code }}'; applySubCoupon();"
                                        class="px-2.5 py-1 text-xs rounded-lg border border-dashed border-purple-400 bg-purple-50 text-purple-800 hover:bg-purple-100">
                                        <span class="font-mono font-bold">{{ $c->code }}</span> — {{ $c->formatted_discount }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex items-start">
                        <input type="checkbox" id="agreeTerms" checked class="h-4 w-4 text-purple-600 border-gray-300 rounded mt-1">
                        <label for="agreeTerms" class="ml-2 text-sm text-gray-600">
                            I agree to the platform Terms of Service and GST billing for this subscription.
                        </label>
                    </div>

                    <div id="payErrorBox" class="hidden p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg"></div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('vendor.subscription.index') }}" class="btn-secondary text-center">← Back to Plans</a>
                        <button type="button" id="rzpPayBtn" onclick="startRazorpaySubscription()"
                            {{ !$razorpayConfigured ? 'disabled' : '' }}
                            class="btn-primary inline-flex items-center justify-center bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 disabled:opacity-50">
                            <span id="subPayBtnLabel">Pay ₹{{ number_format($total, 2) }} via Razorpay</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        let appliedSubCouponCode = '';
        const subBaseGst = {{ $gst }};
        const subBaseTotal = {{ $total }};

        function formatMoney(v) {
            return Number(v).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        async function applySubCoupon() {
            const code = document.getElementById('subCouponInput').value.trim();
            const msg = document.getElementById('subCouponMsg');
            if (!code) return;

            const res = await fetch("{{ route('vendor.subscription.apply-coupon') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ plan_id: {{ $plan->id }}, coupon_code: code })
            });
            const data = await res.json();
            msg.classList.remove('hidden');

            if (res.ok && data.success) {
                appliedSubCouponCode = data.coupon_code;
                document.getElementById('subCouponInput').value = data.coupon_code;
                msg.className = 'mt-2 text-xs font-semibold text-green-700';
                msg.textContent = data.message;
                document.getElementById('subDiscountRow').classList.remove('hidden');
                document.getElementById('subCouponTag').textContent = data.coupon_code;
                document.getElementById('subDiscountVal').textContent = formatMoney(data.discount_amount);
                document.getElementById('subGstVal').textContent = formatMoney(data.gst);
                document.getElementById('subTotalVal').textContent = formatMoney(data.total);
                document.getElementById('subPayBtnLabel').textContent = data.total < 1
                    ? 'Activate Plan Free (100% Off)'
                    : `Pay ₹${formatMoney(data.total)} via Razorpay`;
                document.getElementById('removeSubCouponBtn').classList.remove('hidden');
            } else {
                msg.className = 'mt-2 text-xs font-semibold text-red-600';
                msg.textContent = data.message || 'Invalid coupon.';
                removeSubCoupon(false);
            }
        }

        function removeSubCoupon(clearInput = true) {
            appliedSubCouponCode = '';
            if (clearInput) {
                document.getElementById('subCouponInput').value = '';
                document.getElementById('subCouponMsg').classList.add('hidden');
            }
            document.getElementById('subDiscountRow').classList.add('hidden');
            document.getElementById('subGstVal').textContent = formatMoney(subBaseGst);
            document.getElementById('subTotalVal').textContent = formatMoney(subBaseTotal);
            document.getElementById('subPayBtnLabel').textContent = `Pay ₹${formatMoney(subBaseTotal)} via Razorpay`;
            document.getElementById('removeSubCouponBtn').classList.add('hidden');
        }

        async function startRazorpaySubscription() {
            const errBox = document.getElementById('payErrorBox');
            errBox.classList.add('hidden');

            if (!document.getElementById('agreeTerms').checked) {
                errBox.textContent = 'Please agree to the Terms of Service first.';
                errBox.classList.remove('hidden');
                return;
            }

            const btn = document.getElementById('rzpPayBtn');
            btn.disabled = true;
            document.getElementById('subPayBtnLabel').textContent = 'Processing...';

            try {
                const method = document.querySelector('input[name="payment_method"]:checked')?.value || 'upi';
                const orderRes = await fetch("{{ route('vendor.subscription.create-order') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        plan_id: {{ $plan->id }},
                        payment_method: method,
                        coupon_code: appliedSubCouponCode || null
                    })
                });

                const orderData = await orderRes.json();
                if (!orderRes.ok) {
                    throw new Error(orderData.message || 'Unable to initialize Razorpay order.');
                }

                if (orderData.zero_payment && orderData.redirect_url) {
                    window.location.href = orderData.redirect_url;
                    return;
                }

                const rzp = new Razorpay({
                    key: orderData.key,
                    amount: orderData.amount,
                    currency: orderData.currency,
                    name: orderData.name,
                    description: orderData.description,
                    order_id: orderData.order_id,
                    prefill: orderData.prefill,
                    theme: { color: '#7c3aed' },
                    handler: async function (response) {
                        const verifyRes = await fetch("{{ route('vendor.subscription.verify') }}", {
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
                            errBox.textContent = verifyData.message || 'Payment verification failed.';
                            errBox.classList.remove('hidden');
                            btn.disabled = false;
                            document.getElementById('subPayBtnLabel').textContent = 'Retry Payment';
                        }
                    },
                    modal: {
                        ondismiss: function () {
                            btn.disabled = false;
                            document.getElementById('subPayBtnLabel').textContent = 'Retry Payment';
                        }
                    }
                });

                rzp.on('payment.failed', function (resp) {
                    errBox.textContent = resp.error?.description || 'Payment failed in Razorpay.';
                    errBox.classList.remove('hidden');
                    btn.disabled = false;
                    document.getElementById('subPayBtnLabel').textContent = 'Retry Payment';
                });

                rzp.open();
            } catch (e) {
                errBox.textContent = e.message;
                errBox.classList.remove('hidden');
                btn.disabled = false;
                document.getElementById('subPayBtnLabel').textContent = 'Retry Payment';
            }
        }
    </script>
@endsection
