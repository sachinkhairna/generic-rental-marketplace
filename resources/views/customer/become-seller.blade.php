@extends('layouts.customer')

@section('title', 'Become a Seller — List Your Rentals & Products | RentalPro')

@section('content')
    <div class="bg-[#F7F7FA] text-[#1C1C28]">

        {{-- 1. HERO SECTION (Turo-style Value Prop + Quick Interactive Earning Estimator) --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-[#23143F] via-[#311F54] to-[#005B60] text-white">
            <div class="absolute inset-0 opacity-15 pointer-events-none"
                style="background-image: radial-gradient(circle at 20% 25%, #00898F 0%, transparent 45%), radial-gradient(circle at 80% 75%, #F59E0B 0%, transparent 40%);">
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                    {{-- Left: Hero Copy & Primary CTAs --}}
                    <div class="lg:col-span-7 space-y-6">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-bold uppercase tracking-wider text-teal-200">
                            Become a Seller on RentalPro
                        </span>

                        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                            Turn your inventory into steady <span class="text-[#5CE1E6]">monthly income</span>.
                        </h1>

                        <p class="text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                            List wedding decor, sarees &amp; bridal couture, cameras &amp; audio gear, banquet furniture, vehicles, or properties on India's verified rent &amp; buy marketplace. Start free, reach thousands of local renters, and keep up to <strong>95%</strong> of every booking.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <a href="{{ route('register', ['role' => 'vendor']) }}"
                                class="inline-flex items-center justify-center px-7 py-4 rounded-xl bg-[#00898F] hover:bg-[#007378] text-white font-bold text-sm sm:text-base shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition">
                                Get Started — Register as Seller
                                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>

                            @if ($trialPlan)
                                <a href="{{ route('register', ['role' => 'vendor', 'plan' => $trialPlan->id]) }}"
                                    class="inline-flex items-center justify-center px-6 py-4 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm sm:text-base transition">
                                    Start {{ $trialPlan->duration_days }}-Day Free Trial
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/15 max-w-xl">
                            <div>
                                <p class="text-2xl font-extrabold text-white">₹0</p>
                                <p class="text-xs text-slate-300 mt-0.5">Upfront listing cost</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-[#5CE1E6]">Up to 95%</p>
                                <p class="text-xs text-slate-300 mt-0.5">Seller share on Pro</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-white">{{ $stats['products'] }}+</p>
                                <p class="text-xs text-slate-300 mt-0.5">Active catalog items</p>
                            </div>
                        </div>
                    </div>

                    {{-- Right: Interactive Earnings Estimator Card ("Carculator"-style) --}}
                    <div class="lg:col-span-5">
                        <div class="bg-white text-[#1C1C28] rounded-3xl shadow-2xl p-6 sm:p-7 border border-white/20">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#00898F]">Income Estimator</span>
                                    <h2 class="font-display text-xl font-extrabold text-[#311F54]">See What You Could Earn</h2>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-[#F3F0FA] text-[#311F54] text-xs font-bold">Surat &amp; India</span>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Select Your Inventory Category</label>
                                    <select id="calcCategory" onchange="updateEarningsEstimate()"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm font-medium focus:ring-2 focus:ring-[#00898F] outline-none bg-white">
                                        <option value="2200" data-unit="Saree / Lehenga Set">Designer Sarees, Kurtis &amp; Bridal Couture (Avg ₹2,200/day)</option>
                                        <option value="2800" data-unit="Camera / Audio Kit">DSLR Cameras, Drones &amp; LED Walls (Avg ₹2,800/day)</option>
                                        <option value="4500" data-unit="Furniture / Decor Batch">Wedding Mandap, Sofas &amp; Banquet Chairs (Avg ₹4,500/day)</option>
                                        <option value="6500" data-unit="Vintage Car / Venue">Vintage Baraat Cars &amp; Party Plots (Avg ₹6,500/day)</option>
                                        <option value="18000" data-unit="Program Combo">College Fest &amp; Baby Shower Combos (Avg ₹18,000/event)</option>
                                        <option value="32000" data-unit="Property / Villa">Monthly Flats, Villas &amp; Commercial Spaces (Avg ₹32,000/mo)</option>
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <div class="flex justify-between text-xs font-semibold text-gray-600 mb-1">
                                            <span>Booked Days / Mo</span>
                                            <span id="calcDaysLabel" class="text-[#00898F] font-bold">12 days</span>
                                        </div>
                                        <input type="range" id="calcDays" min="2" max="28" value="12" oninput="updateEarningsEstimate()"
                                            class="w-full accent-[#00898F]">
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-xs font-semibold text-gray-600 mb-1">
                                            <span>Listings / Units</span>
                                            <span id="calcUnitsLabel" class="text-[#00898F] font-bold">2 units</span>
                                        </div>
                                        <input type="range" id="calcUnits" min="1" max="10" value="2" oninput="updateEarningsEstimate()"
                                            class="w-full accent-[#00898F]">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Seller Payout Plan</label>
                                    <select id="calcCommission" onchange="updateEarningsEstimate()"
                                        class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-xs font-semibold bg-white outline-none focus:ring-2 focus:ring-[#00898F]">
                                        <option value="5">Premium Plan — You keep 95%</option>
                                        <option value="7">Pro Plan — You keep 93%</option>
                                        <option value="10">Basic / 3-Day Trial — You keep 90%</option>
                                        <option value="15">Free Starter — You keep 85%</option>
                                    </select>
                                </div>

                                <div class="rounded-2xl bg-gradient-to-br from-[#F3F0FA] to-[#E6F7F7] p-4 border border-[#00898F]/20">
                                    <p class="text-xs font-semibold text-gray-600">Estimated Monthly Seller Payout</p>
                                    <p id="calcNetMonthly" class="font-display text-3xl sm:text-4xl font-extrabold text-[#311F54] mt-1">₹50,160</p>
                                    <div class="flex items-center justify-between text-xs text-gray-600 mt-2 pt-2 border-t border-gray-200/80">
                                        <span>Annual Projection: <strong id="calcAnnual" class="text-[#00898F]">₹6,01,920</strong></span>
                                        <span id="calcGross" class="text-gray-500">Gross ₹52,800</span>
                                    </div>
                                </div>

                                <a href="{{ route('register', ['role' => 'vendor']) }}"
                                    class="block w-full text-center py-3 rounded-xl bg-[#311F54] hover:bg-[#23143F] text-white font-bold text-sm transition shadow-md">
                                    List Your First Product Now →
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- 2. HOW IT WORKS (3 STEPS — LIST -> APPROVE -> EARN) --}}
        <section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-block px-3 py-1 rounded-full bg-[#E6F7F7] text-[#00898F] text-xs font-bold uppercase tracking-wider mb-2">
                    Simple Onboarding
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#1C1C28]">
                    How Selling &amp; Renting Works
                </h2>
                <p class="text-gray-600 mt-2 text-sm sm:text-base">
                    Go from signup to receiving verified customer bookings in three clear steps.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-100 hover:shadow-lg transition">
                    <div class="w-11 h-11 rounded-xl bg-[#F3F0FA] text-[#311F54] font-extrabold text-lg flex items-center justify-center mb-5">
                        01
                    </div>
                    <h3 class="font-display text-xl font-bold text-[#1C1C28] mb-2">Register &amp; Submit Bank KYC</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Create your Seller account, pick a starting plan (including our 3-Day Free Trial), and enter your payout Bank Account &amp; IFSC details at registration so payouts are ready from day one.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-100 hover:shadow-lg transition">
                    <div class="w-11 h-11 rounded-xl bg-[#E6F7F7] text-[#00898F] font-extrabold text-lg flex items-center justify-center mb-5">
                        02
                    </div>
                    <h3 class="font-display text-xl font-bold text-[#1C1C28] mb-2">Get Approved &amp; Upload Listings</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Once Admin approves your seller profile, upload up to 5 clear photos per item, set daily/monthly/event rates or Buy prices, define refundable security deposits, and tag College or Baby Shower combos.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-100 hover:shadow-lg transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 font-extrabold text-lg flex items-center justify-center mb-5">
                        03
                    </div>
                    <h3 class="font-display text-xl font-bold text-[#1C1C28] mb-2">Accept Bookings, Quote Leads &amp; Earn</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Customers pay securely via Razorpay or bid through Requirement Leads. Confirm bookings, hand off items or arrange delivery, and track Pending &amp; Available earnings in Payouts.
                    </p>
                </div>
            </div>
        </section>

        {{-- 3. BUILT-IN BUSINESS TOOLS (WHY SELL ON RENTALPRO) --}}
        <section class="bg-white py-16 border-y border-gray-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between md:items-end gap-4 mb-10">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#00898F]">Built For Rental &amp; Fashion Businesses</span>
                        <h2 class="font-display text-3xl font-extrabold text-[#1C1C28] mt-1">
                            Everything You Need to Scale Locally
                        </h2>
                    </div>
                    <a href="{{ route('register', ['role' => 'vendor']) }}" class="text-sm font-bold text-[#311F54] hover:text-[#00898F] transition">
                        Open Seller Account →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="p-6 rounded-2xl bg-[#F7F7FA] border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-[#00898F]/10 text-[#00898F] flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-[#1C1C28] mb-1.5">Rent, Buy &amp; Combo Modes</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Offer items for Rent Only, outright Buy, or Both — plus tag packages for College Fests, Baby Showers, and Bridal Trios.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F7F7FA] border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-[#311F54]/10 text-[#311F54] flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-[#1C1C28] mb-1.5">Security Deposits &amp; Protection</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Set product-level refundable security deposits, duplicate booking guards, and inventory limits per date range automatically.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F7F7FA] border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-[#1C1C28] mb-1.5">Spotlight Banners &amp; Lead Quotes</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Quote directly on verified customer requirements and boost your storefront with Homepage or Category Spotlight Banners.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F7F7FA] border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-base text-[#1C1C28] mb-1.5">Razorpay &amp; Bank Payouts</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Verified UPI, Card, and Netbanking checkout via Razorpay, GST invoicing, and transparent Pending-to-Available payout tracking.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. SELLER & LISTING REQUIREMENTS (Like Turo's Host & Car Eligibility Section) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-[#311F54]">Guidelines &amp; Verification</span>
                <h2 class="font-display text-3xl font-extrabold text-[#1C1C28] mt-1">
                    Seller &amp; Listing Requirements
                </h2>
                <p class="text-sm text-gray-600 mt-2">
                    To protect renters and maintain marketplace quality, every seller and listing is reviewed by Admin before going live.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-200">
                    <h3 class="font-display text-xl font-bold text-[#311F54] mb-4">Seller Account &amp; Bank KYC Requirements</h3>
                    <ul class="space-y-3 text-sm text-gray-700">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Authentic Business / Owner Identity:</strong> Register with your real name or business name and an active email address.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Valid Bank Details at Signup:</strong> Provide Account Holder Name, Bank Name, 9–18 digit Account Number, and 11-character IFSC code (plus optional UPI ID).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Admin Seller Approval:</strong> New seller accounts start as Pending and are enabled after Admin reviews your profile and bank KYC.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Active Subscription or Free Tier:</strong> Start on the 3-Day Free Trial or Free plan and upgrade anytime as your catalog grows.</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-200">
                    <h3 class="font-display text-xl font-bold text-[#00898F] mb-4">Product, Property &amp; Fashion Listing Standards</h3>
                    <ul class="space-y-3 text-sm text-gray-700">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Clear Real Images (Up to 5):</strong> Upload bright JPG, PNG, or WEBP photos showing exact condition and included accessories.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Accurate Rates &amp; Discounts:</strong> Set clear rent rate (hourly, daily, weekly, monthly, or event-based), optional MRP for <code>% OFF</code> display, and optional Buy price.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Verified Stock &amp; Security Deposit:</strong> Specify exact available quantity and refundable security deposit rules upfront.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 text-[#00898F] font-bold">✓</span>
                            <span><strong>Product Moderation Check:</strong> Every new listing starts as Pending and goes live on customer web pages after Admin approval.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- 5. PLANS & COMMISSION COMPARISON (Live from Database) --}}
        @if (isset($plans) && $plans->count() > 0)
            <section id="seller-plans" class="bg-gradient-to-br from-[#1C1C28] via-[#281A45] to-[#311F54] text-white py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-10">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-teal-200 text-xs font-bold uppercase tracking-wider mb-2">
                            Transparent Pricing
                        </span>
                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold">
                            Choose Your Seller Subscription Plan
                        </h2>
                        <p class="text-slate-300 text-sm sm:text-base mt-2">
                            Higher plans lower your booking commission and unlock more product listings, lead quotes, and featured slots.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($plans->take(4) as $plan)
                            <div class="rounded-2xl p-6 flex flex-col justify-between border {{ $plan->is_popular ? 'bg-white text-[#1C1C28] border-[#00898F] ring-2 ring-[#00898F] shadow-2xl' : 'bg-white/10 border-white/15 text-white backdrop-blur-sm' }}">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="font-bold text-base">{{ $plan->name }}</span>
                                        @if ($plan->isTrialPlan())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-400 text-slate-950">3-DAY TRIAL</span>
                                        @elseif ($plan->is_popular)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#00898F] text-white">POPULAR</span>
                                        @endif
                                    </div>

                                    <p class="text-3xl font-extrabold mt-2">
                                        {{ (float) $plan->price == 0 ? 'Free' : '₹' . number_format($plan->price) }}
                                        <span class="text-xs font-normal opacity-75">/{{ $plan->period_label }}</span>
                                    </p>
                                    <p class="text-xs mt-1 {{ $plan->is_popular ? 'text-[#00898F] font-bold' : 'text-teal-200 font-semibold' }}">
                                        You keep {{ $plan->seller_keep_percent }}% of every booking
                                    </p>

                                    <ul class="mt-4 pt-4 border-t {{ $plan->is_popular ? 'border-gray-200 text-gray-700' : 'border-white/15 text-slate-200' }} space-y-2 text-xs">
                                        <li>✓ {{ $plan->max_products ?? 'Unlimited' }} Product Listings</li>
                                        <li>✓ {{ $plan->max_leads_per_month ?? 'Unlimited' }} Lead Quotes / Month</li>
                                        <li>✓ {{ $plan->max_featured_products ?? 0 }} Featured Slots</li>
                                        @foreach (collect($plan->features ?? [])->reject(fn ($f) => str_contains(strtolower((string) $f), 'commission'))->take(2) as $feat)
                                            <li>✓ {{ $feat }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <a href="{{ route('register', ['role' => 'vendor', 'plan' => $plan->id]) }}"
                                    class="mt-6 block w-full text-center py-2.5 rounded-xl font-bold text-xs transition {{ $plan->is_popular ? 'bg-[#311F54] hover:bg-[#23143F] text-white' : 'bg-white text-[#311F54] hover:bg-teal-50' }}">
                                    {{ $plan->isTrialPlan() ? 'Start Free Trial' : 'Choose ' . $plan->name }} →
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- 6. ACCEPTED CATEGORIES PREVIEW --}}
        @if (isset($categories) && $categories->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#1C1C28]">
                        Popular Categories You Can List Today
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">From boutique sarees &amp; bridal jewellery to event setups, cameras, vehicles, and venues.</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach ($categories as $cat)
                        <div class="bg-white rounded-xl p-4 border border-gray-200/80 shadow-sm">
                            <p class="font-bold text-sm text-[#311F54]">{{ $cat->name }}</p>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $cat->description ?: 'High local booking demand across events and daily rentals.' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- 7. FREQUENTLY ASKED QUESTIONS --}}
        <section class="bg-white py-16 border-t border-gray-200/70">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#00898F]">Have Questions?</span>
                    <h2 class="font-display text-3xl font-extrabold text-[#1C1C28] mt-1">
                        Frequently Asked Questions
                    </h2>
                </div>

                @php
                    $faqs = [
                        [
                            'q' => 'Is it free to register and list my products on RentalPro?',
                            'a' => 'Yes. Creating a seller account is completely free. You can begin with our 3-Day Free Trial (zero upfront cost) or the starter Free plan, and only pay platform commission when bookings happen.',
                        ],
                        [
                            'q' => 'Why do I need to enter Bank Details when creating a seller account?',
                            'a' => 'Your Account Holder Name, Bank Account Number, and IFSC code are verified during Admin seller onboarding so your business KYC is complete and booking payouts are mapped to the right bank account.',
                        ],
                        [
                            'q' => 'How long does Admin approval take before my products go live?',
                            'a' => 'New seller applications and newly uploaded products stay in Pending status until reviewed by our Admin moderation team. Once approved, your seller dashboard and public listings activate automatically.',
                        ],
                        [
                            'q' => 'How do security deposits work if a customer rents high-value items?',
                            'a' => 'When adding or editing any rental product, you set your own refundable security deposit amount. That deposit is clearly shown to customers at checkout alongside rental pricing.',
                        ],
                        [
                            'q' => 'Can I both rent and sell sarees, kurtis, jewellery, or furniture?',
                            'a' => 'Yes. Every product supports Rent Only, Buy / Sell Only, or Both Rent & Buy modes, so boutique owners and rental houses can maximize revenue from every item.',
                        ],
                        [
                            'q' => 'When do my booking earnings move from Pending to Available Balance?',
                            'a' => 'Paid bookings appear under Pending Balance while pending, confirmed, or active. Once the rental or order is completed, the net vendor payout moves into your Available Balance in Seller Payouts.',
                        ],
                    ];
                @endphp

                <div class="space-y-3" id="sellerFaqList">
                    @foreach ($faqs as $idx => $faq)
                        <div class="border border-gray-200 rounded-2xl overflow-hidden bg-[#F7F7FA]">
                            <button type="button" onclick="toggleFaq({{ $idx }})"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-[#1C1C28] hover:bg-gray-100/80 transition">
                                <span>{{ $faq['q'] }}</span>
                                <span id="faqIcon-{{ $idx }}" class="text-xl font-bold text-[#00898F] shrink-0">+</span>
                            </button>
                            <div id="faqBody-{{ $idx }}" class="hidden px-6 pb-4 text-sm text-gray-600 leading-relaxed border-t border-gray-200/70 pt-3 bg-white">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 8. FINAL CTA BANNER --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="rounded-3xl bg-gradient-to-r from-[#00898F] to-[#311F54] p-8 sm:p-12 text-white shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <h2 class="font-display text-2xl sm:text-4xl font-extrabold mb-2">
                        Ready to start earning with RentalPro?
                    </h2>
                    <p class="text-teal-50 text-sm sm:text-base">
                        Complete your seller signup in 2 minutes, claim your 3-Day Free Trial, and start listing today.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('register', ['role' => 'vendor']) }}"
                        class="px-7 py-3.5 rounded-xl bg-white text-[#311F54] font-extrabold text-sm hover:bg-teal-50 transition shadow-lg">
                        Become a Seller Now →
                    </a>
                </div>
            </div>
        </section>

    </div>

    <script>
        function updateEarningsEstimate() {
            const catSelect = document.getElementById('calcCategory');
            const dailyRate = Number(catSelect.value || 2200);
            const days = Number(document.getElementById('calcDays').value || 12);
            const units = Number(document.getElementById('calcUnits').value || 2);
            const commissionPct = Number(document.getElementById('calcCommission').value || 5);

            document.getElementById('calcDaysLabel').textContent = days + ' days';
            document.getElementById('calcUnitsLabel').textContent = units + (units === 1 ? ' unit' : ' units');

            // Property selection is priced monthly directly rather than * days
            const isMonthlyProperty = dailyRate >= 30000;
            const grossMonthly = isMonthlyProperty
                ? Math.round(dailyRate * units)
                : Math.round(dailyRate * days * units);

            const netMonthly = Math.round(grossMonthly * ((100 - commissionPct) / 100));
            const annual = netMonthly * 12;

            document.getElementById('calcNetMonthly').textContent = '₹' + netMonthly.toLocaleString('en-IN');
            document.getElementById('calcAnnual').textContent = '₹' + annual.toLocaleString('en-IN');
            document.getElementById('calcGross').textContent = 'Gross ₹' + grossMonthly.toLocaleString('en-IN');
        }

        function toggleFaq(idx) {
            const body = document.getElementById('faqBody-' + idx);
            const icon = document.getElementById('faqIcon-' + idx);
            const isHidden = body.classList.contains('hidden');
            body.classList.toggle('hidden', !isHidden);
            icon.textContent = isHidden ? '−' : '+';
        }

        updateEarningsEstimate();
    </script>
@endsection
