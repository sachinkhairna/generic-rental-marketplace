@extends('layouts.vendor')

@section('title', 'Purchase ' . $selectedPackage->name)
@section('header_title', 'Complete Your Ad Purchase')
@section('header_subtitle', 'Review package details and pay securely with Razorpay.')

@section('content')
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('vendor.promotions.ads') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-6">
            ← Back to Packages
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="card sticky top-24">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $selectedPackage->name }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ $selectedPackage->description }}</p>
                    </div>

                    <div class="border-t border-gray-200 pt-4 mb-6 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Package Price</span>
                            <span class="font-bold">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div id="adDiscountRow" class="hidden flex justify-between text-green-700 font-semibold">
                            <span>Coupon (<span id="adCouponTag"></span>)</span>
                            <span>-₹<span id="adDiscountVal">0.00</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Duration</span>
                            <span class="font-semibold">{{ $selectedPackage->duration_days }} Days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">GST (18%)</span>
                            <span class="font-semibold">₹<span id="adGstVal">{{ number_format($gst, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-3 mt-2">
                            <span>Total Payable</span>
                            <span class="text-blue-600">₹<span id="adTotalVal">{{ number_format($total, 2) }}</span></span>
                        </div>
                    </div>

                    @if (!empty($selectedPackage->features))
                        <h4 class="font-semibold text-gray-900 mb-2 text-sm">Included:</h4>
                        <ul class="space-y-1.5 text-sm text-gray-600">
                            @foreach ($selectedPackage->features as $feature)
                                <li class="flex items-start">
                                    <span class="text-green-500 mr-2">✓</span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Form + Razorpay --}}
            <div class="lg:col-span-2">
                <div class="card space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">Ad Details & Payment</h3>
                        @if ($isTestMode)
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full">RAZORPAY TEST MODE</span>
                        @endif
                    </div>

                    @if (!$razorpayConfigured)
                        <div class="p-4 bg-amber-50 border-l-4 border-amber-400 rounded-r-lg text-sm text-amber-900">
                            Add <code>RAZORPAY_KEY</code> and <code>RAZORPAY_SECRET</code> in <code>.env</code> to test Razorpay Checkout.
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ad Title / Headline *</label>
                        <input type="text" id="ad_title" value="{{ $selectedPackage->name }} - {{ auth()->user()->name }}" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    @if ($selectedPackage->ad_type === 'Featured Product')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Select Product to Feature *</label>
                            <select id="ad_product_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                                <option value="">Choose an active product...</option>
                                @foreach ($vendorProducts as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if ($selectedPackage->ad_type === 'Category Banner')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Target Category *</label>
                            <select id="ad_category_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                                <option value="">Choose a category...</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Banner Image URL (Optional)</label>
                        <input type="url" id="ad_image_url" placeholder="https://example.com/banner.jpg"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                    </div>

                    {{-- Promo Coupon --}}
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Apply Ad Promo Coupon</label>
                        <div class="flex gap-2">
                            <input type="text" id="adCouponInput" placeholder="e.g., FIRSTAD50 or BOOST25"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm uppercase focus:ring-2 focus:ring-blue-500 outline-none">
                            <button type="button" onclick="applyAdCoupon()" class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-lg hover:bg-gray-900">Apply</button>
                            <button type="button" id="removeAdCouponBtn" onclick="removeAdCoupon()" class="hidden px-3 py-2 bg-red-50 text-red-600 text-sm font-semibold rounded-lg">Remove</button>
                        </div>
                        <p id="adCouponMsg" class="hidden mt-2 text-xs font-semibold"></p>
                        @if (isset($availableCoupons) && $availableCoupons->count() > 0)
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                @foreach ($availableCoupons as $c)
                                    <button type="button" onclick="document.getElementById('adCouponInput').value='{{ $c->code }}'; applyAdCoupon();"
                                        class="px-2.5 py-1 text-xs rounded-lg border border-dashed border-blue-400 bg-blue-50 text-blue-800 hover:bg-blue-100">
                                        <span class="font-mono font-bold">{{ $c->code }}</span> — {{ $c->formatted_discount }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div id="adPayError" class="hidden p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg"></div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('vendor.promotions.ads') }}" class="btn-secondary text-center">Cancel</a>
                        <button type="button" id="adPayBtn" onclick="startRazorpayAdPurchase()"
                            {{ !$razorpayConfigured ? 'disabled' : '' }}
                            class="btn-primary inline-flex items-center justify-center disabled:opacity-50">
                            <span id="adPayBtnLabel">Pay ₹{{ number_format($total, 2) }} via Razorpay</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        let appliedAdCouponCode = '';
        const adBaseGst = {{ $gst }};
        const adBaseTotal = {{ $total }};

        function formatAdMoney(v) {
            return Number(v).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        async function applyAdCoupon() {
            const code = document.getElementById('adCouponInput').value.trim();
            const msg = document.getElementById('adCouponMsg');
            if (!code) return;

            const res = await fetch("{{ route('vendor.promotions.apply-coupon') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ package_id: {{ $selectedPackage->id }}, coupon_code: code })
            });
            const data = await res.json();
            msg.classList.remove('hidden');

            if (res.ok && data.success) {
                appliedAdCouponCode = data.coupon_code;
                document.getElementById('adCouponInput').value = data.coupon_code;
                msg.className = 'mt-2 text-xs font-semibold text-green-700';
                msg.textContent = data.message;
                document.getElementById('adDiscountRow').classList.remove('hidden');
                document.getElementById('adCouponTag').textContent = data.coupon_code;
                document.getElementById('adDiscountVal').textContent = formatAdMoney(data.discount_amount);
                document.getElementById('adGstVal').textContent = formatAdMoney(data.gst);
                document.getElementById('adTotalVal').textContent = formatAdMoney(data.total);
                document.getElementById('adPayBtnLabel').textContent = data.total < 1
                    ? 'Activate Ad Free (100% Off)'
                    : `Pay ₹${formatAdMoney(data.total)} via Razorpay`;
                document.getElementById('removeAdCouponBtn').classList.remove('hidden');
            } else {
                msg.className = 'mt-2 text-xs font-semibold text-red-600';
                msg.textContent = data.message || 'Invalid coupon.';
                removeAdCoupon(false);
            }
        }

        function removeAdCoupon(clearInput = true) {
            appliedAdCouponCode = '';
            if (clearInput) {
                document.getElementById('adCouponInput').value = '';
                document.getElementById('adCouponMsg').classList.add('hidden');
            }
            document.getElementById('adDiscountRow').classList.add('hidden');
            document.getElementById('adGstVal').textContent = formatAdMoney(adBaseGst);
            document.getElementById('adTotalVal').textContent = formatAdMoney(adBaseTotal);
            document.getElementById('adPayBtnLabel').textContent = `Pay ₹${formatAdMoney(adBaseTotal)} via Razorpay`;
            document.getElementById('removeAdCouponBtn').classList.add('hidden');
        }

        async function startRazorpayAdPurchase() {
            const errBox = document.getElementById('adPayError');
            errBox.classList.add('hidden');
            const btn = document.getElementById('adPayBtn');
            btn.disabled = true;
            document.getElementById('adPayBtnLabel').textContent = 'Processing...';

            try {
                const payload = {
                    package_id: {{ $selectedPackage->id }},
                    title: document.getElementById('ad_title').value,
                    product_id: document.getElementById('ad_product_id')?.value || null,
                    category_id: document.getElementById('ad_category_id')?.value || null,
                    image_url: document.getElementById('ad_image_url')?.value || null,
                    coupon_code: appliedAdCouponCode || null,
                };

                const orderRes = await fetch("{{ route('vendor.promotions.create-order') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const orderData = await orderRes.json();
                if (!orderRes.ok) {
                    throw new Error(orderData.message || 'Could not initialize payment order.');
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
                    theme: { color: '#2563eb' },
                    handler: async function (response) {
                        const verifyRes = await fetch("{{ route('vendor.promotions.verify') }}", {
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
                            errBox.textContent = verifyData.message || 'Verification failed.';
                            errBox.classList.remove('hidden');
                            btn.disabled = false;
                            document.getElementById('adPayBtnLabel').textContent = 'Retry Payment';
                        }
                    },
                    modal: {
                        ondismiss: function () {
                            btn.disabled = false;
                            document.getElementById('adPayBtnLabel').textContent = 'Retry Payment';
                        }
                    }
                });

                rzp.open();
            } catch (e) {
                errBox.textContent = e.message;
                errBox.classList.remove('hidden');
                btn.disabled = false;
                document.getElementById('adPayBtnLabel').textContent = 'Retry Payment';
            }
        }
    </script>
@endsection
