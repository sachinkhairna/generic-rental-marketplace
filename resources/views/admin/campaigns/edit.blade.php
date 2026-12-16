@extends('layouts.admin')

@section('title', 'Edit Campaign')
@section('header_title', 'Edit Campaign: ' . $campaign->name)

@section('content')
    <div class="mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.campaigns.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Campaigns
            </a>
        </div>
        <div class="card p-6">
            <form action="{{ route('admin.campaigns.update', $campaign->id) }}" method="POST">
                @include('admin.campaigns._form')
            </form>
        </div>
    </div>
@endsection