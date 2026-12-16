@csrf
@if(isset($ad))
    @method('PUT')
@endif

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Advertiser (Vendor or Platform) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Advertiser</label>
            <select name="vendor_id" id="vendor_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('vendor_id') border-red-500 @enderror">
                <option value="">Platform / Self (Owner)</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $ad->vendor_id ?? '') == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->name }}
                    </option>
                @endforeach
            </select>
            @error('vendor_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-gray-500">Leave as "Platform" for owner-run advertisements.</p>
        </div>

        <!-- Ad Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Advertisement Type <span class="text-red-500">*</span></label>
            <select name="type" id="ad_type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('type') border-red-500 @enderror">
                @foreach(['Homepage Banner', 'Category Banner', 'Featured Product', 'Featured Vendor', 'Search Promotion', 'Campaign'] as $type)
                    <option value="{{ $type }}" {{ old('type', $ad->type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Title -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Ad Title / Campaign Name <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $ad->title ?? '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('title') border-red-500 @enderror">
            @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Target Category (Conditional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Target Category (If applicable)</label>
            <select name="target_category_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('target_category_id') border-red-500 @enderror">
                <option value="">None</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('target_category_id', $ad->target_category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Target Product (Conditional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Target Product (If applicable)</label>
            <select name="target_product_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('target_product_id') border-red-500 @enderror">
                <option value="">None</option>
                @foreach($products as $prod)
                    <option value="{{ $prod->id }}" {{ old('target_product_id', $ad->target_product_id ?? '') == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date', isset($ad) ? $ad->start_date->format('Y-m-d') : '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('start_date') border-red-500 @enderror">
            @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- End Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" value="{{ old('end_date', isset($ad) ? $ad->end_date->format('Y-m-d') : '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('end_date') border-red-500 @enderror">
            @error('end_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Amount -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₹)</label>
            <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount', $ad->amount ?? '') }}" 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('amount') border-red-500 @enderror">
            @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-gray-500">Leave as 0 for internal/platform advertisements.</p>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('status') border-red-500 @enderror">
                @foreach(['draft', 'pending', 'active', 'expired', 'rejected'] as $status)
                    <option value="{{ $status }}" {{ old('status', $ad->status ?? 'pending') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Image URL -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Banner Image URL (Optional)</label>
            <input type="url" name="image_url" value="{{ old('image_url', $ad->image_url ?? '') }}" placeholder="https://example.com/banner.jpg"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('image_url') border-red-500 @enderror">
            @error('image_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Actions -->
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.advertisements.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition shadow-sm">
            {{ isset($ad) ? 'Update Advertisement' : 'Create Advertisement' }}
        </button>
    </div>
</div>

{{-- JavaScript to auto-set amount to 0 when Platform is selected --}}
<script>
    document.getElementById('vendor_id').addEventListener('change', function() {
        const amountInput = document.getElementById('amount');
        if (this.value === '') {
            amountInput.value = '0';
            amountInput.readOnly = true;
            amountInput.classList.add('bg-gray-100');
        } else {
            amountInput.readOnly = false;
            amountInput.classList.remove('bg-gray-100');
        }
    });

    // Trigger on load in case of edit
    document.addEventListener('DOMContentLoaded', function() {
        const vendorSelect = document.getElementById('vendor_id');
        if (vendorSelect.value === '') {
            const amountInput = document.getElementById('amount');
            amountInput.value = '0';
            amountInput.readOnly = true;
            amountInput.classList.add('bg-gray-100');
        }
    });
</script>