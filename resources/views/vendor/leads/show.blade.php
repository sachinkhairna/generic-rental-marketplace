@extends('layouts.vendor')

@section('title', 'Requirement Details - ' . $lead->title)

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('vendor.leads.index') }}" class="hover:text-blue-600 transition">
                ← Back to Requirements
            </a>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Lead Details --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Lead Info Card --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-start justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $lead->title }}</h1>
                            <p class="text-sm text-gray-500 mt-1">
                                Posted {{ $lead->created_at->format('d M Y') }} •
                                {{ $lead->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full
                                {{ $matchScore >= 70 ? 'bg-green-100 text-green-700' : ($matchScore >= 40 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                <div>
                                    <p class="text-xl font-bold">{{ $matchScore }}%</p>
                                    <p class="text-xs">Match</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        {{-- Key Details Grid --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">Location</p>
                                <p class="font-semibold text-gray-900 text-sm">{{ $lead->location }}</p>
                            </div>
                            @if($lead->event_date)
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">Event Date</p>
                                <p class="font-semibold text-gray-900 text-sm">{{ $lead->event_date->format('d M Y') }}</p>
                            </div>
                            @endif
                            @if($lead->guest_count)
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">Guests</p>
                                <p class="font-semibold text-gray-900 text-sm">{{ $lead->guest_count }}</p>
                            </div>
                            @endif
                            @if($lead->budget_min && $lead->budget_max)
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">Budget</p>
                                <p class="font-semibold text-gray-900 text-sm">₹{{ number_format($lead->budget_min) }} - ₹{{ number_format($lead->budget_max) }}</p>
                            </div>
                            @endif
                        </div>

                        {{-- Description --}}
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Customer's Description</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $lead->description }}</p>
                        </div>

                        {{-- Items Required --}}
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-3">Items Required</h3>
                            <div class="space-y-3">
                                @foreach($lead->items as $item)
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">{{ $item->item_name }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Category: {{ $item->category->name ?? 'N/A' }}
                                                @if($item->specifications)
                                                    • {{ $item->specifications }}
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right ml-4">
                                            <p class="font-bold text-gray-900">{{ $item->quantity }} {{ $item->unit }}</p>
                                            @if($item->estimated_price)
                                                <p class="text-xs text-gray-500">Est. ₹{{ number_format($item->estimated_price) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quote Submission Form --}}
                <div class="bg-white rounded-xl shadow-sm border-2 border-blue-200 overflow-hidden">
                    <div class="bg-blue-50 px-6 py-4 border-b border-blue-200">
                        <h2 class="text-lg font-bold text-blue-900">Submit Your Quote</h2>
                        <p class="text-sm text-blue-700 mt-1">Provide your best price and proposal to win this customer</p>
                    </div>

                    <form action="{{ route('vendor.leads.submitQuote', $lead->id) }}" method="POST" class="p-6 space-y-6" id="quoteForm">
                        @csrf

                        {{-- Quote Items --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-3">
                                Quote Breakdown <span class="text-red-500">*</span>
                            </label>
                            <div id="quoteItemsContainer" class="space-y-3">
                                @foreach($lead->items as $index => $item)
                                    <div class="quote-item p-4 bg-gray-50 rounded-lg border border-gray-200">
                                        <input type="hidden" name="quote_items[{{ $index }}][lead_item_id]" value="{{ $item->id }}">

                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Item Description</label>
                                                <input type="text" name="quote_items[{{ $index }}][item_description]"
                                                       value="{{ $item->item_name }}" required
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Quantity</label>
                                                <input type="number" name="quote_items[{{ $index }}][quantity]"
                                                       value="{{ $item->quantity }}" required min="1"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Unit Price (₹)</label>
                                                <input type="number" name="quote_items[{{ $index }}][unit_price]"
                                                       value="{{ $item->estimated_price ?? 0 }}" required min="0" step="0.01"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                                       onchange="calculateTotal()">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Total Amount --}}
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-semibold text-blue-900">Total Quote Amount</label>
                                <div class="flex items-center">
                                    <span class="text-2xl font-bold text-blue-900 mr-2">₹</span>
                                    <input type="number" name="total_amount" id="totalAmount"
                                           value="0" required min="0" step="0.01"
                                           class="w-40 px-3 py-2 border border-blue-300 rounded-lg text-lg font-bold text-blue-900 focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                            </div>
                            <p class="text-xs text-blue-700 mt-2">💡 Tip: Competitive pricing increases your chances of winning</p>
                        </div>

                        {{-- Proposal --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Your Proposal / Message to Customer <span class="text-red-500">*</span>
                            </label>
                            <textarea name="proposal" rows="4" required minlength="20"
                                      placeholder="Describe what's included in your quote, your experience, delivery terms, etc. (min 20 characters)"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                            <p class="text-xs text-gray-500 mt-1">Be specific about what's included to build customer trust</p>
                        </div>

                        {{-- Valid Until --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Quote Valid Until <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="valid_until" required
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                                   class="w-full md:w-1/3 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-xs text-gray-500 mt-1">How long is this quote valid? (1-30 days)</p>
                        </div>

                        {{-- Important Notes --}}
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                            <div class="flex">
                                <svg class="w-5 h-5 text-amber-600 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div class="text-sm text-amber-800">
                                    <p class="font-semibold mb-1">Important Notes:</p>
                                    <ul class="list-disc list-inside space-y-1 text-xs">
                                        <li>Your contact details are hidden until the customer accepts your quote</li>
                                        <li>You can only submit one quote per requirement</li>
                                        <li>Once accepted, you'll be notified to complete the booking</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('vendor.leads.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-md flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Submit Quote
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Sidebar: Customer Info (Masked) --}}
            <div class="space-y-6">
                {{-- Customer Info --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Customer Info</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Name</p>
                            <p class="font-medium text-gray-900">{{ $lead->customer->name ?? 'Customer' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Phone</p>
                            <p class="font-medium text-gray-400 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Hidden until accepted
                            </p>
                        </div>
                        @if($lead->contact_email)
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="font-medium text-gray-400 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Hidden until accepted
                            </p>
                        </div>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500 flex items-start gap-1">
                            <svg class="w-4 h-4 text-green-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            This customer has been verified. Contact details will be revealed only if they accept your quote.
                        </p>
                    </div>
                </div>

                {{-- Your Stats --}}
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-6 rounded-xl text-white">
                    <h3 class="font-bold mb-3">Your Quote Stats</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-blue-100">Quotes Sent</span>
                            <span class="font-bold">12</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-100">Accepted</span>
                            <span class="font-bold">4</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-100">Win Rate</span>
                            <span class="font-bold">33%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate total amount
        function calculateTotal() {
            const unitPriceInputs = document.querySelectorAll('input[name*="[unit_price]"]');
            const quantityInputs = document.querySelectorAll('input[name*="[quantity]"]');
            let total = 0;

            unitPriceInputs.forEach((input, index) => {
                const price = parseFloat(input.value) || 0;
                const qty = parseFloat(quantityInputs[index].value) || 0;
                total += price * qty;
            });

            document.getElementById('totalAmount').value = total.toFixed(2);
        }

        // Run on load
        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>
@endsection
