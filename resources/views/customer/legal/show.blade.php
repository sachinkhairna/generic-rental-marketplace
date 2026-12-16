@extends('layouts.customer')

@section('title', $page['title'] . ' - RentalPro')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex mb-6 text-sm text-gray-500">
            <a href="{{ route('customer.home') }}" class="hover:text-blue-600 transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">{{ $page['title'] }}</span>
        </nav>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12">
            <div class="mb-8 border-b border-gray-100 pb-6">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $page['title'] }}</h1>
                <p class="text-sm text-gray-500 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Last updated: {{ $page['updated'] }}
                </p>
            </div>

                        {{-- Page Content (HTML Render) --}}
            <div class="prose prose-lg max-w-none text-gray-700">
                {!! $page['content'] !!}
            </div>

            <div class="mt-12 pt-8 border-t border-gray-100">
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <h3 class="font-semibold text-blue-900 mb-2">Have questions about this policy?</h3>
                    <p class="text-sm text-blue-700 mb-4">Our support team is here to help you.</p>
                    <a href="{{ route('customer.contact') }}" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-800 transition">
                        Contact Support
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
