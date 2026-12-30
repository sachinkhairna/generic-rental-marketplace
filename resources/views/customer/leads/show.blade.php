@extends('layouts.customer')

@section('title', $lead->title)

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <nav class="text-sm text-gray-500">
                <a href="{{ route('customer.home') }}" class="hover:text-blue-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('customer.leads.index') }}" class="hover:text-blue-600">My Requirements</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 font-medium">{{ $lead->title }}</span>
            </nav>
            <a href="{{ route('customer.calendar.index', ['month' => ($lead->event_date ?? $lead->created_at)->format('Y-m')]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F3F0FA] text-[#311F54] hover:bg-[#311F54] hover:text-white text-xs font-bold transition whitespace-nowrap">
                View on Event Calendar →
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Lead Details --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $lead->title }}</h1>
                            <p class="text-sm text-gray-500 mt-1">Posted on {{ $lead->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $lead->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($lead->status) }}
                        </span>
                    </div>

                    @if($lead->event_type)
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-500">Event Type</p>
                                <p class="font-semibold text-sm capitalize">{{ $lead->event_type }}</p>
                            </div>
                            @if($lead->event_date)
                            <div>
                                <p class="text-xs text-gray-500">Event Date</p>
                                <p class="font-semibold text-sm">{{ $lead->event_date->format('d M Y') }}</p>
                            </div>
                            @endif
                            @if($lead->guest_count)
                            <div>
                                <p class="text-xs text-gray-500">Guests</p>
                                <p class="font-semibold text-sm">{{ $lead->guest_count }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-xs text-gray-500">Location</p>
                                <p class="font-semibold text-sm">{{ $lead->location }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-700">{{ $lead->description }}</p>
                    </div>

                    @if($lead->budget_min || $lead->budget_max)
                        <div class="mb-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Budget</h3>
                            <p class="text-gray-700">
                                ₹{{ number_format($lead->budget_min ?? 0) }} - ₹{{ number_format($lead->budget_max ?? 0) }}
                            </p>
                        </div>
                    @endif

                    <div>
                        <h3 class="font-semibold text-gray-900 mb-3">Items Required</h3>
                        <div class="space-y-2">
                            @foreach($lead->items as $item)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item->item_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->category->name }} @if($item->subcategory) > {{ $item->subcategory->name }} @endif</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">{{ $item->quantity }} {{ $item->unit }}</p>
                                        @if($item->estimated_price)
                                            <p class="text-xs text-gray-500">Est. ₹{{ number_format($item->estimated_price) }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Quotes Section --}}
                @if($lead->quotes->count() > 0)
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Vendor Quotes ({{ $lead->quotes->count() }})</h2>

                        <div class="space-y-4">
                            @foreach($lead->quotes->sortByDesc('match_score') as $quote)
                                <div class="border-2 {{ $quote->status === 'accepted' ? 'border-green-500 bg-green-50' : 'border-gray-200' }} rounded-lg p-4">
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $quote->vendor->name ?? 'Vendor' }}</h3>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded">
                                                    {{ $quote->match_score }}% Match
                                                </span>
                                                <span class="text-xs {{ $quote->status === 'accepted' ? 'text-green-600' : ($quote->status === 'rejected' ? 'text-red-600' : 'text-gray-500') }}">
                                                    {{ ucfirst($quote->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-2xl font-bold text-gray-900">₹{{ number_format($quote->total_amount) }}</p>
                                            @if($quote->valid_until)
                                                <p class="text-xs text-gray-500">Valid till {{ $quote->valid_until->format('d M Y') }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($quote->proposal)
                                        <div class="mb-3 p-3 bg-white rounded">
                                            <p class="text-sm text-gray-700">{{ $quote->proposal }}</p>
                                        </div>
                                    @endif

                                    @if($quote->items->count() > 0)
                                        <div class="mb-3">
                                            <p class="text-xs font-semibold text-gray-700 mb-2">Quote Breakdown:</p>
                                            <div class="space-y-1">
                                                @foreach($quote->items as $qItem)
                                                    <div class="flex justify-between text-sm">
                                                        <span class="text-gray-600">{{ $qItem->item_description }} ({{ $qItem->quantity }})</span>
                                                        <span class="font-medium">₹{{ number_format($qItem->total_price) }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($quote->status === 'pending')
                                        <form action="{{ route('customer.leads.acceptQuote', [$lead->id, $quote->id]) }}" method="POST" onsubmit="return confirm('Accept this quote? This will reject all other quotes.')">
                                            @csrf
                                            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                                                Accept This Quote
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-xl text-center">
                        <p class="text-yellow-800 font-medium">No quotes yet. Matching vendors will send quotes soon!</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Your Contact Info</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-500">Name</p>
                            <p class="font-medium">{{ $lead->contact_name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Phone</p>
                            <p class="font-medium">{{ $lead->contact_phone }}</p>
                        </div>
                        @if($lead->contact_email)
                        <div>
                            <p class="text-gray-500">Email</p>
                            <p class="font-medium">{{ $lead->contact_email }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-xs text-gray-500">
                            Your phone number is hidden from vendors until you accept a quote.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
