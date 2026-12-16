@extends('layouts.admin')

@section('title', $page['title'])
@section('header_title', $page['title'])

@section('content')
    <div class="max-w-5xl mx-auto">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center text-sm text-gray-500">
            <a href="{{ route('admin.legal.pages') }}" class="hover:text-gray-900">Legal & CMS Pages</a>
            <svg class="w-4 h-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium">{{ $page['title'] }}</span>
        </nav>

        {{-- Page Header Card --}}
        <div class="card mb-6">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div class="flex items-start space-x-4">
                    <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white flex-shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-3 mb-1">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $page['title'] }}</h2>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $page['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($page['status']) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 font-mono">/{{ $page['slug'] }}</p>
                        <div class="flex items-center space-x-4 text-xs text-gray-500 mt-2">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $page['author'] }}
                            </span>
                            <span>•</span>
                            <span>Version {{ $page['version'] }}</span>
                            <span>•</span>
                            <span>{{ number_format($page['views'] ?? 0) }} views</span>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.legal.edit', $page['id']) }}" class="btn-primary inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Page
                    </a>
                    <a href="{{ route('admin.legal.pages') }}" class="btn-secondary inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- Main Content --}}
            <div class="lg:col-span-3">
                <div class="card">
                    {{-- Rendered Content --}}
                    <div class="prose prose-lg max-w-none">
                        {!! $page['content'] !!}
                    </div>
                </div>

                {{-- SEO Preview --}}
                @if(!empty($page['meta_title']) || !empty($page['meta_description']))
                    <div class="card mt-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            SEO Preview
                        </h3>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <div class="bg-white p-4 rounded border border-gray-200">
                                <p class="text-blue-700 text-xl font-medium hover:underline cursor-pointer">
                                    {{ $page['meta_title'] ?? $page['title'] }} - RentalPro
                                </p>
                                <p class="text-green-700 text-sm mt-1">rentalpro.com/{{ $page['slug'] }}</p>
                                <p class="text-gray-600 text-sm mt-2">
                                    {{ $page['meta_description'] ?? 'No meta description provided.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Page Metadata --}}
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Page Details</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Type</p>
                            <p class="text-sm font-medium text-gray-900">{{ ucfirst($page['type']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Created</p>
                            <p class="text-sm font-medium text-gray-900">{{ $page['created_at'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Last Updated</p>
                            <p class="text-sm font-medium text-gray-900">{{ $page['updated_at'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Version</p>
                            <p class="text-sm font-medium text-gray-900">{{ $page['version'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Status</p>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $page['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($page['status']) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Performance Stats --}}
                <div class="card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
                    <h3 class="text-sm font-bold text-blue-900 mb-3">Performance</h3>
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-blue-800">Page Views</span>
                                <span class="font-bold text-blue-900">{{ number_format($page['views'] ?? 0) }}</span>
                            </div>
                            <div class="w-full bg-blue-200 rounded-full h-1.5">
                                <div class="bg-blue-600 h-1.5 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="flex justify-between text-sm pt-2 border-t border-blue-200">
                            <span class="text-blue-800">Avg. Time</span>
                            <span class="font-bold text-blue-900">2m 34s</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-blue-800">Bounce Rate</span>
                            <span class="font-bold text-blue-900">34%</span>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.legal.edit', $page['id']) }}" class="block w-full btn-secondary text-center">
                            Edit Page
                        </a>
                        <button onclick="window.print()" class="w-full btn-secondary inline-flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print Page
                        </button>
                        <button class="w-full btn-secondary inline-flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            Share Link
                        </button>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="card border-red-200 bg-red-50">
                    <h3 class="text-sm font-bold text-red-900 mb-2">Danger Zone</h3>
                    <p class="text-xs text-red-700 mb-3">This action cannot be undone.</p>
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
    </div>

    <style>
        /* Prose styles for rendered content */
        .prose h2 { font-size: 1.5rem; font-weight: 700; color: #111827; margin-top: 2rem; margin-bottom: 1rem; }
        .prose h3 { font-size: 1.25rem; font-weight: 600; color: #1f2937; margin-top: 1.5rem; margin-bottom: 0.75rem; }
        .prose p { margin-bottom: 1rem; line-height: 1.75; color: #374151; }
        .prose ul, .prose ol { margin-bottom: 1rem; padding-left: 1.5rem; }
        .prose ul { list-style-type: disc; }
        .prose ol { list-style-type: decimal; }
        .prose li { margin-bottom: 0.5rem; color: #374151; }
        .prose strong { font-weight: 600; color: #111827; }
        .prose em { font-style: italic; }
        .prose a { color: #2563eb; text-decoration: underline; }
        .prose a:hover { color: #1d4ed8; }
    </style>
@endsection
