@csrf
@if(isset($tier))
    @method('PUT')
@endif

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Tier Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tier Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $tier->name ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Discount Percentage --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Percentage (%) <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" name="discount_percentage" value="{{ old('discount_percentage', $tier->discount_percentage ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition @error('discount_percentage') border-red-500 @enderror">
            @error('discount_percentage')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Min Bookings --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Bookings <span class="text-red-500">*</span></label>
            <input type="number" name="min_bookings" value="{{ old('min_bookings', $tier->min_bookings ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition @error('min_bookings') border-red-500 @enderror">
            @error('min_bookings')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Max Bookings --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Bookings <span class="text-gray-400 font-normal">(Leave blank for unlimited)</span></label>
            <input type="number" name="max_bookings" value="{{ old('max_bookings', $tier->max_bookings ?? '') }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition @error('max_bookings') border-red-500 @enderror">
            @error('max_bookings')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Benefits --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Benefits / Perks <span class="text-red-500">*</span></label>
            <textarea name="benefits" rows="4" required
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition @error('benefits') border-red-500 @enderror"
                      placeholder="e.g., 10% discount, Priority support, Free delivery on orders above ₹500">{{ old('benefits', $tier->benefits ?? '') }}</textarea>
            @error('benefits')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Is Active --}}
        <div class="md:col-span-2">
            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $tier->is_active ?? true) ? 'checked' : '' }}
                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                    Active Tier
                </label>
            </div>
            <p class="mt-1 text-xs text-gray-500">Inactive tiers won't be assigned to customers automatically.</p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
        <a href="{{ route('admin.growth.loyalty') }}"
           class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
            Cancel
        </a>
        <button type="submit"
                class="px-6 py-2.5 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition shadow-sm">
            {{ isset($tier) ? 'Update Tier' : 'Create Tier' }}
        </button>
    </div>
</div>
