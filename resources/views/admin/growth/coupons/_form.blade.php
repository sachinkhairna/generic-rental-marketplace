@csrf
@if(isset($coupon))
    @method('PUT')
@endif

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Campaign Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $coupon->name ?? '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('name') border-red-500 @enderror">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Coupon Code -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Code <span class="text-gray-400 font-normal">(Leave blank to auto-generate)</span></label>
            <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" placeholder="e.g., DIWALI40" 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none uppercase @error('code') border-red-500 @enderror">
            @error('code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Type <span class="text-red-500">*</span></label>
            <select name="type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('type') border-red-500 @enderror">
                @foreach(['Welcome', 'First Booking', 'Festival', 'Birthday', 'Vendor', 'Custom'] as $type)
                    <option value="{{ $type }}" {{ old('type', $coupon->type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Applicable To -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Applicable Target <span class="text-red-500">*</span></label>
            <select name="applicable_to" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('applicable_to') border-red-500 @enderror">
                @foreach([
                    'all' => 'All Checkouts (Customer + Vendor)',
                    'customer_booking' => 'Customer Bookings & Rentals',
                    'subscription_plan' => 'Vendor Subscription Plans',
                    'advertisement_package' => 'Vendor Advertisement Packages',
                ] as $val => $label)
                    <option value="{{ $val }}" {{ old('applicable_to', $coupon->applicable_to ?? 'all') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('applicable_to') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('status') border-red-500 @enderror">
                @foreach(['draft', 'active', 'scheduled', 'expired', 'disabled'] as $status)
                    <option value="{{ $status }}" {{ old('status', $coupon->status ?? 'draft') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Discount Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Type <span class="text-red-500">*</span></label>
            <select name="discount_type" id="discount_type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('discount_type') border-red-500 @enderror">
                <option value="percentage" {{ old('discount_type', $coupon->discount_type ?? '') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                <option value="fixed_amount" {{ old('discount_type', $coupon->discount_type ?? '') == 'fixed_amount' ? 'selected' : '' }}>Fixed Amount (₹)</option>
                <option value="free_delivery" {{ old('discount_type', $coupon->discount_type ?? '') == 'free_delivery' ? 'selected' : '' }}>Free Delivery</option>
            </select>
            @error('discount_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Discount Value -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Value <span class="text-red-500">*</span></label>
            <div class="relative">
                <input type="number" step="0.01" name="discount_value" id="discount_value" value="{{ old('discount_value', $coupon->discount_value ?? '') }}" 
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('discount_value') border-red-500 @enderror">
                <span id="discount_suffix" class="absolute right-3 top-2.5 text-gray-500 text-sm">%</span>
            </div>
            @error('discount_value') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Min Order Amount -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Order Amount (₹) <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount ?? 0) }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('min_order_amount') border-red-500 @enderror">
            @error('min_order_amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Max Discount Amount -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Max Discount Cap (₹) <span class="text-gray-400 font-normal">(For % discounts)</span></label>
            <input type="number" step="0.01" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount ?? '') }}" 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('max_discount_amount') border-red-500 @enderror">
            @error('max_discount_amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Usage Limit -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Usage Limit <span class="text-gray-400 font-normal">(Leave blank for unlimited)</span></label>
            <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}" 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('usage_limit') border-red-500 @enderror">
            @error('usage_limit') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Per User Limit -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Usage Limit Per User</label>
            <input type="number" min="1" name="per_user_limit" value="{{ old('per_user_limit', $coupon->per_user_limit ?? 1) }}" 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('per_user_limit') border-red-500 @enderror">
            @error('per_user_limit') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Discount Funded By -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Funded By</label>
            <select name="discount_funded_by" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
                <option value="platform" {{ old('discount_funded_by', $coupon->discount_funded_by ?? 'platform') === 'platform' ? 'selected' : '' }}>Platform Funded</option>
                <option value="vendor" {{ old('discount_funded_by', $coupon->discount_funded_by ?? 'platform') === 'vendor' ? 'selected' : '' }}>Vendor Funded (Customer Bookings)</option>
            </select>
        </div>

        <!-- First Order Only -->
        <div class="flex items-center pt-6">
            <input type="checkbox" name="first_order_only" id="first_order_only" value="1"
                   {{ old('first_order_only', $coupon->first_order_only ?? false) ? 'checked' : '' }}
                   class="h-4 w-4 text-purple-600 border-gray-300 rounded">
            <label for="first_order_only" class="ml-2 text-sm font-medium text-gray-700">First order / purchase only</label>
        </div>

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date', isset($coupon) ? $coupon->start_date->format('Y-m-d') : '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('start_date') border-red-500 @enderror">
            @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Expiry Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date <span class="text-red-500">*</span></label>
            <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($coupon) ? $coupon->expiry_date->format('Y-m-d') : '') }}" required 
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('expiry_date') border-red-500 @enderror">
            @error('expiry_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description / Terms</label>
        <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none @error('description') border-red-500 @enderror">{{ old('description', $coupon->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Actions -->
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.growth.coupons') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition shadow-sm">
            {{ isset($coupon) ? 'Update Coupon' : 'Create Coupon' }}
        </button>
    </div>
</div>

<script>
    // Toggle discount suffix based on type
    document.getElementById('discount_type').addEventListener('change', function() {
        const suffix = document.getElementById('discount_suffix');
        const valueInput = document.getElementById('discount_value');
        if (this.value === 'percentage') {
            suffix.textContent = '%';
            valueInput.required = true;
        } else if (this.value === 'fixed_amount') {
            suffix.textContent = '₹';
            valueInput.required = true;
        } else {
            suffix.textContent = '';
            valueInput.required = false;
            valueInput.value = '';
        }
    });
    // Trigger on load
    document.getElementById('discount_type').dispatchEvent(new Event('change'));
</script>