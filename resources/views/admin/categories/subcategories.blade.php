@extends('layouts.admin')

@section('title', 'Subcategories - ' . $category['name'])
@section('header_title', 'Subcategories: ' . $category['name'])

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Categories
            </a>
            <button class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Subcategory
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($subcategories as $sub)
                <div class="card hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900">{{ $sub['name'] }}</h3>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $sub['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($sub['status']) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">{{ $sub['products'] }} products</p>
                    <div class="flex space-x-2">
                        <button class="flex-1 btn-secondary text-xs">Edit</button>
                        <button class="flex-1 btn-secondary text-xs text-red-600">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
