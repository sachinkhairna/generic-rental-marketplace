@extends('layouts.admin')
@section('title', 'Referral Program')
@section('header_title', 'Referral Management')

@section('content')
    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Total Referrals</p>
                <p class="text-2xl font-bold text-blue-900">{{ number_format($stats['total']) }}</p>
            </div>
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">Successful</p>
                <p class="text-2xl font-bold text-green-900">{{ number_format($stats['successful']) }}</p>
            </div>
            <div class="card bg-purple-50 border-purple-200">
                <p class="text-sm text-purple-800">Total Paid Out</p>
                <p class="text-2xl font-bold text-purple-900">₹{{ number_format($stats['total_payout']) }}</p>
            </div>
            <div class="card bg-amber-50 border-amber-200">
                <p class="text-sm text-amber-800">Pending Payout</p>
                <p class="text-2xl font-bold text-amber-900">₹{{ number_format($stats['pending_payout']) }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg"><p class="text-green-700">{{ session('success') }}</p></div>
        @endif

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Referrer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Referred User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Reward</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Payout</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($referrals as $ref)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ref->referrer->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $ref->referee->name }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($ref->reward_amount) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                        {{ $ref->status === 'successful' ? 'bg-green-100 text-green-800' : ($ref->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($ref->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                        {{ $ref->payout_status === 'paid' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($ref->payout_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($ref->status === 'successful' && $ref->payout_status === 'unpaid')
                                        <form action="{{ route('admin.growth.referrals.approve', $ref->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition shadow-sm">
                                                Approve Payout
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No referrals found yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
