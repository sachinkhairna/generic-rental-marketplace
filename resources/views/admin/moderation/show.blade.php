@extends('layouts.admin')

@section('title', 'Review Report #' . $report->id)
@section('header_title', 'Report Details')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="mb-6">
            <a href="{{ route('admin.moderation.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Moderation
            </a>
        </div>

        {{-- Report Info Card --}}
        <div class="card">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Report #{{ $report->id }}: {{ $report->reason }}</h2>
                    <p class="text-sm text-gray-500 mt-1">Reported on {{ $report->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full
                    {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                    {{ ucfirst($report->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Reported By</p>
                    <p class="text-sm font-medium text-gray-900">{{ $report->reporter->name ?? 'Unknown User' }}</p>
                    <p class="text-xs text-gray-500">{{ $report->reporter->email ?? '' }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Target (Reportable)</p>
                    <p class="text-sm font-medium text-gray-900">{{ class_basename($report->reportable_type) }} #{{ $report->reportable_id }}</p>
                    {{-- Optional: Link to the actual product/user --}}
                </div>
            </div>

            <div class="mb-6">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Description</p>
                <p class="text-sm text-gray-700 bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                    {{ $report->description ?? 'No description provided.' }}
                </p>
            </div>

            {{-- Action Form --}}
            @if($report->status === 'pending')
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Take Action</h3>
                    <form action="{{ route('admin.moderation.resolve', $report->id) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Select Action</label>
                                <select name="action" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none">
                                    <option value="none">No Action (Just Close Report)</option>
                                    <option value="warning">Send Warning to User</option>
                                    <option value="content_removed">Remove Content/Listing</option>
                                    <option value="user_suspended">Suspend User Account</option>
                                    <option value="user_banned">Ban User Permanently</option>
                                </select>
                            </div>

                            <div class="flex justify-end space-x-3">
                                <form action="{{ route('admin.moderation.dismiss', $report->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                                        Dismiss Report
                                    </button>
                                </form>
                                <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition shadow-sm">
                                    Submit Action
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <p class="text-sm text-green-800 font-semibold">This report has been resolved.</p>
                    <p class="text-xs text-green-700 mt-1">Action Taken: {{ ucfirst(str_replace('_', ' ', $report->action_taken)) }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
