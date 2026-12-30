@extends('layouts.admin')

@section('title', 'Seller Details')
@section('header_title', 'Seller: ' . $vendor->name)

@section('content')
    <div class="space-y-6">
        <a href="{{ route('admin.vendors.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Sellers
        </a>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="flex items-center mb-6">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white text-2xl font-bold">
                            {{ strtoupper(substr($vendor->name, 0, 1)) }}
                        </div>
                        <div class="ml-4">
                            <h2 class="text-xl font-bold text-gray-900">{{ $vendor->name }}</h2>
                            <p class="text-sm text-gray-500">{{ $vendor->email }} • {{ $vendor->phone ?? 'N/A' }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                {{ $vendor->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($vendor->status) }}
                            </span>
                        </div>
                    </div>

                    @php
                        $totalBookingsCount = $vendor->bookings()->count();
                        $totalRevenue = $vendor->bookings()->where('status', 'completed')->sum('total_amount');
                        $commissionPaid = $vendor->bookings()->where('status', 'completed')->sum('platform_fee');
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Products</p>
                            <p class="text-lg font-bold text-gray-900">{{ $vendor->products->count() }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Bookings</p>
                            <p class="text-lg font-bold text-gray-900">{{ $totalBookingsCount }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Completed Revenue</p>
                            <p class="text-lg font-bold text-gray-900">₹{{ number_format($totalRevenue) }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Commission Paid</p>
                            <p class="text-lg font-bold text-gray-900">₹{{ number_format($commissionPaid) }}</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Products Listed ({{ $vendor->products->count() }})</h3>
                    <div class="space-y-2">
                        @forelse ($vendor->products as $prod)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg text-sm">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $prod->name }}</p>
                                    <p class="text-xs text-gray-500">₹{{ number_format($prod->price_per_unit) }} • {{ ucfirst($prod->status) }}</p>
                                </div>
                                @if ($prod->status === 'pending')
                                    <form action="{{ route('admin.products.approve', $prod->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-xs font-semibold">Approve</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No products listed yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Account Overview</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Plan</span>
                            <span class="font-semibold">{{ $vendor->activeSubscription?->plan?->name ?? 'Free Tier' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">City</span>
                            <span class="font-medium">{{ $vendor->city->name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Joined</span>
                            <span class="font-medium">{{ $vendor->created_at?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payout Bank Details</h3>
                    @if ($vendor->hasBankDetails())
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600">Holder</span>
                                <span class="font-medium text-right">{{ $vendor->bank_account_holder }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600">Bank</span>
                                <span class="font-medium text-right">{{ $vendor->bank_name }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600">Account No.</span>
                                <span class="font-mono font-medium">{{ $vendor->bank_account_number }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600">IFSC Code</span>
                                <span class="font-mono font-medium">{{ $vendor->bank_ifsc_code }}</span>
                            </div>
                            @if ($vendor->bank_branch_name)
                                <div class="flex justify-between gap-2">
                                    <span class="text-gray-600">Branch</span>
                                    <span class="font-medium text-right">{{ $vendor->bank_branch_name }}</span>
                                </div>
                            @endif
                            @if ($vendor->upi_id)
                                <div class="flex justify-between gap-2">
                                    <span class="text-gray-600">UPI ID</span>
                                    <span class="font-mono font-medium">{{ $vendor->upi_id }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-sm text-amber-700">No bank details provided yet.</p>
                    @endif
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Admin Actions</h3>
                    <div class="space-y-2">
                        @if ($vendor->status === 'pending')
                            <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 text-sm">Approve Seller</button>
                            </form>
                        @else
                            <form action="{{ route('admin.vendors.toggle-status', $vendor->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full btn-secondary text-sm">
                                    {{ $vendor->status === 'active' ? 'Suspend Seller (Hide Products)' : 'Reactivate Seller' }}
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="block w-full text-center btn-secondary text-sm">Edit Details</a>
                        <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST" onsubmit="return confirm('Delete this seller?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full btn-secondary text-red-600 text-sm">Delete Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
