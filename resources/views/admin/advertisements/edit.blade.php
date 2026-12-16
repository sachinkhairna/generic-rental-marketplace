@extends('layouts.admin')

@section('title', 'Edit Advertisement')
@section('header_title', 'Edit Advertisement')

@section('content')
    <div class="mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.advertisements.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Advertisements
            </a>
        </div>
        <div class="card p-6">
            <form action="{{ route('admin.advertisements.update', $ad->id) }}" method="POST">
                @include('admin.advertisements._form')
            </form>
        </div>
    </div>
@endsection