@extends('layouts.vendor')

@section('title', 'Edit Product')
@section('header_title', 'Edit Product: ' . $product->name)
@section('header_subtitle', 'Update your product details, pricing, and availability.')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="mb-4">
            <a href="{{ route('vendor.products.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Products
            </a>
        </div>

        <form action="{{ route('vendor.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @include('vendor.products._form')
        </form>
    </div>
@endsection