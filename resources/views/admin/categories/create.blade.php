@extends('layouts.admin')

@section('title', 'Add Category')
@section('header_title', 'Add New Category')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Categories
            </a>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="card p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('name') border-red-500 @enderror">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generated" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('slug') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Leave blank to auto-generate from name.</p>
                    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Parent Category</label>
                    <select name="parent_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">None (Main Category)</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Category Image</label>
                    <input type="file" name="image_file" id="catImageFile" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white @error('image_file') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP up to 2MB.</p>
                    @error('image_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Or Image URL</label>
                    <input type="text" name="image" id="catImageUrl" value="{{ old('image') }}" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('image') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Stored in database; uploaded file takes priority.</p>
                    @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2 flex items-center gap-4">
                    <img id="catImagePreview" src="{{ old('image') ?: 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=300&h=300&fit=crop' }}" alt="Category preview" class="w-20 h-20 rounded-xl object-cover border border-gray-200 shadow-sm">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Icon Class (Optional)</label>
                        <input type="text" name="icon" value="{{ old('icon') }}" placeholder="e.g., fa-camera" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition shadow-sm">Save Category</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('catImageFile')?.addEventListener('change', function (e) {
            const file = e.target.files?.[0];
            if (file) document.getElementById('catImagePreview').src = URL.createObjectURL(file);
        });
        document.getElementById('catImageUrl')?.addEventListener('input', function (e) {
            if (e.target.value.trim()) document.getElementById('catImagePreview').src = e.target.value.trim();
        });
    </script>
@endsection