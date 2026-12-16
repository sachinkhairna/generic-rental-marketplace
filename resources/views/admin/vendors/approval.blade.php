@extends('layouts.admin')

@section('title', 'Vendor Approvals')
@section('header_title', 'Pending Vendor Approvals')

@section('content')
    <div class="space-y-6">
        <div class="card bg-amber-50 border-l-4 border-amber-400 p-4">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-amber-800">{{ count($pendingVendors) }} vendors waiting for approval</p>
                    <p class="text-xs text-amber-700">Review documents and verify GST before approval</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @foreach($pendingVendors as $vendor)
                <div class="card">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white text-lg font-bold">
                                {{ substr($vendor['name'], 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $vendor['name'] }}</h3>
                                <p class="text-sm text-gray-500">{{ $vendor['email'] }} • {{ $vendor['phone'] }}</p>
                                <p class="text-sm text-gray-500">{{ $vendor['city'] }} • Submitted: {{ $vendor['submitted'] }}</p>
                                <p class="text-xs font-mono text-gray-600 mt-1">GST: {{ $vendor['gst'] }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <form action="{{ route('admin.vendors.approve', $vendor['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">Approve</button>
                            </form>
                            <form action="{{ route('admin.vendors.reject', $vendor['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">Reject</button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Submitted Documents</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($vendor['documents'] as $doc)
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs rounded-full border border-blue-200">
                                     {{ $doc }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
