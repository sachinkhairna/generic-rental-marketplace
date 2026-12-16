@extends('layouts.admin')

@section('title', 'Create New Page')
@section('header_title', 'Create CMS Page')

@section('content')
    <div class="max-w-6xl mx-auto">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center text-sm text-gray-500">
            <a href="{{ route('admin.legal.pages') }}" class="hover:text-gray-900">Legal & CMS Pages</a>
            <svg class="w-4 h-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium">Create New Page</span>
        </nav>

        <form action="{{ route('admin.legal.store') }}" method="POST" class="space-y-6">
            @csrf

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
                                       required
                                       placeholder="e.g., Terms & Conditions"
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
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
                                           required
                                           placeholder="terms-conditions"
                                           class="block w-full px-4 py-2.5 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Auto-generated from title. Use lowercase with hyphens.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Page Type</label>
                                <select name="type" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    @foreach($pageTypes as $type)
                                        <option value="{{ strtolower(str_replace(' ', '-', $type)) }}">{{ $type }}</option>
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
                                  placeholder="Write your page content here using HTML tags..."
                                  class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 font-mono text-sm">@if(old('content')){{ old('content') }}@endif</textarea>

                        <p class="mt-2 text-xs text-gray-500">Supports HTML tags: &lt;h1&gt;-&lt;h6&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;a&gt;, &lt;img&gt;</p>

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
                                       placeholder="SEO optimized title (50-60 characters)"
                                       maxlength="60"
                                       class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                <p class="mt-1 text-xs text-gray-500"><span id="meta-title-count">0</span>/60 characters</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                                <textarea name="meta_description"
                                          rows="3"
                                          placeholder="Brief description for search engines (150-160 characters)"
                                          maxlength="160"
                                          class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                                <p class="mt-1 text-xs text-gray-500"><span id="meta-desc-count">0</span>/160 characters</p>
                            </div>

                            {{-- Google Preview --}}
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Google Search Preview</p>
                                <div class="bg-white p-3 rounded border border-gray-200">
                                    <p class="text-blue-700 text-lg font-medium hover:underline cursor-pointer">RentalPro - <span id="preview-title">Your Page Title</span></p>
                                    <p class="text-green-700 text-sm">rentalpro.com/<span id="preview-slug">your-page-slug</span></p>
                                    <p class="text-gray-600 text-sm mt-1"><span id="preview-desc">Your meta description will appear here in search results...</span></p>
                                </div>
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
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                    <option value="archived">Archived</option>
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

                            <div class="flex items-center">
                                <input type="checkbox" name="allow_comments" id="allow_comments" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <label for="allow_comments" class="ml-2 block text-sm text-gray-900">Allow Comments</label>
                            </div>
                        </div>
                    </div>

                    {{-- Scheduling --}}
                    <div class="card">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Scheduling</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Publish Date</label>
                                <input type="datetime-local" name="publish_date" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date (Optional)</label>
                                <input type="datetime-local" name="expiry_date" class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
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
                                Publish Page
                            </button>
                            <button type="submit" name="save_as_draft" value="1" class="w-full btn-secondary">
                                Save as Draft
                            </button>
                            <a href="{{ route('admin.legal.pages') }}" class="block w-full text-center btn-secondary">Cancel</a>
                        </div>
                    </div>

                    {{-- Help --}}
                    <div class="card bg-blue-50 border-blue-200">
                        <h4 class="font-semibold text-blue-900 mb-2">💡 Tips</h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Keep titles under 60 characters</li>
                            <li>• Use descriptive meta descriptions</li>
                            <li>• Add relevant keywords naturally</li>
                            <li>• Preview before publishing</li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function(e) {
            const slug = e.target.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');
            document.getElementById('slug').value = slug;
            document.getElementById('preview-slug').textContent = slug || 'your-page-slug';
        });

        // Meta title counter
        document.querySelector('input[name="meta_title"]').addEventListener('input', function(e) {
            document.getElementById('meta-title-count').textContent = e.target.value.length;
            document.getElementById('preview-title').textContent = e.target.value || 'Your Page Title';
        });

        // Meta description counter
        document.querySelector('textarea[name="meta_description"]').addEventListener('input', function(e) {
            document.getElementById('meta-desc-count').textContent = e.target.value.length;
            document.getElementById('preview-desc').textContent = e.target.value || 'Your meta description will appear here...';
        });

        // Toggle preview
        function togglePreview() {
            const container = document.getElementById('preview-container');
            const content = document.getElementById('content').value;
            document.getElementById('preview-content').innerHTML = content;
            container.classList.toggle('hidden');
        }

        // Insert helpers
        function insertHeading() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            const before = text.substring(0, pos);
            const after = text.substring(pos);
            textarea.value = before + '<h2>Heading</h2>\n' + after;
            textarea.focus();
        }

        function insertParagraph() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            const before = text.substring(0, pos);
            const after = text.substring(pos);
            textarea.value = before + '<p>Your paragraph here.</p>\n' + after;
            textarea.focus();
        }

        function insertList() {
            const textarea = document.getElementById('content');
            const pos = textarea.selectionStart;
            const text = textarea.value;
            const before = text.substring(0, pos);
            const after = text.substring(pos);
            textarea.value = before + '<ul>\n  <li>Item 1</li>\n  <li>Item 2</li>\n</ul>\n' + after;
            textarea.focus();
        }
    </script>
@endsection
