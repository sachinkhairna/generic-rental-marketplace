@extends('layouts.admin')

@section('title', 'Coupons & Offers')
@section('header_title', 'Coupon Engine')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Active Coupons</h2>
                <p class="text-sm text-gray-500">Manage discount coupons and offers</p>
            </div>
            <a href="{{ route('admin.growth.coupons.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Coupon
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($coupons as $coupon)
                @php
                    $statusColors = [
                        'active' => 'border-green-500 bg-green-50',
                        'scheduled' => 'border-blue-500 bg-blue-50',
                        'expired' => 'border-gray-400 bg-gray-50',
                        'disabled' => 'border-red-400 bg-red-50',
                        'draft' => 'border-amber-500 bg-amber-50',
                    ];
                    $borderColor = $statusColors[$coupon->status] ?? 'border-gray-300';
                @endphp
                <div class="card border-l-4 {{ $borderColor }} relative group hover:shadow-lg transition-all duration-300">
                    <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition flex space-x-1">
                        <a href="{{ route('admin.growth.coupons.edit', $coupon->id) }}" class="p-1.5 bg-white rounded-full shadow text-blue-600 hover:text-blue-800" title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.growth.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Delete this coupon?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 bg-white rounded-full shadow text-red-600 hover:text-red-800" title="Delete">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>

                    <div class="flex justify-between items-start mb-3">
                        <span class="px-2.5 py-1 bg-white/80 backdrop-blur text-gray-800 text-xs font-bold rounded font-mono border border-gray-200">{{ $coupon->code }}</span>
                        <span class="text-[10px] uppercase tracking-wider font-semibold text-gray-500">{{ $coupon->type }}</span>
                    </div>
                    
                    <p class="text-xl font-bold text-gray-900 mb-1">{{ $coupon->formatted_discount }}</p>
                    <p class="text-xs text-gray-500 mb-1">Min order: ₹{{ number_format($coupon->min_order_amount) }}</p>
                    <p class="text-xs font-semibold text-purple-700 mb-3">Target: {{ $coupon->target_label }}</p>
                    
                    <div class="mt-4 pt-3 border-t border-gray-200/60 flex justify-between text-xs text-gray-600">
                        <span>Used: <strong class="text-gray-900">{{ $coupon->usage_count }}</strong> / {{ $coupon->usage_limit ?: '∞' }}</span>
                        <span>Expires: <strong class="text-gray-900">{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('d M Y') }}</strong></span>
                    </div>
                    
                    <div class="mt-3 flex items-center justify-between">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                            {{ $coupon->status === 'active' ? 'bg-green-100 text-green-800' : 
                               ($coupon->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($coupon->status) }}
                        </span>
                        <form action="{{ route('admin.growth.coupons.toggle', $coupon->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-semibold {{ $coupon->status === 'active' ? 'text-red-600 hover:underline' : 'text-green-600 hover:underline' }}">
                                {{ $coupon->status === 'active' ? 'Disable' : 'Activate' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <p>No coupons found. Create your first coupon!</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection