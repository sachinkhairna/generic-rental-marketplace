@extends('layouts.customer')

@section('title', 'Browse Categories - RentalPro')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ __('Browse All Categories') }}</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Explore our wide range of rental categories and find exactly what you need for weddings, events, and celebrations.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($categories as $cat)
                <a href="{{ route('customer.categories.show', $cat->slug ?? $cat->id) }}"
                   class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 border border-gray-100 group hover:-translate-y-2 flex flex-col items-center text-center">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">{{ $cat->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 flex-1">{{ $cat->description ?: 'Browse verified rentals in this category' }}</p>
                    <div class="mt-auto">
                        <span class="inline-block bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                            {{ $cat->products_count ?? 0 }} Items Available
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
