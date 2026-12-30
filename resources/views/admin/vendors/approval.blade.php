@extends('layouts.admin')

@section('title', 'Seller Approvals')
@section('header_title', 'Pending Seller Approvals')

@section('content')
    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="card bg-amber-50 border-l-4 border-amber-400 p-4">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-amber-800">{{ count($pendingVendors) }} seller(s) waiting for admin approval</p>
                    <p class="text-xs text-amber-700">Only approved sellers can log in and publish products on the web storefront.</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($pendingVendors as $vendor)
                <div class="card">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex items-start space-x-4">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white text-lg font-bold">
                                {{ strtoupper(substr($vendor->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $vendor->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $vendor->email }} • {{ $vendor->phone ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $vendor->city->name ?? 'City N/A' }} • Submitted: {{ $vendor->created_at?->format('d M Y') }}</p>
                                @if ($vendor->hasBankDetails())
                                    <p class="text-xs text-gray-700 mt-1.5 bg-gray-50 border border-gray-200 rounded px-2.5 py-1 inline-block">
                                        Bank: <strong>{{ $vendor->bank_name }}</strong> • A/C: <span class="font-mono">{{ $vendor->masked_bank_account }}</span> • IFSC: <span class="font-mono">{{ $vendor->bank_ifsc_code }}</span>
                                        @if ($vendor->upi_id) • UPI: {{ $vendor->upi_id }} @endif
                                    </p>
                                @else
                                    <p class="text-xs text-amber-700 mt-1">Bank details not submitted</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">Approve Seller</button>
                            </form>
                            <button type="button" onclick="openSellerRejectModal({{ $vendor->id }}, '{{ addslashes($vendor->name) }}')"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">Reject</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card p-10 text-center text-gray-500">
                    No sellers pending approval right now.
                </div>
            @endforelse
        </div>
    </div>

    <div id="sellerRejectModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-lg font-bold mb-2 text-gray-900">Reject Seller Application</h3>
            <p id="sellerRejectName" class="text-sm text-gray-600 mb-3"></p>
            <form id="sellerRejectForm" method="POST">
                @csrf
                <textarea name="rejection_reason" rows="3" required minlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-4 text-sm" placeholder="Minimum 10 characters reason..."></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('sellerRejectModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold">Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSellerRejectModal(id, name) {
            document.getElementById('sellerRejectForm').action = `/admin/vendors/${id}/reject`;
            document.getElementById('sellerRejectName').textContent = `Rejecting: ${name}`;
            document.getElementById('sellerRejectModal').classList.remove('hidden');
        }
    </script>
@endsection
