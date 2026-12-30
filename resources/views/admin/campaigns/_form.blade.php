@csrf
<!-- If editing, add the PUT method -->
@if(isset($campaign))
    @method('PUT')
@endif

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Campaign Name -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Campaign Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $campaign->name ?? '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none @error('name') border-red-500 @enderror">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Campaign Type <span class="text-red-500">*</span></label>
            <select name="type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('type') border-red-500 @enderror">
                <option value="">Select Type</option>
                @foreach(['Festival', 'Seasonal', 'Flash Sale', 'Weekend Offer'] as $type)
                    <option value="{{ $type }}" {{ old('type', $campaign->type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('status') border-red-500 @enderror">
                @foreach(['draft', 'scheduled', 'active', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ old('status', $campaign->status ?? 'draft') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Discount Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Type <span class="text-red-500">*</span></label>
            <select name="discount_type" id="discount_type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('discount_type') border-red-500 @enderror">
                @foreach(['Percentage', 'Fixed Amount', 'Free Delivery'] as $dtype)
                    <option value="{{ $dtype }}" {{ old('discount_type', $campaign->discount_type ?? '') == $dtype ? 'selected' : '' }}>{{ $dtype }}</option>
                @endforeach
            </select>
            @error('discount_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Discount Value -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Value</label>
            <div class="relative">
                <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', $campaign->discount_value ?? '') }}"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('discount_value') border-red-500 @enderror">
                <span class="absolute right-3 top-2.5 text-gray-500 text-sm">%</span>
            </div>
            @error('discount_value') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date', isset($campaign) ? $campaign->start_date->format('Y-m-d') : '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('start_date') border-red-500 @enderror">
            @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- End Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" value="{{ old('end_date', isset($campaign) ? $campaign->end_date->format('Y-m-d') : '') }}" required
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('end_date') border-red-500 @enderror">
            @error('end_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Target Cities -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Target Cities</label>
        <input type="text" name="target_cities" value="{{ old('target_cities', $campaign->target_cities ?? '') }}" placeholder="e.g., Surat, Mumbai, Ahmedabad"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('target_cities') border-red-500 @enderror">
        @error('target_cities') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none @error('description') border-red-500 @enderror">{{ old('description', $campaign->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Banner Image Upload -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Banner Image</label>
        <p class="text-xs text-gray-500 mb-2">Recommended size: 1200x400px. Max size: 2MB. Formats: JPG, PNG, WEBP</p>

        <!-- Current Image Preview (Edit Mode) -->
        @if(isset($campaign) && $campaign->banner_image)
            <div id="current-image-container" class="mb-4 relative inline-block">
                <img src="{{ asset('media/' . ltrim($campaign->banner_image, '/')) }}"
                     alt="Current Banner"
                     class="max-w-md h-auto rounded-lg border-2 border-gray-200 shadow-sm">

                <!-- Remove Button -->
                <button type="button"
                        onclick="removeCurrentImage()"
                        class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-lg transition-all duration-200 transform hover:scale-110"
                        title="Remove current image">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Hidden input to mark for deletion -->
                <input type="hidden" name="remove_banner" id="remove_banner" value="0">
            </div>
        @endif

        <!-- New Image Preview -->
        <div id="new-image-preview" class="mb-4 relative hidden">
            <img id="preview-img" src="" alt="Preview" class="max-w-md h-auto rounded-lg border-2 border-blue-300 shadow-sm">

            <!-- Remove New Image Button -->
            <button type="button"
                    onclick="removeNewImage()"
                    class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-lg transition-all duration-200 transform hover:scale-110"
                    title="Remove new image">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- File Input -->
        <div class="mt-2">
            <input type="file"
                   name="banner_image"
                   id="banner_image"
                   accept="image/jpeg,image/png,image/jpg,image/webp"
                   class="hidden"
                   onchange="previewImage(event)">

            <label for="banner_image"
                   class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg cursor-pointer transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Choose Banner Image
            </label>

            <p id="file-name" class="mt-2 text-sm text-gray-600"></p>
        </div>

        @error('banner_image')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Actions -->
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.campaigns.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition shadow-sm">
            {{ isset($campaign) ? 'Update Campaign' : 'Create Campaign' }}
        </button>
    </div>
</div>

<script>
// Preview new image upload
function previewImage(event) {
    const file = event.target.files[0];
    const fileName = document.getElementById('file-name');
    const previewContainer = document.getElementById('new-image-preview');
    const previewImg = document.getElementById('preview-img');

    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB');
            event.target.value = '';
            return;
        }

        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Please select a valid image file (JPG, PNG, or WEBP)');
            event.target.value = '';
            return;
        }

        // Show file name
        fileName.textContent = file.name;

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

// Remove new image
function removeNewImage() {
    const fileInput = document.getElementById('banner_image');
    const previewContainer = document.getElementById('new-image-preview');
    const fileName = document.getElementById('file-name');

    fileInput.value = '';
    previewContainer.classList.add('hidden');
    fileName.textContent = '';
}

// Remove current image (edit mode)
function removeCurrentImage() {
    if (confirm('Are you sure you want to remove the current banner image?')) {
        const container = document.getElementById('current-image-container');
        const removeInput = document.getElementById('remove_banner');

        container.classList.add('hidden');
        removeInput.value = '1';
    }
}
</script>
