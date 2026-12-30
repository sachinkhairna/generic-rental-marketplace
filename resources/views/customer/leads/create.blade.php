@extends('layouts.customer')

@section('title', 'Post Your Requirement')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Post Your Requirement</h1>
            <p class="text-gray-500 mt-2">Tell us what you need, and matching vendors will send you quotes.</p>
        </div>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('customer.leads.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-lg border border-gray-200" id="leadForm">
            @csrf

            {{-- Lead Type --}}
            @php
                $initialLeadType = old('lead_type', request('lead_type', 'product_rental'));
                $initialEventType = old('event_type', request('event_type'));
                $initialEventDate = old('event_date', request('event_date'));
                $initialLocation = old('location', request('location'));
            @endphp
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Requirement Type <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="lead_type" value="product_rental" class="peer sr-only" {{ $initialLeadType === 'product_rental' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center">
                            <div class="font-semibold text-sm">Product Rental</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="lead_type" value="event" class="peer sr-only" {{ $initialLeadType === 'event' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center">
                            <div class="font-semibold text-sm">Event Requirement</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="lead_type" value="service" class="peer sr-only" {{ $initialLeadType === 'service' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 transition text-center">
                            <div class="font-semibold text-sm">Service</div>
                        </div>
                    </label>
                </div>
                @error('lead_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Title --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Requirement Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', request('item_name') ? request('item_name') . ' Requirement' : '') }}" placeholder="e.g., Wedding Reception in Vesu" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('title') border-red-500 @enderror">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Event Details (shown for event type) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6" id="eventDetails">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Type</label>
                    <select name="event_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('event_type') border-red-500 @enderror">
                        <option value="">Select Event</option>
                        @foreach(['wedding' => 'Wedding', 'birthday' => 'Birthday', 'corporate' => 'Corporate', 'garba' => 'Garba/Navratri', 'other' => 'Other'] as $val => $label)
                            <option value="{{ $val }}" {{ $initialEventType == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('event_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Date</label>
                    <input type="date" name="event_date" value="{{ $initialEventDate }}" min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('event_date') border-red-500 @enderror">
                    @error('event_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Guest Count</label>
                    <input type="number" name="guest_count" value="{{ old('guest_count') }}" min="1" placeholder="e.g., 500"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('guest_count') border-red-500 @enderror">
                    @error('guest_count') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Location --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location (City/Area) <span class="text-red-500">*</span></label>
                    <input type="text" name="location" value="{{ $initialLocation }}" placeholder="e.g., Vesu, Surat" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('location') border-red-500 @enderror">
                    @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode') }}" placeholder="e.g., 395007" maxlength="10"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('pincode') border-red-500 @enderror">
                    @error('pincode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Budget --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Budget Min (₹)</label>
                    <input type="number" name="budget_min" value="{{ old('budget_min') }}" min="0" placeholder="e.g., 50000"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('budget_min') border-red-500 @enderror">
                    @error('budget_min') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Budget Max (₹)</label>
                    <input type="number" name="budget_max" value="{{ old('budget_max') }}" min="0" placeholder="e.g., 75000"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('budget_max') border-red-500 @enderror">
                    @error('budget_max') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required placeholder="Describe your overall requirement..."
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Requirement Items (Dynamic) --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-700">What do you need? <span class="text-red-500">*</span></label>
                    <button type="button" onclick="addItem()" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Item
                    </button>
                </div>

                <div id="itemsContainer" class="space-y-4">
                    {{-- Items will be added here dynamically --}}
                </div>

                @error('items') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                @error('items.*.item_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Contact Details --}}
            <div class="border-t pt-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4">Contact Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Name <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_name" value="{{ old('contact_name', auth()->user()->name ?? '') }}" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('contact_name') border-red-500 @enderror">
                        @error('contact_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="10-digit mobile number" required maxlength="20"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('contact_phone') border-red-500 @enderror">
                        @error('contact_phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', auth()->user()->email ?? '') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('contact_email') border-red-500 @enderror">
                        @error('contact_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

                       {{-- 🤖 Honeypot Field (Hidden from humans, catches bots) --}}
            <input type="text" name="website_url" value="" class="hidden" tabindex="-1" autocomplete="off">

            {{-- Simple Math Question (Free bot protection) --}}
            <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Quick Verification: What is <strong>{{ session('math_num1') }}</strong> + <strong>{{ session('math_num2') }}</strong>? <span class="text-red-500">*</span>
                </label>
                <input type="number" name="math_answer" required
                       class="w-full md:w-1/3 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('math_answer') border-red-500 @enderror"
                       placeholder="Enter the sum">
                @error('math_answer') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                Post Requirement & Get Quotes
            </button>
            <p class="text-xs text-center text-gray-500 mt-3">Free to post. Matching vendors will send quotes within hours.</p>
            <p class="text-xs text-center text-gray-500 mt-3">Free to post. Matching vendors will send quotes within hours.</p>
        </form>
    </div>

    {{-- Item Template (hidden) --}}
    <template id="itemTemplate">
        <div class="item-card bg-gray-50 p-4 rounded-lg border border-gray-200 relative" data-index="__INDEX__">
            <button type="button" onclick="removeItem(this)" class="absolute top-2 right-2 text-red-500 hover:text-red-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="items[__INDEX__][category_id]" required onchange="updateSubcategories(this)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" data-subcategories='@json($cat->children)'>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Subcategory</label>
                    <select name="items[__INDEX__][subcategory_id]" class="subcategory-select w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Subcategory</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Item Name <span class="text-red-500">*</span></label>
                    <input type="text" name="items[__INDEX__][item_name]" required placeholder="e.g., Plastic Chairs"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="items[__INDEX__][quantity]" required min="1" value="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Unit</label>
                    <input type="text" name="items[__INDEX__][unit]" placeholder="e.g., pieces, days"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Est. Price ()</label>
                    <input type="number" name="items[__INDEX__][estimated_price]" min="0" placeholder="Optional"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Specifications</label>
                    <input type="text" name="items[__INDEX__][specifications]" placeholder="Color, size, etc."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
        </div>
    </template>

    <script>
        let itemIndex = 0;

        function addItem() {
            const template = document.getElementById('itemTemplate').innerHTML;
            const container = document.getElementById('itemsContainer');
            const html = template.replace(/__INDEX__/g, itemIndex);
            container.insertAdjacentHTML('beforeend', html);
            itemIndex++;
        }

        function removeItem(btn) {
            const card = btn.closest('.item-card');
            if (document.querySelectorAll('.item-card').length > 1) {
                card.remove();
            } else {
                alert('At least one item is required.');
            }
        }

        function updateSubcategories(select) {
            const option = select.options[select.selectedIndex];
            const subcategorySelect = select.closest('.item-card').querySelector('.subcategory-select');
            const subcategories = option.dataset.subcategories ? JSON.parse(option.dataset.subcategories) : [];

            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            subcategories.forEach(sub => {
                subcategorySelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
            });
            if (window.syncSelect2) window.syncSelect2(subcategorySelect);
        }

        // Add first item on load (pre-fill category & item_name if launched from Calendar Suggested Item)
        document.addEventListener('DOMContentLoaded', () => {
            addItem();
            const prefillCatId = @json((string) request('category_id', ''));
            const prefillItemName = @json((string) request('item_name', ''));
            const firstCard = document.querySelector('#itemsContainer .item-card');
            if (firstCard) {
                if (prefillCatId) {
                    const catSelect = firstCard.querySelector('select[name*="[category_id]"]');
                    if (catSelect) {
                        catSelect.value = prefillCatId;
                        updateSubcategories(catSelect);
                        if (window.syncSelect2) window.syncSelect2(catSelect);
                    }
                }
                if (prefillItemName) {
                    const itemInput = firstCard.querySelector('input[name*="[item_name]"]');
                    if (itemInput) itemInput.value = prefillItemName;
                }
            }
        });

        // Show/hide event details based on lead type
        document.querySelectorAll('input[name="lead_type"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                const eventDetails = document.getElementById('eventDetails');
                if (e.target.value === 'event') {
                    eventDetails.style.display = 'grid';
                } else {
                    eventDetails.style.display = 'none';
                }
            });
        });
    </script>
@endsection
