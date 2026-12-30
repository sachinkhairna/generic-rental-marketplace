@extends('layouts.admin')

@section('title', 'Customer Requirements Moderation')
@section('header_title', 'Customer Requirements (Leads) Approval')

@section('content')
    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Requirement Posts Queue</h2>
                <p class="text-sm text-gray-500">{{ $pendingCount }} requirement(s) waiting for Admin approval before seller matching.</p>
            </div>

            <form method="GET" action="{{ route('admin.leads.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, city, contact..."
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <select name="moderation_status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('moderation_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('moderation_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('moderation_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold">Filter</button>
            </form>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Requirement</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer & City</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Items & Quotes</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Moderation</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($leads as $lead)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $lead->title }}</p>
                                    <p class="text-xs text-gray-500 line-clamp-1">{{ $lead->description }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-[11px] font-semibold">
                                        {{ ucfirst(str_replace('_', ' ', $lead->lead_type)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-medium text-gray-900">{{ $lead->contact_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $lead->contact_phone }} • {{ $lead->location }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $lead->items->count() }} item(s) • {{ $lead->quotes_count }} quote(s)
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $badge = match ($lead->moderation_status) {
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $badge }}">
                                        {{ ucfirst($lead->moderation_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    @if ($lead->moderation_status !== 'approved')
                                        <form action="{{ route('admin.leads.approve', $lead->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-xs font-semibold hover:bg-green-700">Approve & Notify Sellers</button>
                                        </form>
                                    @endif
                                    @if ($lead->moderation_status !== 'rejected')
                                        <form action="{{ route('admin.leads.reject', $lead->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs font-semibold hover:bg-red-700">Reject</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">No customer requirements submitted yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">{{ $leads->links() }}</div>
        </div>
    </div>
@endsection
