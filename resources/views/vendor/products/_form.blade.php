@csrf
@if (isset($product))
    @method('PUT')
@endif

<!-- 1. Basic Information -->
<div class="card p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Basic Information
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Name <span
                    class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-500 @enderror"
                placeholder="e.g., Premium Wedding Chairs">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category <span
                    class="text-red-500">*</span></label>
            <select name="category_id" id="product_category_id" required
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('category_id') border-red-500 @enderror">
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" data-slug="{{ $category->slug }}"
                        {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rental Type <span
                    class="text-red-500">*</span></label>
            <select name="rental_type" required
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('rental_type') border-red-500 @enderror">
                @foreach (['hourly', 'daily', 'weekly', 'monthly', 'event_based'] as $type)
                    <option value="{{ $type }}"
                        {{ old('rental_type', $product->rental_type ?? '') == $type ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $type)) }}
                    </option>
                @endforeach
            </select>
            @error('rental_type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Listing Mode (Rent / Buy)</label>
            <select name="listing_type"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="rent" {{ old('listing_type', $product->listing_type ?? 'rent') === 'rent' ? 'selected' : '' }}>Rent Only</option>
                <option value="buy" {{ old('listing_type', $product->listing_type ?? 'rent') === 'buy' ? 'selected' : '' }}>Buy / Sell Only</option>
                <option value="both" {{ old('listing_type', $product->listing_type ?? 'rent') === 'both' ? 'selected' : '' }}>Both Rent & Buy</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Program Combo Tag (Optional)</label>
            <select name="combo_tag"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">None (Standard Listing)</option>
                @foreach (['College Program', 'Baby Shower', 'Ladies Fashion Combo', 'Wedding Combo'] as $combo)
                    <option value="{{ $combo }}" {{ old('combo_tag', $product->combo_tag ?? '') === $combo ? 'selected' : '' }}>{{ $combo }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- 2. Pricing & Inventory -->
<div class="card p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Pricing & Inventory
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Offer Price (₹) <span
                    class="text-red-500">*</span></label>
            <input type="number" name="price_per_unit"
                value="{{ old('price_per_unit', $product->price_per_unit ?? '') }}" required step="0.01"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('price_per_unit') border-red-500 @enderror">
            @error('price_per_unit')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Original Price / MRP (₹)</label>
            <input type="number" name="original_price"
                value="{{ old('original_price', $product->original_price ?? '') }}" step="0.01" placeholder="Optional strike-through price"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Buy / Sale Price (₹)</label>
            <input type="number" name="sale_price"
                value="{{ old('sale_price', $product->sale_price ?? '') }}" step="0.01" placeholder="For Buy / Both"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Security Deposit (₹)</label>
            <input type="number" name="security_deposit"
                value="{{ old('security_deposit', $product->security_deposit ?? 0) }}" step="0.01"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('security_deposit') border-red-500 @enderror">
            @error('security_deposit')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Available Quantity <span
                    class="text-red-500">*</span></label>
            <input type="number" name="available_quantity"
                value="{{ old('available_quantity', $product->available_quantity ?? 1) }}" required min="1"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('available_quantity') border-red-500 @enderror">
            @error('available_quantity')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<!-- Property Rental Specific Details -->
@php
    $isPropertyChecked = old('is_property', $product->is_property ?? false);
@endphp
<div class="card p-6 mb-6 border-l-4 border-indigo-500">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                Property Rent Details
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">Fill this section when listing apartments, villas, wedding party plots, halls, or shops for rent.</p>
        </div>
        <label class="inline-flex items-center gap-2 cursor-pointer bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-200">
            <input type="checkbox" name="is_property" id="is_property_toggle" value="1"
                {{ $isPropertyChecked ? 'checked' : '' }}
                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
            <span class="text-sm font-semibold text-indigo-900">Property Rental Listing</span>
        </label>
    </div>

    <div id="propertyFieldsGrid" class="{{ $isPropertyChecked ? '' : 'hidden' }} grid grid-cols-1 md:grid-cols-3 gap-5 pt-2 border-t border-gray-100">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Property Type</label>
            <select name="property_type" class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg">
                <option value="">Select Property Type</option>
                @foreach (['Apartment / Flat', 'Villa / Bungalow', 'Wedding Party Plot / Venue', 'Banquet Hall', 'Commercial Shop / Office', 'Warehouse / Godown', 'Farmhouse'] as $ptype)
                    <option value="{{ $ptype }}" {{ old('property_type', $product->property_type ?? '') === $ptype ? 'selected' : '' }}>{{ $ptype }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Configuration / Capacity</label>
            <select name="bhk" class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg">
                <option value="">Select Config</option>
                @foreach (['1 RK', '1 BHK', '2 BHK', '3 BHK', '4+ BHK', '500+ Guests Lawn', 'Commercial Space'] as $bhkOpt)
                    <option value="{{ $bhkOpt }}" {{ old('bhk', $product->bhk ?? '') === $bhkOpt ? 'selected' : '' }}>{{ $bhkOpt }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Carpet Area (Sq.Ft)</label>
            <input type="number" name="area_sqft" min="50" value="{{ old('area_sqft', $product->area_sqft ?? '') }}"
                placeholder="e.g., 1450"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Furnishing Status</label>
            <select name="furnishing" class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg">
                <option value="">Select Furnishing</option>
                @foreach (['Fully Furnished', 'Semi-Furnished', 'Unfurnished'] as $furn)
                    <option value="{{ $furn }}" {{ old('furnishing', $product->furnishing ?? '') === $furn ? 'selected' : '' }}>{{ $furn }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Property City</label>
            <input type="text" name="property_city" value="{{ old('property_city', $product->property_city ?? 'Surat') }}"
                placeholder="e.g., Surat"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Locality / Area</label>
            <input type="text" name="property_locality" value="{{ old('property_locality', $product->property_locality ?? '') }}"
                placeholder="e.g., Vesu, VIP Road"
                class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
    </div>
</div>

<!-- 3. Media & Description -->
<div class="card p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        Media & Description
    </h3>

    <!-- Images Section -->
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Product Images <span class="text-xs text-gray-500">(Max 5,
                {{ isset($product) ? 'Uploads will be added to existing' : 'Required' }})</span>
        </label>

        <div
            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-500 transition bg-gray-50">
            <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path
                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-gray-600 justify-center">
                    <label for="file-upload"
                        class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500">
                        <span>Upload images</span>
                        <input id="file-upload" name="images[]" type="file" class="sr-only" multiple accept="image/*"
                            onchange="previewImages(event)">
                    </label>
                    <p class="pl-1">or drag and drop</p>
                </div>
                <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 5MB each</p>
            </div>
        </div>

        <!-- Existing Images -->
        @if (isset($product))
            @php
                $existingImages = $product->getImageArray();
            @endphp

            @if (count($existingImages) > 0)
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-4">
                    @foreach ($existingImages as $index => $img)
                        @php
                            $imgPreviewUrl = (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'))
                                ? $img
                                : asset('media/' . ltrim($img, '/'));
                        @endphp
                        <div class="relative aspect-square rounded-lg overflow-hidden border-2 border-gray-200 shadow-sm group"
                            id="image-container-{{ $index }}">
                            <img src="{{ $imgPreviewUrl }}" class="w-full h-full object-cover"
                                alt="Product Image">

                            <button type="button"
                                onclick="handleImageDelete(this, '{{ $img }}', {{ $index }})"
                                class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-200 transform hover:scale-110 z-10"
                                title="Remove image">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>

                            <input type="checkbox" name="delete_images[]" value="{{ $img }}"
                                class="hidden image-delete-checkbox" data-index="{{ $index }}">

                            <div class="absolute inset-0 bg-red-600/40 hidden items-center justify-center backdrop-blur-sm transition-all deleted-overlay"
                                data-index="{{ $index }}">
                                <span
                                    class="bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">Marked
                                    for Deletion</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 flex items-center justify-between text-sm">
                    <span class="text-gray-600">
                        Existing Images:
                        <span id="image-count-display"
                            class="font-semibold text-gray-900">{{ count($existingImages) }}</span>
                    </span>
                    <span class="text-xs text-gray-500">Max 5 images allowed</span>
                </div>
            @endif
        @endif

        <div id="image-preview" class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-4"></div>
    </div>

    <!-- Video Section -->
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Product Video</label>
        <p class="text-xs text-gray-500 mb-2">Upload a video or add YouTube/Vimeo URL</p>

        @if (isset($product) && $product->video_url)
            <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200 relative" id="video-container">
                <p class="text-sm font-medium text-gray-700 mb-2">Current Video:</p>

                @if ($product->video_type === 'uploaded')
                    <video controls class="w-full max-w-md rounded-lg">
                        <source src="{{ asset('media/' . ltrim($product->video_url, '/')) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @elseif($product->video_type === 'youtube')
                    <div class="aspect-w-16 aspect-h-9">
                        <iframe src="{{ $product->video_embed_url }}" frameborder="0" allowfullscreen
                            class="w-full rounded-lg"></iframe>
                    </div>
                @elseif($product->video_type === 'vimeo')
                    <div class="aspect-w-16 aspect-h-9">
                        <iframe src="{{ $product->video_embed_url }}" frameborder="0" allowfullscreen
                            class="w-full rounded-lg"></iframe>
                    </div>
                @endif

                <!-- Remove Video Button -->
                <button type="button" onclick="handleVideoDelete()"
                    class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-lg transition-all duration-200 transform hover:scale-110 z-10"
                    title="Remove video">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>

                <!-- Hidden checkbox for form submission -->
                <input type="checkbox" name="delete_video" id="delete_video_checkbox" value="1"
                    class="hidden">

                <!-- Deleted overlay -->
                <div id="video-deleted-overlay"
                    class="absolute inset-0 bg-red-600/40 hidden items-center justify-center backdrop-blur-sm rounded-lg transition-all">
                    <span class="bg-red-600 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg">Video marked
                        for deletion</span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Or Upload Video (MP4, Max 50MB)</label>
                <input type="file" name="video_file" accept="video/*"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Or YouTube/Vimeo URL</label>
                <input type="url" name="video_url" id="video_url_input"
                    value="{{ old('video_url', $product->video_url ?? '') }}"
                    placeholder="https://youtube.com/watch?v=..."
                    class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description <span
                class="text-red-500">*</span></label>
        <textarea name="description" rows="4" required
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-none @error('description') border-red-500 @enderror"
            placeholder="Describe the product condition, features, and any specific rental terms...">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- 4. Visibility & Actions -->
<div class="card p-6">
    <div class="flex items-center mb-6">
        <input id="is_featured" name="is_featured" type="checkbox" value="1"
            {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
            Mark as <span class="font-semibold text-amber-600">Featured Product</span>
            <span class="text-gray-500">(Requires Premium Subscription or Admin Approval)</span>
        </label>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
        <a href="{{ route('vendor.products.index') }}" class="btn-secondary w-full sm:w-auto text-center">Cancel</a>
        <button type="submit" class="btn-primary w-full sm:w-auto flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ isset($product) ? 'Update Product' : 'Save & Publish Product' }}
        </button>
    </div>
</div>

<script>
    // Track deleted images
    let deletedImageCount = 0;
    let existingImageCount =
        {{ isset($product) ? count($product->getImageArray()) : 0 }};

    // Handle image deletion with SWAL
    function handleImageDelete(button, imagePath, index) {
        const checkbox = document.querySelector(`.image-delete-checkbox[data-index="${index}"]`);
        const overlay = document.querySelector(`.deleted-overlay[data-index="${index}"]`);
        const container = document.getElementById(`image-container-${index}`);

        if (checkbox.checked) {
            // Unmark deletion
            checkbox.checked = false;
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            container.classList.remove('opacity-50');
            deletedImageCount--;

            Swal.fire({
                icon: 'info',
                title: 'Image kept',
                text: 'The image will be retained.',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            // Show confirmation before marking for deletion
            Swal.fire({
                title: 'Remove this image?',
                text: 'This image will be marked for deletion when you save the product.',
                icon: 'question',
                iconColor: '#f59e0b',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, remove it',
                cancelButtonText: 'Keep it',
                reverseButtons: true,
                focusConfirm: false
            }).then((result) => {
                if (result.isConfirmed) {
                    checkbox.checked = true;
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                    container.classList.add('opacity-50');
                    deletedImageCount++;

                    if (deletedImageCount >= existingImageCount) {
                        const newUploads = document.getElementById('file-upload');
                        if (newUploads && newUploads.files.length === 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Warning!',
                                html: 'You are deleting all existing images.<br><br><strong>Make sure to upload at least one new image</strong>, or the product will have no images.',
                                confirmButtonColor: '#f59e0b',
                                confirmButtonText: 'I understand'
                            });
                        }
                    }

                    updateImageCount();
                }
            });
        }
    }

    // Handle video deletion with SWAL
    function handleVideoDelete() {
        const checkbox = document.getElementById('delete_video_checkbox');
        const overlay = document.getElementById('video-deleted-overlay');
        const videoContainer = document.getElementById('video-container');

        if (checkbox.checked) {
            // Unmark deletion
            checkbox.checked = false;
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            videoContainer.classList.remove('opacity-50');

            Swal.fire({
                icon: 'info',
                title: 'Video kept',
                text: 'The video will be retained.',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            // Show confirmation before marking for deletion
            Swal.fire({
                title: 'Remove this video?',
                text: 'This video will be marked for deletion when you save the product.',
                icon: 'question',
                iconColor: '#f59e0b',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, remove it',
                cancelButtonText: 'Keep it',
                reverseButtons: true,
                focusConfirm: false
            }).then((result) => {
                if (result.isConfirmed) {
                    checkbox.checked = true;
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                    videoContainer.classList.add('opacity-50');

                    Swal.fire({
                        icon: 'success',
                        title: 'Video marked for deletion',
                        text: 'The video will be removed when you save the product.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    }

    // Preview new images
    function previewImages(event) {
        const previewContainer = document.getElementById('image-preview');
        const files = event.target.files;

        if (files) {
            const totalImages = (existingImageCount - deletedImageCount) + files.length;

            if (totalImages > 5) {
                Swal.fire({
                    icon: 'error',
                    title: 'Too many images!',
                    text: `You can only have a maximum of 5 images. You're trying to add ${files.length} new images, but only ${5 - (existingImageCount - deletedImageCount)} slots are available.`,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'OK'
                });
                event.target.value = '';
                return;
            }

            Array.from(files).forEach((file, index) => {
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File too large!',
                        text: `File "${file.name}" is ${formatFileSize(file.size)}. Maximum size is 5MB.`,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                if (!file.type.match('image.*')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid file type!',
                        text: `File "${file.name}" is not a valid image.`,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className =
                        'relative aspect-square rounded-lg overflow-hidden border-2 border-blue-400 shadow-sm animate-fade-in';
                    div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <div class="absolute top-1 right-1 bg-blue-500 text-white text-xs px-2 py-1 rounded-full shadow">New</div>
                    <button type="button" onclick="removeNewImage(this)"
                            class="absolute top-1 left-1 bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-full shadow-lg opacity-0 hover:opacity-100 transition-all duration-200 z-10"
                            title="Remove this image">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                `;
                    previewContainer.appendChild(div);
                    updateImageCount();
                };
                reader.readAsDataURL(file);
            });
        }
    }

    // Remove newly uploaded image preview
    function removeNewImage(button) {
        const container = button.parentElement;

        Swal.fire({
            title: 'Remove this image?',
            text: 'This image will be removed from the upload queue.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, remove it',
            cancelButtonText: 'Keep it'
        }).then((result) => {
            if (result.isConfirmed) {
                container.remove();
                updateImageCount();

                Swal.fire({
                    icon: 'success',
                    title: 'Image removed',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    function updateImageCount() {
        const remainingImages = existingImageCount - deletedImageCount;
        const newImages = document.querySelectorAll('#image-preview > div').length;
        const totalUsed = remainingImages + newImages;
        const countDisplay = document.getElementById('image-count-display');

        if (countDisplay) {
            countDisplay.textContent = `${totalUsed} of 5 images used`;

            if (totalUsed >= 5) {
                countDisplay.classList.add('text-red-600');
                countDisplay.classList.remove('text-gray-900');
            } else {
                countDisplay.classList.remove('text-red-600');
                countDisplay.classList.add('text-gray-900');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateImageCount();

        const propToggle = document.getElementById('is_property_toggle');
        const propGrid = document.getElementById('propertyFieldsGrid');
        const catSelect = document.getElementById('product_category_id');

        if (propToggle && propGrid) {
            propToggle.addEventListener('change', function() {
                propGrid.classList.toggle('hidden', !this.checked);
            });
        }

        if (catSelect && propToggle && propGrid) {
            catSelect.addEventListener('change', function() {
                const selectedOpt = this.options[this.selectedIndex];
                const slug = selectedOpt ? (selectedOpt.getAttribute('data-slug') || '') : '';
                if (slug.includes('property') || slug.includes('villa') || slug.includes('flat') || slug.includes('venue') || slug.includes('commercial')) {
                    propToggle.checked = true;
                    propGrid.classList.remove('hidden');
                }
            });
        }
    });
</script>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }

    /* Show remove button on hover for new images */
    .relative.aspect-square:hover .absolute.top-1.left-1 {
        opacity: 1 !important;
    }
</style>
