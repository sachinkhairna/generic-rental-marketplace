@extends('layouts.admin')

@section('title', 'Product Moderation')
@section('header_title', 'Product Moderation Queue')

@section('content')
    <div class="space-y-6">
        {{-- Stats Card --}}
        <div class="card bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm font-medium text-blue-800">
                {{ $products->count() }} products pending moderation
            </p>
        </div>

        <div class="space-y-4">
            @forelse($products as $product)
                <div class="card p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4">
                            {{-- Product Image or Placeholder --}}
                            <div class="h-20 w-20 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0 overflow-hidden border border-gray-200">
                                @if(!empty($product->images) && is_array($product->images) && count($product->images) > 0)
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-500">
                                    Vendor: <span class="font-medium text-gray-700">{{ $product->vendor->name ?? 'Unknown Vendor' }}</span>
                                </p>
                                <p class="text-sm text-gray-500">
                                    Category: {{ $product->category->name ?? 'N/A' }} • Price: ₹{{ number_format($product->price) }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Submitted: {{ $product->created_at->format('d M Y') }} • {{ count($product->images ?? []) }} images
                                </p>
                            </div>
                        </div>

                        <div class="flex space-x-2 flex-shrink-0">
                            <form action="{{ route('admin.products.approve', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition">
                                    Approve
                                </button>
                            </form>
                            <button onclick="openRejectModal({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition">
                                Reject
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card p-12 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-lg font-medium">No products pending moderation</p>
                    <p class="text-sm mt-1">All products have been reviewed!</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Reject Modal --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl transform transition-all">
            <h3 class="text-lg font-bold mb-4 text-gray-900">Reject Product</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason *</label>
                    <textarea name="rejection_reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none" placeholder="e.g., Images are blurry, price is too high..." required></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Reject Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(id, name) {
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('rejectForm').action = `/admin/products/${id}/reject`;
        }
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            // Clear textarea when closing
            document.querySelector('textarea[name="rejection_reason"]').value = '';
        }
    </script>
@endsection
