@csrf
@if(isset($customer))
    @method('PUT')
@endif

<!-- jQuery (MUST load before Select2) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Make Select2 match Tailwind input styling */
    .select2-container .select2-selection--single {
        height: 42px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        display: flex !important;
        align-items: center !important;
        background-color: white !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 42px !important;
        padding-left: 1rem !important;
        color: #111827 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
    }
    .select2-dropdown {
        border-radius: 0.5rem !important;
        border: 1px solid #d1d5db !important;
    }
</style>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-500 @enderror">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" required
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('email') border-red-500 @enderror">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" required
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('phone') border-red-500 @enderror">
        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- 👇 STATE DROPDOWN -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
        <select name="state_id" id="state_id" class="w-full @error('state_id') border-red-500 @enderror">
            <option value="">Select State</option>
            @foreach($states as $state)
                <option value="{{ $state->id }}" {{ old('state_id', $customer->state_id ?? '') == $state->id ? 'selected' : '' }}>
                    {{ $state->name }}
                </option>
            @endforeach
        </select>
        @error('state_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- 👇 CITY DROPDOWN -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
        <select name="city_id" id="city_id" class="w-full @error('city_id') border-red-500 @enderror" disabled>
            <option value="">Select State First</option>
        </select>
        @error('city_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
        <textarea name="address" rows="3"
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-none @error('address') border-red-500 @enderror">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-xs text-gray-500">({{ isset($customer) ? 'Leave blank to keep current' : 'Required' }})</span></label>
        <input type="password" name="password" {{ !isset($customer) ? 'required' : '' }}
            class="block w-full px-4 py-2.5 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('password') border-red-500 @enderror">
        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Pass cities data grouped by state_id to JavaScript
    const citiesData = @json($cities->groupBy('state_id'));
    const currentCityId = {{ isset($customer) && $customer->city_id ? $customer->city_id : 'null' }};
    const currentStateId = {{ isset($customer) && $customer->state_id ? $customer->state_id : 'null' }};

    $(document).ready(function() {
        // Function to populate cities based on selected state
        function populateCities(stateId, selectedCityId = null) {
            const $citySelect = $('#city_id');

            // Clear and rebuild options
            $citySelect.empty().append('<option value="">Select City</option>');

            const stateIdStr = String(stateId);
            if (stateIdStr && stateIdStr !== 'null' && citiesData[stateIdStr]) {
                $citySelect.prop('disabled', false);
                citiesData[stateIdStr].forEach(city => {
                    const isSelected = (selectedCityId && city.id == selectedCityId) ? 'selected' : '';
                    $citySelect.append(`<option value="${city.id}" ${isSelected}>${city.name}</option>`);
                });
            } else {
                $citySelect.prop('disabled', true).append('<option value="">Select State First</option>');
            }

            // Destroy and reinitialize Select2 to pick up new options
            if ($citySelect.hasClass('select2-hidden-accessible')) {
                $citySelect.select2('destroy');
            }

            $citySelect.select2({
                placeholder: 'Select City',
                allowClear: true,
                width: '100%'
            });

            // Set the value if needed
            if (selectedCityId) {
                $citySelect.val(selectedCityId).trigger('change');
            }
        }

        // Initialize State Select2 first
        $('#state_id').select2({
            placeholder: 'Select State',
            allowClear: true,
            width: '100%'
        });

        // Initialize City Select2 (will be updated after state selection)
        $('#city_id').select2({
            placeholder: 'Select City',
            allowClear: true,
            width: '100%'
        });

        // Trigger population when state changes
        $('#state_id').on('change', function() {
            populateCities($(this).val());
        });

        // Initial load for Edit mode (if customer exists and has state/city)
        if (currentStateId && currentStateId !== 'null') {
            // Set the state value first
            $('#state_id').val(currentStateId).trigger('change');
            // Then populate cities
            setTimeout(function() {
                populateCities(currentStateId, currentCityId);
            }, 100);
        }
    });
</script>
