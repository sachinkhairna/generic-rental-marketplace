@extends('layouts.customer')

@section('title', 'Event Calendar & Journey - RentalPro')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8 space-y-6">

        {{-- Top Header + Shared Requirement / Calendar View Switch --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#E6F7F7] text-[#00898F] text-xs font-bold uppercase tracking-wider mb-1.5">
                    Event Journey Dashboard
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-[#1C1C28]">
                    My Event Calendar
                </h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    Track every posted Event Requirement, Seller Quotes, Confirmed Bookings, and Missing Suggested Items in one timeline.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- Shared View Switcher (No duplicate systems — same Event Requirements data) --}}
                <div class="inline-flex rounded-xl bg-white border border-gray-200 p-1 shadow-sm">
                    <a href="{{ route('customer.leads.index') }}"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold text-gray-600 hover:text-[#311F54] transition">
                        List View
                    </a>
                    <a href="{{ route('customer.calendar.index') }}"
                        class="px-3.5 py-2 rounded-lg text-xs font-bold bg-[#311F54] text-white shadow-sm">
                        Calendar View
                    </a>
                </div>

                <button type="button"
                    onclick="openQuickPostModal({ eventDate: '{{ $activeMonth->isSameMonth(now()) ? now()->format('Y-m-d') : $activeMonth->format('Y-m-01') }}' })"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#00898F] hover:bg-[#007378] text-white text-xs sm:text-sm font-bold shadow transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Post Event Requirement
                </button>
            </div>
        </div>

        {{-- KPI Summary Strip --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">All Events &amp; Orders</p>
                <p class="text-2xl font-extrabold text-[#1C1C28] mt-1">{{ $summary['total_events'] }}</p>
            </div>
            <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-sm">
                <p class="text-xs font-semibold text-amber-800 uppercase">Awaiting Quotes</p>
                <p class="text-2xl font-extrabold text-amber-900 mt-1">{{ $summary['awaiting_quotes'] }}</p>
            </div>
            <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-sm">
                <p class="text-xs font-semibold text-blue-800 uppercase">Quotes Received</p>
                <p class="text-2xl font-extrabold text-blue-900 mt-1">{{ $summary['quotes_received'] }}</p>
            </div>
            <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-sm">
                <p class="text-xs font-semibold text-emerald-800 uppercase">Booked / Confirmed</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-1">{{ $summary['booked_confirmed'] }}</p>
            </div>
            <div class="bg-[#F3F0FA] rounded-2xl p-4 border border-purple-200 shadow-sm col-span-2 md:col-span-1">
                <p class="text-xs font-semibold text-[#311F54] uppercase">Suggested Missing</p>
                <p class="text-2xl font-extrabold text-[#311F54] mt-1">{{ $summary['suggested_total'] }}</p>
            </div>
        </div>

        {{-- Interactive Month Calendar Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            {{-- Month Navigation & Event Month Quick-Jumps --}}
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50/70">
                <div class="flex items-center gap-3">
                    <a href="{{ route('customer.calendar.index', ['month' => $prevMonth]) }}"
                        class="p-2 rounded-lg bg-white border border-gray-200 hover:border-[#00898F] text-gray-700 hover:text-[#00898F] transition"
                        aria-label="Previous Month">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h2 class="font-display text-xl font-extrabold text-[#1C1C28] min-w-[160px] text-center">
                        {{ $activeMonth->format('F Y') }}
                    </h2>
                    <a href="{{ route('customer.calendar.index', ['month' => $nextMonth]) }}"
                        class="p-2 rounded-lg bg-white border border-gray-200 hover:border-[#00898F] text-gray-700 hover:text-[#00898F] transition"
                        aria-label="Next Month">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('customer.calendar.index', ['month' => now()->format('Y-m')]) }}"
                        class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:border-[#00898F] transition">
                        Today
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Lead Submitted
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span> Quotes Received
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Booked
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F3F0FA] text-[#311F54] border border-purple-200">
                        <span class="w-2 h-2 rounded-full bg-purple-600"></span> Suggested Items
                    </span>
                </div>
            </div>

            @if ($availableMonths->count() > 0)
                <div class="px-5 py-2.5 border-b border-gray-100 bg-white flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-gray-500">Jump to your event months:</span>
                    @foreach ($availableMonths as $m)
                        <a href="{{ route('customer.calendar.index', ['month' => $m['ym']]) }}"
                            class="px-2.5 py-1 rounded-full font-semibold transition {{ $activeMonth->format('Y-m') === $m['ym'] ? 'bg-[#311F54] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $m['label'] }} ({{ $m['count'] }})
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Weekday Header --}}
            <div class="grid grid-cols-7 border-b border-gray-200 bg-gray-50 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                    <div class="py-2.5">{{ $dayName }}</div>
                @endforeach
            </div>

            {{-- 7-Column Calendar Grid --}}
            <div class="grid grid-cols-7 divide-x divide-y divide-gray-200 bg-white">
                @foreach ($calendarDays as $cell)
                    <div
                        data-calendar-cell="{{ $cell['date'] }}"
                        onclick="selectCalendarDate('{{ $cell['date'] }}', {{ $cell['events']->count() }})"
                        class="min-h-[112px] sm:min-h-[126px] p-2 transition cursor-pointer flex flex-col justify-between {{ $cell['in_month'] ? 'bg-white hover:bg-[#F7F7FA]' : 'bg-gray-50/70 text-gray-400' }} {{ $selectedDate === $cell['date'] ? 'ring-2 ring-inset ring-[#00898F] bg-[#E6F7F7]/40' : '' }}">

                        <div class="flex items-center justify-between gap-1 mb-1">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold {{ $cell['is_today'] ? 'bg-[#00898F] text-white' : ($cell['in_month'] ? 'text-gray-800' : 'text-gray-400') }}">
                                {{ $cell['day_number'] }}
                            </span>
                            <div class="flex items-center gap-1">
                                @if ($cell['has_checkmark'])
                                    <span title="Booking Confirmed" class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 text-emerald-700">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                @endif
                                @if ($cell['suggested_count'] > 0)
                                    <span title="{{ $cell['suggested_count'] }} Suggested Missing Items" class="px-1.5 py-0.5 rounded bg-[#F3F0FA] text-[#311F54] text-[10px] font-bold">
                                        +{{ $cell['suggested_count'] }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-1 flex-1 overflow-hidden">
                            @foreach ($cell['events']->take(2) as $ev)
                                <div class="px-1.5 py-1 rounded border text-[11px] font-semibold truncate {{ $ev['stage']['pill_class'] }}"
                                    title="{{ $ev['title'] }} — {{ $ev['stage']['label'] }}">
                                    @if ($ev['has_booking_checkmark'])
                                        <span class="font-extrabold">✓</span>
                                    @endif
                                    {{ $ev['title'] }}
                                </div>
                            @endforeach
                            @if ($cell['events']->count() > 2)
                                <div class="text-[10px] font-bold text-[#00898F] pl-1">
                                    +{{ $cell['events']->count() - 2 }} more
                                </div>
                            @endif
                        </div>

                        @if ($cell['in_month'] && $cell['date'] >= date('Y-m-d'))
                            <button type="button"
                                onclick="event.stopPropagation(); openQuickPostModal({ eventDate: '{{ $cell['date'] }}' })"
                                class="text-[10px] font-semibold text-[#00898F] hover:text-[#311F54] hover:underline transition mt-1 text-left">
                                + Add event
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ALL EVENTS JOURNEY SECTION (Full Timeline, Quotes, Booking Checkmarks & Suggested Missing Items) --}}
        <div id="allEventsSection" class="space-y-4 pt-2">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-[#1C1C28]">
                        All Events &amp; Booking Journey
                    </h2>
                    <p id="activeDateFilterLabel" class="text-xs sm:text-sm text-gray-500">
                        Showing all {{ $events->count() }} event(s) &amp; rental bookings with quote updates and missing item suggestions.
                    </p>
                </div>
                <button type="button" id="resetDateFilterBtn" onclick="clearCalendarDateFilter()"
                    class="{{ $selectedDate ? '' : 'hidden' }} px-4 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-gray-700 hover:border-[#00898F] hover:text-[#00898F] transition">
                    Show All Events
                </button>
            </div>

            @forelse ($events as $ev)
                <div
                    data-event-card
                    data-event-date="{{ $ev['date_key'] }}"
                    class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden {{ $selectedDate && $selectedDate !== $ev['date_key'] ? 'hidden' : '' }}">

                    {{-- Card Header: Date Pill, Title, Stage Badge, Checkmark --}}
                    <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-[#311F54] text-white flex flex-col items-center justify-center shrink-0 shadow-sm">
                                <span class="text-[10px] uppercase font-bold text-teal-200">{{ $ev['date']->format('M') }}</span>
                                <span class="text-xl font-extrabold leading-none">{{ $ev['date']->format('d') }}</span>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $ev['stage']['badge_class'] }}">
                                        {{ $ev['stage']['label'] }}
                                    </span>
                                    @if ($ev['has_booking_checkmark'])
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-600 text-white">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Booked
                                        </span>
                                    @endif
                                    @if ($ev['suggested_items']->count() > 0)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#F3F0FA] text-[#311F54]">
                                            {{ $ev['suggested_items']->count() }} Suggested Missing
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-display text-lg sm:text-xl font-bold text-[#1C1C28]">
                                    {{ $ev['title'] }}
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                    {{ $ev['has_event_date'] ? $ev['date']->format('D, d M Y') : 'Flexible Date (Posted ' . $ev['date']->format('d M Y') . ')' }}
                                    • {{ ucfirst(str_replace('_', ' ', $ev['event_type'])) }}
                                    • {{ $ev['location'] }}
                                </p>
                            </div>
                        </div>

                        {{-- Step Progress Strip & Action Link --}}
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                            <div class="flex items-center gap-1.5 text-[11px] font-bold">
                                <span class="px-2 py-1 rounded {{ $ev['stage']['step'] >= 1 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-400' }}">1. Lead</span>
                                <span class="text-gray-300">→</span>
                                <span class="px-2 py-1 rounded {{ $ev['stage']['step'] >= 2 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-400' }}">2. Quotes ({{ $ev['quotes_count'] }})</span>
                                <span class="text-gray-300">→</span>
                                <span class="px-2 py-1 rounded {{ $ev['stage']['step'] >= 3 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-400' }}">3. Booked</span>
                            </div>

                            @if ($ev['lead'])
                                <a href="{{ route('customer.leads.show', $ev['lead']->id) }}"
                                    class="px-4 py-2 rounded-xl bg-[#311F54] hover:bg-[#00898F] text-white text-xs font-bold transition text-center">
                                    Open Quotes &amp; Details →
                                </a>
                            @elseif (!empty($ev['booking']))
                                <a href="{{ route('customer.bookings.show', $ev['booking']->id) }}"
                                    class="px-4 py-2 rounded-xl bg-[#311F54] hover:bg-[#00898F] text-white text-xs font-bold transition text-center">
                                    View Booking →
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Card Body: Requested Items, Confirmed Bookings, & Suggested Missing Items --}}
                    <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 bg-[#F7F7FA]/60">

                        {{-- Column 1: Lead Items & Quote Status --}}
                        <div class="space-y-2.5">
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ $ev['lead'] ? 'Requested Event Items' : 'Booking Item' }}
                            </p>
                            @if ($ev['lead'])
                                @forelse ($ev['lead']->items as $item)
                                    <div class="bg-white rounded-xl p-3 border border-gray-200 flex items-center justify-between text-xs">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $item->item_name }}</p>
                                            <p class="text-gray-500">{{ $item->category?->name ?? 'Category' }}</p>
                                        </div>
                                        <span class="font-semibold text-[#311F54]">{{ $item->quantity }} {{ $item->unit ?: 'qty' }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">General event inquiry</p>
                                @endforelse
                            @elseif (!empty($ev['booking']))
                                <div class="bg-white rounded-xl p-3 border border-gray-200 text-xs">
                                    <p class="font-bold text-gray-900">{{ $ev['booking']->product?->name ?? 'Rental Product' }}</p>
                                    <p class="text-gray-500 mt-0.5">Qty: {{ $ev['booking']->quantity }} • ₹{{ number_format($ev['booking']->total_amount) }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Column 2: Bookings & Quote Checkmarks --}}
                        <div class="space-y-2.5">
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                Bookings &amp; Confirmed Checkmarks
                            </p>
                            @forelse ($ev['bookings'] as $bk)
                                <a href="{{ route('customer.bookings.show', $bk->id) }}"
                                    class="block bg-white hover:border-emerald-400 rounded-xl p-3 border border-emerald-200 transition text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-800">
                                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ $bk->product?->name ?? $bk->booking_number }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold capitalize">{{ $bk->status }}</span>
                                    </div>
                                    <p class="text-gray-500 mt-1">
                                        {{ $bk->booking_number }} • {{ $bk->start_date?->format('d M') }}–{{ $bk->end_date?->format('d M') }} • ₹{{ number_format($bk->total_amount) }}
                                    </p>
                                </a>
                            @empty
                                @if ($ev['accepted_quote'])
                                    <div class="bg-white rounded-xl p-3 border border-emerald-200 text-xs">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-800">
                                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Quote Accepted from {{ $ev['accepted_quote']->vendor?->name ?? 'Seller' }}
                                        </span>
                                        <p class="text-gray-500 mt-1">Amount: ₹{{ number_format($ev['accepted_quote']->total_amount) }}</p>
                                    </div>
                                @else
                                    <div class="bg-white rounded-xl p-3 border border-dashed border-gray-300 text-xs text-gray-500">
                                        No confirmed booking yet — review seller quotes or book items directly.
                                    </div>
                                @endif
                            @endforelse
                        </div>

                        {{-- Column 3: Suggested Missing Items (Auto-detected from Lead + Booking coverage) --}}
                        <div class="space-y-2.5">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#311F54]">
                                Suggested Missing Items
                            </p>
                            @if ($ev['suggested_items']->count() > 0)
                                <div class="space-y-2">
                                    @foreach ($ev['suggested_items'] as $sug)
                                        <div class="bg-white rounded-xl p-3 border border-purple-200/80 text-xs">
                                            <div class="flex items-center justify-between gap-2">
                                                <div>
                                                    <span class="inline-block px-2 py-0.5 rounded bg-[#F3F0FA] text-[#311F54] text-[10px] font-bold uppercase mb-1">
                                                        Suggested
                                                    </span>
                                                    <p class="font-bold text-gray-900">{{ $sug['label'] }}</p>
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <a href="{{ $sug['browse_url'] }}"
                                                        class="px-2.5 py-1.5 rounded-lg bg-[#00898F] hover:bg-[#007378] text-white font-bold transition">
                                                        Rent
                                                    </a>
                                                    <button type="button"
                                                        onclick="openQuickPostModal({{ Js::from([
                                                            'title' => $sug['label'] . ' - ' . $ev['title'],
                                                            'itemName' => $sug['label'],
                                                            'categoryId' => $sug['category']?->id,
                                                            'eventDate' => $ev['has_event_date'] ? $ev['date_key'] : '',
                                                            'eventType' => $ev['lead']?->event_type,
                                                            'location' => $ev['location'],
                                                            'contextLabel' => 'Adding Missing Item',
                                                        ]) }})"
                                                        class="px-2.5 py-1.5 rounded-lg border border-gray-300 hover:border-[#311F54] text-gray-700 font-semibold transition">
                                                        + Need
                                                    </button>
                                                </div>
                                            </div>
                                            @if ($sug['products']->count() > 0)
                                                <div class="mt-2 pt-2 border-t border-gray-100 flex flex-wrap gap-2">
                                                    @foreach ($sug['products'] as $sp)
                                                        <a href="{{ route('customer.products.show', $sp->slug) }}"
                                                            class="text-[11px] text-[#00898F] hover:underline font-medium">
                                                            {{ Str::limit($sp->name, 26) }} (₹{{ number_format($sp->price_per_unit) }})
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-white rounded-xl p-3 border border-emerald-200 text-xs text-emerald-800 font-medium">
                                    All core categories for this event are covered.
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center">
                    <h3 class="font-display text-xl font-bold text-gray-900 mb-2">Your Event Calendar is Empty</h3>
                    <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">
                        Post an Event Requirement or book any rental product — your event dates, seller quotes, bookings, and missing-item suggestions will appear here automatically.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <button type="button"
                            onclick="openQuickPostModal({ eventDate: '{{ date('Y-m-d') }}' })"
                            class="px-6 py-3 rounded-xl bg-[#00898F] hover:bg-[#007378] text-white font-bold text-sm transition shadow">
                            Post First Event Requirement
                        </button>
                        <a href="{{ route('customer.search', ['mode' => 'rent']) }}"
                            class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold text-sm hover:bg-gray-50 transition">
                            Browse Rentals
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>

    <script>
        function selectCalendarDate(dateKey, eventCount) {
            document.querySelectorAll('[data-calendar-cell]').forEach((cell) => {
                const isSelected = cell.dataset.calendarCell === dateKey;
                cell.classList.toggle('ring-2', isSelected);
                cell.classList.toggle('ring-inset', isSelected);
                cell.classList.toggle('ring-[#00898F]', isSelected);
            });

            if (eventCount > 0) {
                document.querySelectorAll('[data-event-card]').forEach((card) => {
                    card.classList.toggle('hidden', card.dataset.eventDate !== dateKey);
                });
                const label = document.getElementById('activeDateFilterLabel');
                if (label) label.textContent = `Filtered by date: ${dateKey} (${eventCount} event/booking)`;
                document.getElementById('resetDateFilterBtn')?.classList.remove('hidden');
                document.getElementById('allEventsSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                clearCalendarDateFilter();
                if (dateKey >= '{{ date('Y-m-d') }}') {
                    openQuickPostModal({ eventDate: dateKey });
                }
            }
        }

        function clearCalendarDateFilter() {
            document.querySelectorAll('[data-event-card]').forEach((card) => {
                card.classList.remove('hidden');
            });
            const label = document.getElementById('activeDateFilterLabel');
            if (label) label.textContent = 'Showing all {{ $events->count() }} event(s) & rental bookings with quote updates and missing item suggestions.';
            document.getElementById('resetDateFilterBtn')?.classList.add('hidden');
        }
    </script>
@endsection
