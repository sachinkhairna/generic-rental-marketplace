@extends('layouts.admin')

@section('title', 'Trust & Moderation')
@section('header_title', 'Trust & Moderation Center')

@section('content')
    <div class="space-y-6">
        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="card bg-red-50 border-red-200">
                <p class="text-sm text-red-800">Total Reports</p>
                <p class="text-2xl font-bold text-red-900">{{ $stats['total_reports'] }}</p>
            </div>
            <div class="card bg-amber-50 border-amber-200">
                <p class="text-sm text-amber-800">Pending Reviews</p>
                <p class="text-2xl font-bold text-amber-900">{{ $stats['pending_reviews'] }}</p>
            </div>
            <div class="card bg-purple-50 border-purple-200">
                <p class="text-sm text-purple-800">Fake Listings</p>
                <p class="text-2xl font-bold text-purple-900">{{ $stats['fake_listings'] }}</p>
            </div>
            <div class="card bg-blue-50 border-blue-200">
                <p class="text-sm text-blue-800">Spam Detected</p>
                <p class="text-2xl font-bold text-blue-900">{{ $stats['spam_detected'] }}</p>
            </div>
            <div class="card bg-green-50 border-green-200">
                <p class="text-sm text-green-800">Avg Trust Score</p>
                <p class="text-2xl font-bold text-green-900">{{ number_format($stats['trust_score_avg'], 1) }}</p>
            </div>
        </div>

        {{-- Reports List --}}
        <div class="card overflow-hidden p-0">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Recent Reports</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Target</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Reporter</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($reports as $report)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $report->reason }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ class_basename($report->reportable_type) }} #{{ $report->reportable_id }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $report->reporter->name ?? 'Unknown' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $report->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                        {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-800' :
                                          ($report->status === 'resolved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.moderation.show', $report->id) }}"
                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No reports found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
@endsection
