<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RentalPro - Rent Anything, Anywhere')</title>

    <!-- Google Fonts: DM Sans & Plus Jakarta Sans (Furlenco-inspired clean geometric UI typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-teal: #00898F;
            --brand-teal-dark: #006E73;
            --brand-plum: #311F54;
            --brand-ink: #1C1C28;
            --brand-surface: #F7F7FA;
        }

        body {
            font-family: 'DM Sans', 'Plus Jakarta Sans', sans-serif;
            background-color: var(--brand-surface);
            color: var(--brand-ink);
        }

        .font-display {
            font-family: 'DM Sans', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.025em;
        }

        .fade-in-up {
            animation: fadeInUp 0.55s ease-out forwards;
        }

        .animate-float-slow {
            animation: floatSlow 4s ease-in-out infinite;
        }

        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
        }

        .mega-menu-panel {
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatSlow {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-4px);
            }
        }
    </style>
    @include('partials.select2-head')
</head>

<body class="bg-[#F7F7FA] text-[#1C1C28] antialiased flex flex-col min-h-screen">

    <!-- Top Utility Bar (Furlenco Dark Plum Accent) -->
    <div class="bg-[#311F54] text-white text-xs py-2 hidden md:block relative" style="position: relative; z-index: 100;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    +91 98765 43210
                </span>
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    support@rentalpro.com
                </span>
            </div>
            <div class="flex items-center space-x-4">
                @include('partials.language-switcher', ['variant' => 'dark'])
                <span>|</span>
                <a href="#" class="hover:text-blue-200 transition">{{ __('Track Order') }}</a>
                <span>|</span>
                <a href="{{ route('customer.contact') }}" class="hover:text-blue-200 transition">{{ __('Help Center') }}</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation (Furlenco Clean Minimalist Bar + RENT/BUY Mega-Dropdowns) -->
    <header class="bg-white border-b border-gray-200/80 sticky top-0 z-50 transition-all duration-300" id="main-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-3">

                <!-- Left: Browser GPS Location + Furlenco-Style Navigation Menu -->
                @php
                    $navGeoActive = request()->hasSession() && session()->has('customer_geo_lat') && session()->has('customer_geo_lng');
                @endphp
                <div class="flex items-center gap-5">
                    <button type="button" onclick="detectNearbyFromBrowser('rent')" id="navGeoBtn"
                        title="Use free Browser GPS to find nearby rental sellers"
                        class="hidden xl:inline-flex items-center gap-1.5 text-xs font-semibold {{ $navGeoActive ? 'text-[#00898F]' : 'text-gray-700 hover:text-[#00898F]' }} border-b border-dashed {{ $navGeoActive ? 'border-[#00898F]' : 'border-gray-400' }} pb-0.5 whitespace-nowrap transition">
                        <svg class="w-3.5 h-3.5 {{ $navGeoActive ? 'text-[#00898F]' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span id="navGeoLabel">{{ $navGeoActive ? 'Near You (GPS)' : 'Near Me (GPS)' }}</span>
                    </button>

                    <nav class="hidden lg:flex items-center space-x-6 text-[13px] font-bold tracking-wide text-[#1C1C28]">
                        {{-- RENT Dropdown (Furlenco Multi-Column Showcase) --}}
                        <div class="relative group py-3">
                            <a href="{{ route('customer.search', ['mode' => 'rent']) }}"
                                class="inline-flex items-center gap-1 uppercase py-1 border-b-2 border-transparent group-hover:border-[#00898F] group-hover:text-[#00898F] transition whitespace-nowrap">
                                <span>RENT</span>
                                <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-[#00898F] transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                            <div class="mega-menu-panel absolute left-0 top-full w-[720px] bg-white rounded-2xl shadow-[0_20px_50px_rgba(28,28,40,0.14)] border border-gray-100 p-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 z-50">
                                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                                    <div>
                                        <span class="text-xs font-extrabold uppercase tracking-widest text-[#00898F]">Rent By Category</span>
                                        <p class="text-[11px] font-normal text-gray-500">Flexible daily, weekly &amp; monthly plans with zero maintenance</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('customer.search', ['mode' => 'rent', 'combo' => 'College Program']) }}" class="text-[11px] font-bold px-3 py-1 rounded-full bg-[#F3F0FA] text-[#311F54] hover:bg-[#311F54] hover:text-white transition">College Combos</a>
                                        <a href="{{ route('customer.search', ['mode' => 'rent', 'combo' => 'Baby Shower']) }}" class="text-[11px] font-bold px-3 py-1 rounded-full bg-[#FFF0F3] text-[#9D174D] hover:bg-[#9D174D] hover:text-white transition">Baby Shower</a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-4 max-h-80 overflow-y-auto pr-1">
                                    @foreach (($navCategories ?? collect()) as $navCat)
                                        <div class="p-2.5 rounded-xl hover:bg-[#F7F7FA] transition">
                                            <a href="{{ $navCat->slug === 'property-rent' ? route('customer.properties.index') : route('customer.categories.show', [$navCat->slug, 'mode' => 'rent']) }}"
                                                class="flex items-center justify-between font-bold text-[#1C1C28] hover:text-[#00898F] text-[13px] mb-1.5">
                                                <span>{{ $navCat->name }}</span>
                                            </a>
                                            @if ($navCat->children && $navCat->children->count() > 0)
                                                <ul class="space-y-1">
                                                    @foreach ($navCat->children as $childCat)
                                                        <li>
                                                            <a href="{{ route('customer.search', ['category' => $childCat->slug, 'mode' => 'rent']) }}"
                                                                class="block text-xs font-medium text-gray-500 hover:text-[#00898F] transition">
                                                                {{ $childCat->name }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- BUY Dropdown (Furlenco Multi-Column Showcase) --}}
                        <div class="relative group py-3">
                            <a href="{{ route('customer.search', ['mode' => 'buy']) }}"
                                class="inline-flex items-center gap-1 uppercase py-1 border-b-2 border-transparent group-hover:border-[#311F54] group-hover:text-[#311F54] transition whitespace-nowrap">
                                <span>BUY</span>
                                <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-[#311F54] transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                            <div class="mega-menu-panel absolute left-0 top-full w-[720px] bg-white rounded-2xl shadow-[0_20px_50px_rgba(28,28,40,0.14)] border border-gray-100 p-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 z-50">
                                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                                    <div>
                                        <span class="text-xs font-extrabold uppercase tracking-widest text-[#311F54]">Buy Brand-New Collections</span>
                                        <p class="text-[11px] font-normal text-gray-500">Own designer sarees, kurtis, bridal jewellery &amp; event essentials</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('customer.search', ['category' => 'designer-sarees', 'mode' => 'buy']) }}" class="text-[11px] font-bold px-3 py-1 rounded-full bg-[#E6F7F7] text-[#00898F] hover:bg-[#00898F] hover:text-white transition">Sarees</a>
                                        <a href="{{ route('customer.search', ['category' => 'kurtis-anarkali-sets', 'mode' => 'buy']) }}" class="text-[11px] font-bold px-3 py-1 rounded-full bg-[#F3F0FA] text-[#311F54] hover:bg-[#311F54] hover:text-white transition">Kurtis</a>
                                        <a href="{{ route('customer.search', ['category' => 'bridal-jewellery-sets', 'mode' => 'buy']) }}" class="text-[11px] font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-600 hover:text-white transition">Jewellery</a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-4 max-h-80 overflow-y-auto pr-1">
                                    @foreach (($navCategories ?? collect()) as $navCat)
                                        <div class="p-2.5 rounded-xl hover:bg-[#F7F7FA] transition">
                                            <a href="{{ route('customer.categories.show', [$navCat->slug, 'mode' => 'buy']) }}"
                                                class="flex items-center justify-between font-bold text-[#1C1C28] hover:text-[#311F54] text-[13px] mb-1.5">
                                                <span>{{ $navCat->name }}</span>
                                            </a>
                                            @if ($navCat->children && $navCat->children->count() > 0)
                                                <ul class="space-y-1">
                                                    @foreach ($navCat->children as $childCat)
                                                        <li>
                                                            <a href="{{ route('customer.search', ['category' => $childCat->slug, 'mode' => 'buy']) }}"
                                                                class="block text-xs font-medium text-gray-500 hover:text-[#311F54] transition">
                                                                {{ $childCat->name }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('customer.home') }}#program-combos" class="uppercase hover:text-[#00898F] transition whitespace-nowrap">COMBOS</a>
                        <button type="button" onclick="openQuickPostModal()" class="uppercase text-[#00898F] hover:text-[#311F54] transition whitespace-nowrap">POST</button>
                        <a href="{{ route('customer.vendor.register') }}" class="uppercase text-[#311F54] hover:text-[#00898F] transition whitespace-nowrap">{{ __('Become a Seller') }}</a>
                    </nav>
                </div>

                <!-- Brand Wordmark (Furlenco Signature Teal) -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('customer.home') }}" class="flex items-center space-x-2 group">
                        <div
                            class="w-9 h-9 bg-[#00898F] rounded-lg flex items-center justify-center text-white font-extrabold text-lg shadow-sm group-hover:scale-105 transition-transform duration-300">
                            R</div>
                        <span class="text-xl font-extrabold tracking-widest uppercase text-[#00898F]">RENTAL<span
                                class="text-[#311F54]">PRO</span></span>
                    </a>
                </div>

                <!-- Desktop Search (Furlenco Compact Pill) -->
                <div class="hidden md:flex flex-1 max-w-sm mx-2">
                    <form action="{{ route('customer.search') }}" method="GET" class="w-full relative group">
                        <input type="text" name="q" placeholder="{{ __('Search saree, kurti, furniture...') }}"
                            value="{{ request('q') }}"
                            class="w-full pl-4 pr-10 py-2.5 bg-[#F4F5F7] border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-[#00898F] focus:ring-2 focus:ring-[#00898F]/20 outline-none transition-all duration-200">
                        <button type="submit"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#00898F] transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Right Icons -->
                <div class="hidden md:flex items-center space-x-6">
                    @auth
                        @php
                            $wishlistCount = \App\Models\Product::whereHas('likedByUsers', function ($query) {
                                $query->where('customer_id', auth()->id());
                            })->count();
                        @endphp
                    @else
                        @php $wishlistCount = 0; @endphp
                    @endauth
                    <a href="{{ auth()->check() ? route('customer.wishlist') : route('login') }}"
                        class="relative text-gray-600 hover:text-blue-600 transition group">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        @if ($wishlistCount > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                    {{-- Booking/Cart Count (Active Bookings) --}}
                    @auth
                        @php
                            $bookingCount = \App\Models\Booking::where('customer_id', auth()->id())
                                ->whereIn('status', ['pending', 'confirmed', 'active'])
                                ->count();
                        @endphp
                    @else
                        @php $bookingCount = 0; @endphp
                    @endauth

                    <a href="{{ auth()->check() ? route('customer.bookings') : route('login') }}"
                        class="relative text-gray-600 hover:text-blue-600 transition group">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @if ($bookingCount > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-blue-600 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                                {{ $bookingCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition">
                                <div
                                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <!-- Dropdown -->
                            <div
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right z-50">
                                <a href="{{ route('customer.dashboard') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-t-xl transition">{{ __('Dashboard') }}</a>
                                <a href="{{ route('customer.calendar.index') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">{{ __('Event Calendar') }}</a>
                                <a href="{{ route('customer.leads.index') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">{{ __('My Requirements') }}</a>
                                <a href="{{ route('customer.bookings') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">{{ __('My Bookings') }}</a>
                                <a href="{{ route('customer.wallet') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">{{ __('Wallet') }}</a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-b-xl transition">{{ __('Logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}"
                                class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">{{ __('Log In') }}</a>
                            <a href="{{ route('register') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">{{ __('Sign Up') }}</a>
                        </div>
                    @endauth
                </div>

                <div class="md:hidden flex items-center gap-2">
                    @include('partials.language-switcher', ['variant' => 'light'])
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-blue-600 focus:outline-none p-2">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu"
            class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg z-40">
            <div class="px-4 py-4 space-y-3">
                <input type="text" placeholder="{{ __('Search products...') }}"
                    class="w-full px-4 py-2 bg-gray-100 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <a href="{{ route('customer.home') }}"
                    class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">{{ __('Home') }}</a>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('customer.search', ['mode' => 'rent']) }}"
                        class="text-center px-3 py-2 text-sm font-bold text-blue-700 bg-blue-50 rounded-lg">RENT Categories</a>
                    <a href="{{ route('customer.search', ['mode' => 'buy']) }}"
                        class="text-center px-3 py-2 text-sm font-bold text-rose-700 bg-rose-50 rounded-lg">BUY Fashion &amp; More</a>
                </div>
                <a href="{{ route('customer.properties.index') }}"
                    class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">Property Rent</a>
                <a href="{{ route('customer.categories.browse') }}"
                    class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">{{ __('Categories') }}</a>
                <a href="{{ route('customer.events.index') }}"
                    class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">{{ __('Events') }}</a>
                <a href="{{ route('customer.vendor.register') }}"
                    class="block px-3 py-2 text-base font-semibold text-indigo-700 bg-indigo-50 rounded-lg transition">{{ __('Become a Seller') }}</a>
                <button type="button" onclick="openQuickPostModal()"
                    class="w-full text-left block px-3 py-2 text-base font-bold text-amber-800 bg-amber-50 rounded-lg transition">{{ __('Post Requirement') }}</button>
                <div class="px-3 py-2 border-t border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase mb-2">{{ __('Language') }}</p>
                    @include('partials.language-switcher', ['variant' => 'pills'])
                </div>
                @auth
                    <a href="{{ route('customer.dashboard') }}"
                        class="block px-3 py-2 text-base font-medium text-blue-600 bg-blue-50 rounded-lg transition">{{ __('My Dashboard') }}</a>
                    <a href="{{ route('customer.calendar.index') }}"
                        class="block px-3 py-2 text-base font-medium text-[#311F54] bg-[#F3F0FA] rounded-lg transition">{{ __('Event Calendar') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-3 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg transition">{{ __('Logout') }}</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <a href="{{ route('login') }}"
                            class="text-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">{{ __('Log In') }}</a>
                        <a href="{{ route('register') }}"
                            class="text-center px-4 py-2 bg-blue-600 rounded-lg text-sm font-medium text-white hover:bg-blue-700 transition">{{ __('Sign Up') }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if (request()->hasSession() && session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg shadow-sm fade-in-up">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
        @hasSection('related_products_rendered')
        @else
            @include('customer.partials.related-products')
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div
                            class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                            R</div>
                        <span class="text-xl font-bold text-white">RentalPro</span>
                    </div>
                    <p class="text-sm text-gray-400 mb-6 leading-relaxed">India's most trusted rental marketplace. From
                        wedding decor to electronics, rent anything, anywhere with complete peace of mind.</p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-400 transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-pink-600 transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold text-lg mb-4">{{ __('Quick Links') }}</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('customer.home') }}" class="hover:text-blue-400 transition">{{ __('Home') }}</a>
                        </li>
                        <li><a href="{{ route('customer.categories.browse') }}"
                                class="hover:text-blue-400 transition">{{ __('Browse Categories') }}</a></li>
                        <li><a href="{{ route('customer.events.index') }}"
                                class="hover:text-blue-400 transition">{{ __('Upcoming Events') }}</a></li>
                        <li><a href="{{ route('customer.leads.create') }}"
                                class="hover:text-blue-400 transition">{{ __('Post a Requirement') }}</a></li>
                        <li><a href="{{ route('customer.vendor.register') }}"
                                class="hover:text-blue-400 transition">{{ __('Become a Seller') }}</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-white font-semibold text-lg mb-4">{{ __('Support & Legal') }}</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('customer.legal.show', 'terms-conditions') }}"
                                class="hover:text-blue-400 transition">{{ __('Terms & Conditions') }}</a></li>
                        <li><a href="{{ route('customer.legal.show', 'privacy-policy') }}"
                                class="hover:text-blue-400 transition">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="{{ route('customer.legal.show', 'refund-policy') }}"
                                class="hover:text-blue-400 transition">{{ __('Refund & Cancellation') }}</a></li>
                        <li><a href="{{ route('customer.legal.show', 'damage-policy') }}"
                                class="hover:text-blue-400 transition">{{ __('Damage Policy') }}</a></li>
                        <li><a href="{{ route('customer.contact') }}" class="hover:text-blue-400 transition">{{ __('Contact Us') }}</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-white font-semibold text-lg mb-4">{{ __('Stay Updated') }}</h3>
                    <p class="text-sm text-gray-400 mb-4">Subscribe to get special offers, free giveaways, and festival
                        deals.</p>
                    <form class="flex flex-col space-y-2">
                        <input type="email" placeholder="{{ __('Your email address') }}"
                            class="px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <button type="submit"
                            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-300">{{ __('Subscribe') }}</button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} RentalPro Marketplace. All rights
                    reserved.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <img src="https://via.placeholder.com/40x25/ffffff/000000?text=VISA" alt="Visa"
                        class="h-6 rounded opacity-80 hover:opacity-100 transition">
                    <img src="https://via.placeholder.com/40x25/ffffff/000000?text=MC" alt="Mastercard"
                        class="h-6 rounded opacity-80 hover:opacity-100 transition">
                    <img src="https://via.placeholder.com/40x25/ffffff/000000?text=UPI" alt="UPI"
                        class="h-6 rounded opacity-80 hover:opacity-100 transition">
                    <img src="https://via.placeholder.com/40x25/ffffff/000000?text=Razorpay" alt="Razorpay"
                        class="h-6 rounded opacity-80 hover:opacity-100 transition">
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts for Interactions -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Sticky Header Shadow on Scroll
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            if (window.scrollY > 10) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        });
        // Search autocomplete
        const searchInput = document.querySelector('input[name="q"]');
        if (searchInput) {
            let timeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value;

                if (query.length < 2) return;

                timeout = setTimeout(() => {
                    fetch(`{{ route('customer.search.suggestions') }}?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            // You can show suggestions dropdown here
                            console.log(data);
                        });
                }, 300);
            });
        }
    </script>
    {{-- Quick POST Requirement Modal --}}
    <div id="quickPostModal" class="hidden fixed inset-0 z-[120] bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full overflow-hidden border border-rose-100 animate-fade-in">
            <div class="bg-gradient-to-r from-[#311F54] via-[#4A2D7F] to-[#00898F] px-6 py-4 flex items-center justify-between text-white">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-display text-xl font-bold">Post Your Rent, Buy or Combo Requirement</h3>
                        <span id="qpContextBadge" class="hidden px-2.5 py-0.5 rounded-full bg-white/20 text-white text-[11px] font-semibold"></span>
                    </div>
                    <p class="text-xs text-teal-100 mt-0.5">Added straight to your Event Calendar — get custom quotes from verified sellers</p>
                </div>
                <button type="button" onclick="closeQuickPostModal()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <div class="p-6 max-h-[82vh] overflow-y-auto">
                @guest
                    <div class="text-center py-6 space-y-4">
                        <h4 class="text-lg font-bold text-gray-900">Sign in to Post &amp; Receive Seller Quotes</h4>
                        <p class="text-sm text-gray-600">Post requirements for College Fests, Baby Showers, Sarees, Kurtis, or Jewellery — our Admin verifies &amp; connects top local sellers with you.</p>
                        <div class="flex justify-center gap-3 pt-2">
                            <a href="{{ route('login') }}" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition">Login</a>
                            <a href="{{ route('register') }}" class="px-6 py-2.5 border border-gray-300 text-gray-800 rounded-xl font-semibold text-sm hover:bg-gray-50 transition">Create Free Account</a>
                        </div>
                    </div>
                @else
                    <form id="quickPostForm" action="{{ route('customer.leads.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="lead_type" value="event">
                        <input type="text" name="website_url" value="" class="hidden" tabindex="-1" autocomplete="off">

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Quick Program / Fashion Preset</label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="applyQuickPostPreset('College Cultural Fest Combo (Stage + DJ + LED)', 'Campus / College Program')" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100">College Program</button>
                                <button type="button" onclick="applyQuickPostPreset('Pastel Baby Shower (Jhula + Decor + Saree)', 'Baby Shower Celebration')" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100">Baby Shower</button>
                                <button type="button" onclick="applyQuickPostPreset('Designer Saree, Kurti & Polki Jewellery Set', 'Ladies Fashion Rent/Buy')" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100">Saree &amp; Jewellery</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Requirement Title *</label>
                            <input type="text" name="title" id="qpTitle" required placeholder="e.g., Baby Shower Pastel Jhula & Banarasi Saree in Surat"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-rose-500 outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Category *</label>
                                <select name="items[0][category_id]" id="qpCategoryId" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                                    @foreach (($navModalCategories ?? collect()) as $mc)
                                        <option value="{{ $mc->id }}">{{ $mc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Event Type</label>
                                <select name="event_type" id="qpEventType" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                                    <option value="">Select Event Type</option>
                                    <option value="wedding">Wedding / Reception</option>
                                    <option value="birthday">Birthday Party</option>
                                    <option value="garba">Garba / Navratri</option>
                                    <option value="corporate">Corporate Event</option>
                                    <option value="other">Baby Shower / College / Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Item / Combo Needed *</label>
                                <input type="text" name="items[0][item_name]" id="qpItemName" required placeholder="e.g., Banarasi Saree + Choker Set"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Event Date</label>
                                <input type="date" name="event_date" id="qpEventDate" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Quantity *</label>
                                <input type="number" name="items[0][quantity]" id="qpQuantity" value="1" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">City / Area *</label>
                                <input type="text" name="location" id="qpLocation" value="Surat, Gujarat" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Requirement Details (Min 20 chars) *</label>
                            <textarea name="description" id="qpDescription" rows="2" required minlength="20" placeholder="Describe preferred size, color, delivery locality, or Rent vs Buy preference..."
                                class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-sm"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Your Name *</label>
                                <input type="text" name="contact_name" value="{{ auth()->user()->name }}" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Phone Number *</label>
                                <input type="tel" name="contact_phone" value="{{ auth()->user()->phone ?? '9898112233' }}" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                            </div>
                        </div>

                        <div class="p-3 bg-blue-50 rounded-xl border border-blue-100 flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-gray-700">Verify: <strong>{{ request()->hasSession() ? session('math_num1', 3) : 3 }}</strong> + <strong>{{ request()->hasSession() ? session('math_num2', 4) : 4 }}</strong> = ?</span>
                            <input type="number" name="math_answer" required placeholder="Answer" class="w-24 px-3 py-1.5 border border-gray-300 rounded-lg text-sm bg-white">
                        </div>

                        <div id="quickPostMsg" class="hidden text-xs font-semibold p-3 rounded-xl"></div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                            <a id="qpFullFormLink" href="{{ route('customer.leads.create', ['lead_type' => 'event']) }}"
                                class="text-xs font-semibold text-[#00898F] hover:underline">
                                Need multiple items? Full Form →
                            </a>
                            <div class="flex items-center gap-2 ml-auto">
                                <button type="button" onclick="closeQuickPostModal()" class="px-4 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700">Cancel</button>
                                <button type="submit" id="quickPostSubmitBtn" class="px-6 py-2.5 bg-gradient-to-r from-[#311F54] to-[#00898F] hover:opacity-95 text-white rounded-xl text-sm font-bold shadow-md">
                                    Submit &amp; Save to Calendar →
                                </button>
                            </div>
                        </div>
                    </form>
                @endguest
            </div>
        </div>
    </div>

    <script>
        function openQuickPostModal(optionsOrTitle = '', presetItem = '') {
            const msg = document.getElementById('quickPostMsg');
            if (msg) {
                msg.classList.add('hidden');
                msg.textContent = '';
            }

            const opts = (optionsOrTitle && typeof optionsOrTitle === 'object')
                ? optionsOrTitle
                : { title: optionsOrTitle || '', itemName: presetItem || '' };

            const badge = document.getElementById('qpContextBadge');
            if (badge) {
                const label = opts.contextLabel || (opts.eventDate ? `Date: ${opts.eventDate}` : '');
                badge.textContent = label;
                badge.classList.toggle('hidden', !label);
            }

            const dateInput = document.getElementById('qpEventDate');
            if (dateInput && opts.eventDate !== undefined) {
                dateInput.value = opts.eventDate || '';
            }

            const fullLink = document.getElementById('qpFullFormLink');
            if (fullLink) {
                const params = new URLSearchParams({ lead_type: 'event' });
                if (opts.eventDate) params.set('event_date', opts.eventDate);
                if (opts.categoryId) params.set('category_id', opts.categoryId);
                if (opts.itemName) params.set('item_name', opts.itemName);
                if (opts.eventType) params.set('event_type', opts.eventType);
                if (opts.location) params.set('location', opts.location);
                fullLink.href = `{{ route('customer.leads.create') }}?${params.toString()}`;
            }

            const catEl = document.getElementById('qpCategoryId');
            if (catEl && opts.categoryId) {
                catEl.value = String(opts.categoryId);
                if (typeof window.syncSelect2 === 'function') {
                    window.syncSelect2(catEl);
                } else {
                    catEl.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            const typeEl = document.getElementById('qpEventType');
            if (typeEl && opts.eventType !== undefined) {
                typeEl.value = opts.eventType || '';
                if (typeof window.syncSelect2 === 'function') {
                    window.syncSelect2(typeEl);
                }
            }

            const locEl = document.getElementById('qpLocation');
            if (locEl && opts.location) {
                locEl.value = opts.location;
            }

            if (opts.title || opts.itemName) {
                applyQuickPostPreset(opts.title || opts.itemName, opts.itemName || opts.title);
            }

            document.getElementById('quickPostModal')?.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeQuickPostModal() {
            document.getElementById('quickPostModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function applyQuickPostPreset(title, item) {
            const t = document.getElementById('qpTitle');
            const i = document.getElementById('qpItemName');
            const d = document.getElementById('qpDescription');
            if (t && title) t.value = title;
            if (i && (item || title)) i.value = item || title;
            if (d && (!d.value || d.value.startsWith('Looking for quotes'))) {
                d.value = `Looking for quotes in Surat for: ${title}. Please share availability and package rates.`;
            }
        }

        document.getElementById('quickPostForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('quickPostSubmitBtn');
            const msg = document.getElementById('quickPostMsg');
            btn.disabled = true;
            btn.textContent = 'Submitting...';

            try {
                const res = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: new FormData(this),
                });
                const data = await res.json();
                msg.classList.remove('hidden');

                if (res.ok && data.success) {
                    msg.className = 'text-xs font-semibold p-3 rounded-xl bg-green-50 text-green-800 border border-green-200';
                    msg.textContent = data.message;
                    const redirectTarget = data.redirect_url;
                    this.reset();
                    setTimeout(() => {
                        closeQuickPostModal();
                        if (redirectTarget) {
                            window.location.href = redirectTarget;
                        }
                    }, 900);
                } else {
                    const errText = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Validation error.');
                    msg.className = 'text-xs font-semibold p-3 rounded-xl bg-red-50 text-red-700 border border-red-200';
                    msg.textContent = errText;
                }
            } catch (err) {
                msg.classList.remove('hidden');
                msg.className = 'text-xs font-semibold p-3 rounded-xl bg-red-50 text-red-700';
                msg.textContent = 'Network error. Please try again.';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Submit & Save to Calendar →';
            }
        });
    </script>

    @stack('scripts')
    @include('partials.select2-scripts')
    <script>
        async function saveCustomerGpsAndGo(lat, lng, targetUrl) {
            try {
                await fetch("{{ route('location.coordinates.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ latitude: lat, longitude: lng })
                });
            } catch (e) {}

            if (targetUrl) {
                window.location.href = targetUrl;
            } else {
                window.location.reload();
            }
        }

        function detectNearbyFromBrowser(mode = 'rent', redirectToRentSearch = true) {
            const label = document.getElementById('navGeoLabel');
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }
            if (label) label.textContent = 'Locating...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    const dest = redirectToRentSearch
                        ? `{{ route('customer.search') }}?mode=${encodeURIComponent(mode)}&lat=${lat}&lng=${lng}&sort_by=nearby`
                        : null;
                    saveCustomerGpsAndGo(lat, lng, dest);
                },
                (err) => {
                    if (label) label.textContent = 'Near Me (GPS)';
                    alert('Please allow location access in your browser to see nearby rental products (' + err.message + ').');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        async function clearCustomerGps(reloadUrl = null) {
            try {
                await fetch("{{ route('location.coordinates.clear') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
            } catch (e) {}
            window.location.href = reloadUrl || window.location.pathname;
        }
    </script>
</body>

</html>
