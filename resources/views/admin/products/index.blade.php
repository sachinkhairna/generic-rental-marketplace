@extends('layouts.admin')

@section('title', 'All Products')
@section('header_title', 'Product Catalog & Approval')

@section('content')
    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-gray-900">All Seller Listings</h2>
                @if ($pendingCount > 0)
                    <a href="{{ route('admin.products.moderation') }}"
                        class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold hover:bg-amber-200 transition">
                        {{ $pendingCount }} Pending Approval →
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product or seller..."
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="">All Status</option>
                    @foreach (['pending', 'active', 'rejected', 'inactive'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <select name="listing_type" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="">Rent & Buy</option>
                    <option value="rent" {{ request('listing_type') === 'rent' ? 'selected' : '' }}>Rent Only</option>
                    <option value="buy" {{ request('listing_type') === 'buy' ? 'selected' : '' }}>Buy Only</option>
                    <option value="both" {{ request('listing_type') === 'both' ? 'selected' : '' }}>Rent & Buy</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">Filter</button>
            </form>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Seller</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mode / Price</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Admin Approval</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->first_image_url }}" class="w-12 h-12 rounded-lg object-cover border" alt="{{ $product->name }}">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $product->category->name ?? 'N/A' }}
                                                @if ($product->combo_tag)
                                                    • <span class="text-purple-700 font-semibold">{{ $product->combo_tag }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $product->vendor->name ?? 'N/A' }}
                                    <span class="block text-[11px] {{ ($product->vendor->status ?? '') === 'active' ? 'text-green-600' : 'text-red-600' }}">
                                        Seller: {{ ucfirst($product->vendor->status ?? 'unknown') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs font-bold uppercase">{{ $product->listing_type ?? 'rent' }}</span>
                                    <p class="font-bold text-gray-900 mt-1">₹{{ number_format($product->price_per_unit) }}</p>
                                    @if ($product->sale_price)
                                        <p class="text-xs text-emerald-700">Buy: ₹{{ number_format($product->sale_price) }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'active' => 'bg-green-100 text-green-800',
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'inactive' => 'bg-gray-100 text-gray-800',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $colors[$product->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    @if ($product->status !== 'active')
                                        <form action="{{ route('admin.products.approve', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-xs font-semibold hover:bg-green-700">Approve</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-gray-200 text-gray-800 rounded text-xs font-semibold hover:bg-gray-300">Hide from Web</button>
                                        </form>
                                    @endif
                                    @if ($product->status === 'pending')
                                        <button type="button" onclick="openListRejectModal({{ $product->id }})" class="px-3 py-1 bg-red-600 text-white rounded text-xs font-semibold hover:bg-red-700">Reject</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">{{ $products->links() }}</div>
        </div>
    </div>

    <div id="listRejectModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl">
            <h3 class="text-lg font-bold mb-3 text-gray-900">Reject Product Listing</h3>
            <form id="listRejectForm" method="POST">
                @csrf
                <textarea name="rejection_reason" rows="3" required minlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-4 text-sm" placeholder="Minimum 10 characters reason..."></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('listRejectModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold">Reject</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openListRejectModal(id) {
            document.getElementById('listRejectForm').action = `/admin/products/${id}/reject`;
            document.getElementById('listRejectModal').classList.remove('hidden');
        }
    </script>
@endsection
