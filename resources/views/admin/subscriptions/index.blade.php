@extends('layouts.admin')

@section('title', 'Vendor Subscriptions')
@section('header_title', 'Vendor Subscriptions')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card border-l-4 border-green-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Active Paid</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['active'] }}</p>
            </div>
            <div class="card border-l-4 border-emerald-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">3-Day Trials</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['trialing'] }}</p>
            </div>
            <div class="card border-l-4 border-red-500">
                <p class="text-xs font-semibold text-gray-500 uppercase">Suspended</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['suspended'] }}</p>
            </div>
            <div class="card border-l-4 border-gray-400">
                <p class="text-xs font-semibold text-gray-500 uppercase">Expired</p>
                <p class="text-2xl font-bold text-gray-700 mt-1">{{ $stats['expired'] }}</p>
            </div>
        </div>

        {{-- Filters + Assign Button --}}
        <div class="card">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 flex-1">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Vendor</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Plan</label>
                        <select name="plan_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">All Plans</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">All Statuses</option>
                            @foreach (['active', 'trialing', 'suspended', 'expired', 'cancelled'] as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-secondary flex-1">Filter</button>
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn-secondary">Reset</a>
                    </div>
                </form>

                <button type="button" onclick="document.getElementById('assignModal').classList.remove('hidden')"
                    class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg whitespace-nowrap transition">
                    + Assign Plan / Trial
                </button>
            </div>
        </div>

        {{-- Subscriptions Table --}}
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Plan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Validity</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($subscriptions as $sub)
                            @php
                                $badgeMap = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'trialing' => 'bg-emerald-100 text-emerald-800',
                                    'suspended' => 'bg-red-100 text-red-800',
                                    'expired' => 'bg-gray-100 text-gray-700',
                                    'cancelled' => 'bg-amber-100 text-amber-800',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $sub->vendor->name ?? 'Unknown' }}</p>
                                    <p class="text-xs text-gray-500">{{ $sub->vendor->email ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $sub->plan->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ $sub->plan->billing_cycle ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    <div>Start: {{ $sub->starts_at?->format('d M Y') ?? '-' }}</div>
                                    <div>End: <strong>{{ $sub->ends_at?->format('d M Y') ?? 'Lifetime' }}</strong></div>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">
                                    ₹{{ number_format($sub->total_paid, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $badgeMap[$sub->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($sub->status) }}
                                    </span>
                                    @if ($sub->suspension_reason)
                                        <p class="text-[11px] text-red-600 mt-1">{{ $sub->suspension_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-xs font-semibold space-x-2 whitespace-nowrap">
                                    <button type="button" onclick="openExtendModal({{ $sub->id }}, '{{ addslashes($sub->vendor->name ?? '') }}')"
                                        class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Extend
                                    </button>
                                    <button type="button" onclick="openToggleModal({{ $sub->id }}, '{{ $sub->status }}', '{{ addslashes($sub->vendor->name ?? '') }}')"
                                        class="px-3 py-1.5 rounded-lg {{ $sub->status === 'suspended' ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                                        {{ $sub->status === 'suspended' ? 'Activate' : 'Suspend' }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">No vendor subscriptions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100">
                {{ $subscriptions->links() }}
            </div>
        </div>
    </div>

    {{-- Assign Plan Modal --}}
    <div id="assignModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm overflow-y-auto p-4 sm:p-6">
        <div class="flex min-h-full items-start justify-center">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full my-auto flex flex-col max-h-[calc(100vh-3rem)] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900">Assign Plan to Vendor</h3>
                <button type="button" onclick="document.getElementById('assignModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.subscriptions.assign') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Select Vendor *</label>
                    <select name="vendor_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        @foreach ($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Select Master Plan *</label>
                    <select name="plan_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        @foreach ($plans as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} — ₹{{ number_format($p->price) }} ({{ $p->duration_days }}d)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Custom Duration Days (Optional)</label>
                    <input type="number" name="custom_days" min="1" max="3650" placeholder="Uses plan default if blank"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('assignModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">Assign Plan</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    {{-- Extend Modal --}}
    <div id="extendModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm overflow-y-auto p-4 sm:p-6">
        <div class="flex min-h-full items-start justify-center">
            <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full my-auto flex flex-col max-h-[calc(100vh-3rem)] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900">Extend Subscription</h3>
                <button type="button" onclick="document.getElementById('extendModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="extendForm" method="POST" class="p-6 space-y-4">
                @csrf
                <p id="extendVendorName" class="text-sm text-gray-600"></p>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Days to Add *</label>
                    <input type="number" name="days" value="7" min="1" max="365" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('extendModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">Extend</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    {{-- Suspend/Activate Modal --}}
    <div id="toggleSubModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm overflow-y-auto p-4 sm:p-6">
        <div class="flex min-h-full items-start justify-center">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full my-auto flex flex-col max-h-[calc(100vh-3rem)] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 id="toggleSubTitle" class="text-lg font-bold text-gray-900">Suspend Subscription</h3>
                <button type="button" onclick="document.getElementById('toggleSubModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="toggleSubForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PATCH')
                <p id="toggleSubVendor" class="text-sm text-gray-600"></p>
                <div id="toggleReasonWrapper">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Suspension Reason</label>
                    <textarea name="reason" rows="2" placeholder="Optional reason..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('toggleSubModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                    <button type="submit" id="toggleSubBtn" class="px-5 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg">Confirm</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <script>
        function openExtendModal(subId, vendorName) {
            document.getElementById('extendForm').action = `/admin/subscriptions/${subId}/extend`;
            document.getElementById('extendVendorName').textContent = `Extend validity for ${vendorName}`;
            document.getElementById('extendModal').classList.remove('hidden');
        }

        function openToggleModal(subId, currentStatus, vendorName) {
            const isSuspended = currentStatus === 'suspended';
            document.getElementById('toggleSubForm').action = `/admin/subscriptions/${subId}/toggle-status`;
            document.getElementById('toggleSubTitle').textContent = isSuspended ? 'Activate Subscription' : 'Suspend Subscription';
            document.getElementById('toggleSubVendor').textContent = `Vendor: ${vendorName}`;
            document.getElementById('toggleReasonWrapper').classList.toggle('hidden', isSuspended);
            document.getElementById('toggleSubBtn').textContent = isSuspended ? 'Activate Now' : 'Suspend Now';
            document.getElementById('toggleSubModal').classList.remove('hidden');
        }
    </script>
@endsection
