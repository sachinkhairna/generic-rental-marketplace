@extends('layouts.admin')

@section('title', 'Edit Page - ' . $page['title'])
@section('header_title', 'Edit: ' . $page['title'])

@section('content')
    <div class="max-w-6xl mx-auto">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center text-sm text-gray-500">
            <a href="{{ route('admin.legal.pages') }}" class="hover:text-gray-900">Legal & CMS Pages</a>
            <svg class="w-4 h-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium">Edit Page</span>
        </nav>

        {{-- Page Info Bar --}}
        <div class="card bg-gray-50 border-gray-200 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $page['title'] }}</h2>
                        <div class="flex items-center space-x-3 text-xs text-gray-500 mt-1">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Last updated: {{ $page['updated_at'] }}
                            </span>
                            <span>•</span>
                            <span>Version {{ $page['version'] }}</span>
                            <span>•</span>
                            <span>By {{ $page['author'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $page['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ ucfirst($page['status']) }}
                    </span>
                    <a href="{{ route('admin.legal.show', $page['id']) }}" class="btn-secondary inline-flex items-center text-sm">
                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Preview
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.legal.update', $page['id']) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Main Content Column --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Title & Slug --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Page Information</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Page Title <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       value="{{ old('title', $page['title']) }}"
                                       required
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('title') border-red-500 @enderror">
                                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    URL Slug <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center">
                                    <span class="px-3 py-2.5 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-sm text-gray-500">/</span>
                                    <input type="text"
                                           name="slug"
                                           id="slug"
                                           value="{{ old('slug', $page['slug']) }}"
                                           required
                                           class="block w-full px-4 py-2.5 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('slug') border-red-500 @enderror">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Page Type</label>
                                <select name="type" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    @foreach($pageTypes as $type)
                                        <option value="{{ strtolower(str_replace(' ', '-', $type)) }}" {{ old('type', $page['type']) === strtolower(str_replace(' ', '-', $type)) ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Content Editor --}}
                    <div class="card">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Content</h3>
                            <div class="flex space-x-2">
                                <button type="button" onclick="insertHeading()" class="px-3 py-1.5 text-xs font-medium bg-gray-100 hover:bg-gray-200 rounded">H2</button>
                                <button type="button" onclick="insertParagraph()" class="px-3 py-1.5 text-xs font-medium bg-gray-100 hover:bg-gray-200 rounded">P</button>
                                <button type="button" onclick="insertList()" class="px-3 py-1.5 text-xs font-medium bg-gray-100 hover:bg-gray-200 rounded">List</button>
                                <button type="button" onclick="togglePreview()" class="px-3 py-1.5 text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Preview</button>
                            </div>
                        </div>

                        <textarea name="content"
                                  id="content"
                                  rows="20"
                                  required
                                  class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 font-mono text-sm @error('content') border-red-500 @enderror">{{ old('content', $page['content']) }}</textarea>
                        @error('content') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                        <p class="mt-2 text-xs text-gray-500">Supports HTML tags. Use Preview button to see rendered output.</p>

                        {{-- Preview Container --}}
                        <div id="preview-container" class="hidden mt-4 p-6 bg-gray-50 rounded-lg border border-gray-200 prose max-w-none">
                            <div id="preview-content"></div>
                        </div>
                    </div>

                    {{-- SEO Section --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            SEO Settings
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                                <input type="text"
                                       name="meta_title"
                                       value="{{ old('meta_title', $page['meta_title'] ?? '') }}"
                                       maxlength="60"
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                                <textarea name="meta_description"
                                          rows="3"
                                          maxlength="160"
                                          class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">{{ old('meta_description', $page['meta_description'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Version History --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Version History</h3>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center">
                                    <span class="px-2 py-1 bg-green-600 text-white text-xs rounded font-bold mr-3">v{{ $page['version'] }}</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Current Version</p>
                                        <p class="text-xs text-gray-500">Updated by {{ $page['author'] }} on {{ $page['updated_at'] }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-green-700 font-semibold">Active</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <span class="px-2 py-1 bg-gray-400 text-white text-xs rounded font-bold mr-3">v{{ $page['version'] - 1 }}</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Previous Version</p>
                                        <p class="text-xs text-gray-500">Updated on 2026-07-01</p>
                                    </div>
                                </div>
                                <button type="button" class="text-xs text-blue-600 hover:text-blue-800">Restore</button>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <span class="px-2 py-1 bg-gray-400 text-white text-xs rounded font-bold mr-3">v1</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Initial Version</p>
                                        <p class="text-xs text-gray-500">Created on {{ $page['created_at'] }}</p>
                                    </div>
                                </div>
                                <button type="button" class="text-xs text-blue-600 hover:text-blue-800">Restore</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar Column --}}
                <div class="space-y-6">

                    {{-- Publish Settings --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Publish Settings</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="draft" {{ old('status', $page['status']) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $page['status']) === 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ old('status', $page['status']) === 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_featured" id="is_featured" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <label for="is_featured" class="ml-2 block text-sm text-gray-900">Featured Page</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="show_in_footer" id="show_in_footer" checked class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <label for="show_in_footer" class="ml-2 block text-sm text-gray-900">Show in Footer</label>
                            </div>
                        </div>
                    </div>

                    {{-- Page Stats --}}
                    <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
                        <h3 class="text-sm font-bold text-blue-900 mb-3">Page Statistics</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-800">Total Views</span>
                                <span class="font-bold text-blue-900">12,450</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-800">Avg. Time</span>
                                <span class="font-bold text-blue-900">2m 34s</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-800">Bounce Rate</span>
                                <span class="font-bold text-blue-900">34%</span>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Actions</h3>
                        <div class="space-y-2">
                            <button type="submit" class="w-full btn-primary">
                                <svg class="w-5 h-5 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Update Page
                            </button>
                            <a href="{{ route('admin.legal.show', $page['id']) }}" class="block w-full text-center btn-secondary">View Page</a>
                            <a href="{{ route('admin.legal.pages') }}" class="block w-full text-center btn-secondary">Cancel</a>
                        </div>
                    </div>

                    {{-- Danger Zone --}}
                    <div class="card border-red-200 bg-red-50">
                        <h3 class="text-lg font-bold text-red-900 mb-2">Danger Zone</h3>
                        <p class="text-sm text-red-700 mb-4">Once deleted, this page cannot be recovered.</p>
                        <form action="{{ route('admin.legal.destroy', $page['id']) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this page?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">
                                Delete Page
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Auto-generate slug from title (only if slug is empty or matches old pattern)
        document.getElementById('title').addEventListener('input', function(e) {
            const slugInput = document.getElementById('slug');
            if (!slugInput.dataset.manual) {
                const slug = e.target.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '');
                slugInput.value = slug;
            }
        });

        document.getElementById('slug').addEventListener('input', function(e) {
            e.target.dataset.manual = 'true';
        });

        // Toggle preview
        function togglePreview() {
            const container = document.getElementById('preview-container');
            const content = document.getElementById('content').value;
            document.getElementById('preview-content').innerHTML = content;
            container.classList.toggle('hidden');
        }

        function insertHeading() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            textarea.value = text.substring(0, pos) + '<h2>Heading</h2>\n' + text.substring(pos);
            textarea.focus();
        }

        function insertParagraph() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            textarea.value = text.substring(0, pos) + '<p>Your paragraph here.</p>\n' + text.substring(pos);
            textarea.focus();
        }

        function insertList() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            textarea.value = text.substring(0, pos) + '<ul>\n  <li>Item 1</li>\n  <li>Item 2</li>\n</ul>\n' + text.substring(pos);
            textarea.focus();
        }
    </script>
@endsection
