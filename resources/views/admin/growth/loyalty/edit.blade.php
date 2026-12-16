@extends('layouts.admin')

@section('title', 'Edit Loyalty Tier')
@section('header_title', 'Edit Loyalty Tier: ' . $tier->name)

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.growth.loyalty') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Loyalty Tiers
            </a>
        </div>

        <div class="card p-6">
            <form action="{{ route('admin.growth.loyalty.update', $tier->id) }}" method="POST">
                @include('admin.growth.loyalty._form')
            </form>
        </div>
    </div>
@endsection
