<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Lead;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EventCalendarService
{
    /**
     * Event blueprint checklists mapping event archetypes to recommended category keywords.
     * Reuses existing Categories & Products without needing any extra database table.
     */
    protected const EVENT_BLUEPRINTS = [
        'wedding' => [
            ['key' => 'decor', 'label' => 'Mandap & Stage Decor', 'keywords' => ['decor', 'mandap', 'tent', 'stage', 'lighting']],
            ['key' => 'furniture', 'label' => 'Chairs, Sofas & Tables', 'keywords' => ['furniture', 'chair', 'sofa', 'seating', 'banquet']],
            ['key' => 'camera', 'label' => 'Photography & Drones', 'keywords' => ['camera', 'photo', 'drone', 'video']],
            ['key' => 'audio', 'label' => 'DJ Sound & LED Wall', 'keywords' => ['audio', 'sound', 'dj', 'led', 'visual', 'music']],
            ['key' => 'fashion', 'label' => 'Bridal Sarees & Attire', 'keywords' => ['saree', 'fashion', 'attire', 'lehenga', 'kurti', 'bridal']],
            ['key' => 'jewellery', 'label' => 'Bridal Jewellery Sets', 'keywords' => ['jewel', 'kundan', 'polki']],
            ['key' => 'catering', 'label' => 'Catering & Buffet Setup', 'keywords' => ['catering', 'buffet', 'dining', 'cutlery']],
            ['key' => 'transport', 'label' => 'Baraat Cars & Entry', 'keywords' => ['car', 'vehicle', 'baraat', 'baggi', 'transport']],
        ],
        'baby_shower' => [
            ['key' => 'decor', 'label' => 'Pastel Jhula & Floral Decor', 'keywords' => ['decor', 'jhula', 'backdrop', 'tent']],
            ['key' => 'fashion', 'label' => 'Organza Sarees & Mom Wardrobe', 'keywords' => ['saree', 'fashion', 'kurti', 'attire']],
            ['key' => 'jewellery', 'label' => 'Pearl & Floral Jewellery', 'keywords' => ['jewel', 'polki']],
            ['key' => 'camera', 'label' => 'Maternity Photoshoot & Video', 'keywords' => ['camera', 'photo', 'video']],
            ['key' => 'furniture', 'label' => 'Pastel Seating & Guest Chairs', 'keywords' => ['furniture', 'chair', 'seating']],
        ],
        'college' => [
            ['key' => 'audio', 'label' => 'Line Array DJ & Wireless Mics', 'keywords' => ['audio', 'sound', 'dj', 'led', 'speaker']],
            ['key' => 'decor', 'label' => '24ft Stage, Trussing & Lights', 'keywords' => ['tent', 'stage', 'lighting', 'decor']],
            ['key' => 'camera', 'label' => 'Event Cinema & Drone Coverage', 'keywords' => ['camera', 'drone', 'video']],
            ['key' => 'furniture', 'label' => 'Audience & VIP Seating', 'keywords' => ['furniture', 'chair', 'seating']],
        ],
        'birthday' => [
            ['key' => 'decor', 'label' => 'Theme Backdrop & Lighting', 'keywords' => ['decor', 'tent', 'lighting', 'stage']],
            ['key' => 'audio', 'label' => 'Party Music & Speaker System', 'keywords' => ['audio', 'sound', 'dj', 'speaker']],
            ['key' => 'camera', 'label' => 'Candid Photography Kit', 'keywords' => ['camera', 'photo']],
            ['key' => 'furniture', 'label' => 'Party Tables & Chairs', 'keywords' => ['furniture', 'chair', 'table', 'seating']],
            ['key' => 'catering', 'label' => 'Chafing Dishes & Live Counters', 'keywords' => ['catering', 'buffet', 'dining']],
        ],
        'garba' => [
            ['key' => 'fashion', 'label' => 'Chaniya Choli & Festive Sarees', 'keywords' => ['fashion', 'saree', 'kurti', 'attire']],
            ['key' => 'jewellery', 'label' => 'Oxidized & Kundan Jewellery', 'keywords' => ['jewel', 'kundan']],
            ['key' => 'audio', 'label' => 'Garba Sound & Dhol Audio Setup', 'keywords' => ['audio', 'sound', 'dj', 'speaker']],
            ['key' => 'decor', 'label' => 'Festive Mandap & Fairy Lights', 'keywords' => ['lighting', 'decor', 'tent']],
        ],
        'corporate' => [
            ['key' => 'audio', 'label' => 'P3 LED Wall & Conference PA', 'keywords' => ['audio', 'led', 'visual', 'mic', 'sound']],
            ['key' => 'furniture', 'label' => 'Banquet Tables & Stage Seating', 'keywords' => ['furniture', 'chair', 'table', 'seating']],
            ['key' => 'camera', 'label' => 'Corporate Event Photo & Video', 'keywords' => ['camera', 'photo', 'video']],
            ['key' => 'venue', 'label' => 'Banquet Hall / Party Lawn', 'keywords' => ['property', 'venue', 'hall', 'lawn']],
        ],
    ];

    /**
     * Build the full Event Calendar & Journey dataset directly from existing Leads and Bookings.
     */
    public function buildForCustomer(User $customer, ?string $monthParam = null): array
    {
        $leads = Lead::where('customer_id', $customer->id)
            ->with(['items.category', 'items.subcategory', 'quotes.vendor'])
            ->orderByRaw('COALESCE(event_date, created_at) ASC')
            ->get();

        $bookings = Booking::where('customer_id', $customer->id)
            ->with(['product.category', 'vendor'])
            ->orderBy('start_date')
            ->get();

        $categories = Category::where('is_active', true)->get();

        $usedBookingIds = [];
        $eventCards = collect();

        foreach ($leads as $lead) {
            $eventDate = $lead->event_date
                ? Carbon::parse($lead->event_date)
                : Carbon::parse($lead->created_at);

            $matchedBookings = $this->findMatchedBookings($lead, $bookings, $eventDate, $usedBookingIds);
            foreach ($matchedBookings as $mb) {
                $usedBookingIds[$mb->id] = true;
            }

            $stage = $this->resolveLeadStage($lead, $matchedBookings);
            $suggested = $this->buildSuggestedMissingItems($lead, $matchedBookings, $categories);

            $eventCards->push([
                'kind' => 'lead',
                'id' => 'lead-' . $lead->id,
                'lead' => $lead,
                'title' => $lead->title,
                'date' => $eventDate,
                'date_key' => $eventDate->format('Y-m-d'),
                'has_event_date' => (bool) $lead->event_date,
                'location' => $lead->location,
                'event_type' => $lead->event_type ?: ($lead->lead_type === 'event' ? 'event' : $lead->lead_type),
                'stage' => $stage,
                'quotes_count' => $lead->quotes->count(),
                'accepted_quote' => $lead->quotes->firstWhere('status', 'accepted'),
                'bookings' => $matchedBookings,
                'has_booking_checkmark' => $matchedBookings->isNotEmpty() || $stage['key'] === 'confirmed',
                'suggested_items' => $suggested,
            ]);
        }

        // Also include standalone Bookings (direct Rent/Buy bookings not linked to a Lead window)
        foreach ($bookings as $booking) {
            if (isset($usedBookingIds[$booking->id])) {
                continue;
            }

            $startDate = $booking->start_date
                ? Carbon::parse($booking->start_date)
                : Carbon::parse($booking->created_at);

            $isDoneOrConfirmed = in_array($booking->status, ['confirmed', 'active', 'completed'], true);
            $isCancelled = in_array($booking->status, ['cancelled', 'rejected'], true);

            $stage = match (true) {
                $isCancelled => [
                    'key' => 'rejected',
                    'label' => ucfirst($booking->status),
                    'badge_class' => 'bg-red-100 text-red-700 border-red-200',
                    'pill_class' => 'bg-red-50 text-red-700 border-red-200',
                    'step' => 1,
                ],
                $booking->status === 'completed' => [
                    'key' => 'confirmed',
                    'label' => 'Booking Completed',
                    'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'pill_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    'step' => 3,
                ],
                $isDoneOrConfirmed => [
                    'key' => 'confirmed',
                    'label' => 'Booking Confirmed',
                    'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'pill_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    'step' => 3,
                ],
                default => [
                    'key' => 'booked_pending',
                    'label' => 'Booking Placed (' . ucfirst($booking->status) . ')',
                    'badge_class' => 'bg-teal-100 text-teal-800 border-teal-200',
                    'pill_class' => 'bg-teal-50 text-teal-800 border-teal-200',
                    'step' => 3,
                ],
            };

            $eventCards->push([
                'kind' => 'booking',
                'id' => 'booking-' . $booking->id,
                'lead' => null,
                'booking' => $booking,
                'title' => ($booking->product?->name ?? 'Rental Booking') . ' (' . $booking->booking_number . ')',
                'date' => $startDate,
                'date_key' => $startDate->format('Y-m-d'),
                'has_event_date' => true,
                'location' => $booking->vendor?->city?->name ?? ($booking->delivery_address ?: 'Rental Order'),
                'event_type' => $booking->order_type === 'buy' ? 'Purchase' : 'Rental Booking',
                'stage' => $stage,
                'quotes_count' => 0,
                'accepted_quote' => null,
                'bookings' => collect([$booking]),
                'has_booking_checkmark' => !$isCancelled,
                'suggested_items' => collect(),
            ]);
        }

        $eventCards = $eventCards->sortBy('date_key')->values();

        // Determine active calendar month
        $activeMonth = $this->resolveActiveMonth($monthParam, $eventCards);
        $calendarDays = $this->buildMonthGrid($activeMonth, $eventCards);

        $availableMonths = $eventCards
            ->map(fn ($e) => $e['date']->format('Y-m'))
            ->unique()
            ->values()
            ->map(fn ($ym) => [
                'ym' => $ym,
                'label' => Carbon::createFromFormat('Y-m', $ym)->format('M Y'),
                'count' => $eventCards->filter(fn ($e) => $e['date']->format('Y-m') === $ym)->count(),
            ]);

        $summary = [
            'total_events' => $eventCards->count(),
            'lead_count' => $leads->count(),
            'awaiting_quotes' => $eventCards->whereIn('stage.key', ['submitted', 'quotes_open'])->count(),
            'quotes_received' => $eventCards->where('stage.key', 'quotes_received')->count(),
            'booked_confirmed' => $eventCards->where('has_booking_checkmark', true)->count(),
            'suggested_total' => $eventCards->sum(fn ($e) => $e['suggested_items']->count()),
        ];

        return [
            'events' => $eventCards,
            'activeMonth' => $activeMonth,
            'prevMonth' => $activeMonth->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $activeMonth->copy()->addMonth()->format('Y-m'),
            'calendarDays' => $calendarDays,
            'availableMonths' => $availableMonths,
            'summary' => $summary,
        ];
    }

    protected function resolveActiveMonth(?string $monthParam, Collection $eventCards): Carbon
    {
        if ($monthParam && preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $monthParam . '-01')->startOfMonth();
            } catch (\Throwable $e) {
                // Fall through to default
            }
        }

        $todayMonth = now()->startOfMonth();
        if ($eventCards->contains(fn ($e) => $e['date']->format('Y-m') === $todayMonth->format('Y-m'))) {
            return $todayMonth;
        }

        $upcoming = $eventCards->first(fn ($e) => $e['date']->gte(now()->startOfDay()));
        if ($upcoming) {
            return $upcoming['date']->copy()->startOfMonth();
        }

        $latest = $eventCards->last();
        return $latest ? $latest['date']->copy()->startOfMonth() : $todayMonth;
    }

    protected function buildMonthGrid(Carbon $activeMonth, Collection $eventCards): array
    {
        $eventsByDate = $eventCards->groupBy('date_key');

        $startOfMonth = $activeMonth->copy()->startOfMonth();
        $endOfMonth = $activeMonth->copy()->endOfMonth();
        $gridStart = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $days = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $dateKey = $cursor->format('Y-m-d');
            $dayEvents = $eventsByDate->get($dateKey, collect());

            $days[] = [
                'date' => $dateKey,
                'day_number' => $cursor->day,
                'in_month' => $cursor->month === $activeMonth->month,
                'is_today' => $cursor->isToday(),
                'events' => $dayEvents,
                'has_checkmark' => $dayEvents->contains(fn ($e) => $e['has_booking_checkmark']),
                'suggested_count' => $dayEvents->sum(fn ($e) => $e['suggested_items']->count()),
            ];

            $cursor->addDay();
        }

        return $days;
    }

    protected function findMatchedBookings(
        Lead $lead,
        Collection $bookings,
        Carbon $eventDate,
        array $usedBookingIds
    ): Collection {
        if (!$lead->event_date) {
            return collect();
        }

        $windowStart = $eventDate->copy()->subDays(3)->startOfDay();
        $windowEnd = $eventDate->copy()->addDays(3)->endOfDay();

        return $bookings->filter(function (Booking $b) use ($windowStart, $windowEnd, $usedBookingIds) {
            if (isset($usedBookingIds[$b->id]) || in_array($b->status, ['cancelled', 'rejected'], true)) {
                return false;
            }
            $bStart = $b->start_date ? Carbon::parse($b->start_date) : null;
            $bEnd = $b->end_date ? Carbon::parse($b->end_date) : $bStart;

            if (!$bStart) {
                return false;
            }

            return $bStart->lte($windowEnd) && $bEnd->gte($windowStart);
        })->values();
    }

    protected function resolveLeadStage(Lead $lead, Collection $matchedBookings): array
    {
        if ($lead->moderation_status === 'rejected' || $lead->status === 'cancelled') {
            return [
                'key' => 'rejected',
                'label' => $lead->moderation_status === 'rejected' ? 'Rejected by Admin' : 'Cancelled',
                'badge_class' => 'bg-red-100 text-red-700 border-red-200',
                'pill_class' => 'bg-red-50 text-red-700 border-red-200',
                'step' => 1,
            ];
        }

        $hasAcceptedQuote = $lead->quotes->contains(fn ($q) => $q->status === 'accepted') || $lead->status === 'closed';
        if ($hasAcceptedQuote || $matchedBookings->isNotEmpty()) {
            return [
                'key' => 'confirmed',
                'label' => $matchedBookings->isNotEmpty() ? 'Bookings Confirmed' : 'Quote Accepted',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'pill_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'step' => 3,
            ];
        }

        $quotesCount = $lead->quotes->count();
        if ($quotesCount > 0) {
            return [
                'key' => 'quotes_received',
                'label' => "{$quotesCount} " . ($quotesCount === 1 ? 'Quote Received' : 'Quotes Received'),
                'badge_class' => 'bg-blue-100 text-blue-800 border-blue-200',
                'pill_class' => 'bg-blue-50 text-blue-800 border-blue-200',
                'step' => 2,
            ];
        }

        if ($lead->moderation_status === 'approved' && $lead->status === 'active') {
            return [
                'key' => 'quotes_open',
                'label' => 'Verified • Awaiting Seller Quotes',
                'badge_class' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                'pill_class' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                'step' => 2,
            ];
        }

        return [
            'key' => 'submitted',
            'label' => 'Lead Submitted (Pending Verification)',
            'badge_class' => 'bg-amber-100 text-amber-800 border-amber-200',
            'pill_class' => 'bg-amber-50 text-amber-800 border-amber-200',
            'step' => 1,
        ];
    }

    protected function buildSuggestedMissingItems(Lead $lead, Collection $matchedBookings, Collection $categories): Collection
    {
        $archetype = $this->detectEventArchetype($lead);
        $blueprint = self::EVENT_BLUEPRINTS[$archetype] ?? self::EVENT_BLUEPRINTS['wedding'];

        // Build normalized haystack of everything already covered in this Lead's items & matched Bookings
        $coveredParts = [];
        foreach ($lead->items as $item) {
            $coveredParts[] = strtolower((string) $item->item_name);
            $coveredParts[] = strtolower((string) ($item->category?->name ?? ''));
            $coveredParts[] = strtolower((string) ($item->category?->slug ?? ''));
            $coveredParts[] = strtolower((string) ($item->subcategory?->name ?? ''));
            $coveredParts[] = strtolower((string) ($item->subcategory?->slug ?? ''));
        }
        foreach ($matchedBookings as $booking) {
            $coveredParts[] = strtolower((string) ($booking->product?->name ?? ''));
            $coveredParts[] = strtolower((string) ($booking->product?->category?->name ?? ''));
            $coveredParts[] = strtolower((string) ($booking->product?->category?->slug ?? ''));
        }
        $coveredBlob = implode(' ', array_filter($coveredParts));

        $missing = collect();
        foreach ($blueprint as $slot) {
            $isCovered = false;
            foreach ($slot['keywords'] as $kw) {
                if (str_contains($coveredBlob, $kw)) {
                    $isCovered = true;
                    break;
                }
            }

            if ($isCovered) {
                continue;
            }

            $matchedCategory = $this->matchCategoryForKeywords($categories, $slot['keywords']);
            $suggestedProducts = collect();
            if ($matchedCategory) {
                $catIds = $categories
                    ->filter(fn ($c) => $c->id === $matchedCategory->id || $c->parent_id === $matchedCategory->id)
                    ->pluck('id');

                $suggestedProducts = Product::visibleOnWeb()
                    ->where(function ($q) use ($catIds) {
                        $q->whereIn('category_id', $catIds)->orWhereIn('subcategory_id', $catIds);
                    })
                    ->orderByDesc('is_featured')
                    ->take(2)
                    ->get(['id', 'name', 'slug', 'price_per_unit', 'rental_type', 'images']);
            }

            $missing->push([
                'key' => $slot['key'],
                'label' => $slot['label'],
                'category' => $matchedCategory,
                'products' => $suggestedProducts,
                'browse_url' => $matchedCategory
                    ? route('customer.search', ['category' => $matchedCategory->slug, 'mode' => 'rent'])
                    : route('customer.search', ['q' => $slot['label'], 'mode' => 'rent']),
                'post_url' => route('customer.leads.create', array_filter([
                    'lead_type' => 'event',
                    'event_type' => $lead->event_type,
                    'event_date' => $lead->event_date?->format('Y-m-d'),
                    'category_id' => $matchedCategory?->id,
                    'item_name' => $slot['label'],
                    'location' => $lead->location,
                ])),
            ]);
        }

        return $missing->take(4)->values();
    }

    protected function detectEventArchetype(Lead $lead): string
    {
        $titleLower = strtolower((string) $lead->title . ' ' . (string) $lead->description);

        if (str_contains($titleLower, 'baby') || str_contains($titleLower, 'godh') || str_contains($titleLower, 'shower')) {
            return 'baby_shower';
        }
        if (str_contains($titleLower, 'college') || str_contains($titleLower, 'campus') || str_contains($titleLower, 'fest')) {
            return 'college';
        }
        if (in_array($lead->event_type, ['garba', 'navratri'], true) || str_contains($titleLower, 'garba') || str_contains($titleLower, 'navratri')) {
            return 'garba';
        }
        if ($lead->event_type === 'birthday' || str_contains($titleLower, 'birthday')) {
            return 'birthday';
        }
        if ($lead->event_type === 'corporate' || str_contains($titleLower, 'corporate') || str_contains($titleLower, 'conference')) {
            return 'corporate';
        }

        return 'wedding';
    }

    protected function matchCategoryForKeywords(Collection $categories, array $keywords): ?Category
    {
        // Prefer child categories when exact match, else parent category
        $childMatch = $categories->whereNotNull('parent_id')->first(function (Category $c) use ($keywords) {
            $haystack = strtolower($c->name . ' ' . $c->slug);
            foreach ($keywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    return true;
                }
            }
            return false;
        });

        if ($childMatch) {
            return $childMatch;
        }

        return $categories->first(function (Category $c) use ($keywords) {
            $haystack = strtolower($c->name . ' ' . $c->slug);
            foreach ($keywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    return true;
                }
            }
            return false;
        });
    }
}
