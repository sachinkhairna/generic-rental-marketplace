@extends('layouts.vendor')

@section('title', 'Edit Customer')
@section('header_title', 'Edit Customer: ' . $customer->name)

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="mb-4">
            <a href="{{ route('vendor.customers.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Customers
            </a>
        </div>

        <div class="card p-6">
            <form action="{{ route('vendor.customers.update', $customer->id) }}" method="POST">
                @include('vendor.customers._form')

                <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                    <a href="{{ route('vendor.customers.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
@endsection
