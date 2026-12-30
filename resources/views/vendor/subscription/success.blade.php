@extends('layouts.vendor')

@section('title', 'Subscription Activated')
@section('header_title', 'Subscription Activated')

@section('content')
    <div class="max-w-2xl mx-auto text-center">
        <div class="card">
            <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-2">Congratulations!</h2>
            <p class="text-gray-600 mb-6">
                Your <strong class="text-purple-600">{{ $plan->name }}</strong> plan is now active.
            </p>

            @if (!empty($plan->features))
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-6 mb-6 text-left">
                    <h3 class="font-semibold text-gray-900 mb-3">Included Benefits:</h3>
                    <ul class="space-y-2">
                        @foreach ($plan->features as $feature)
                            <li class="flex items-start text-sm text-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800">
                    <strong>Reference ID:</strong> {{ $transactionId }}<br>
                    <strong>Valid Until:</strong> {{ now()->addDays($plan->duration_days ?? 30)->format('d M Y') }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('vendor.dashboard') }}" class="btn-primary inline-flex items-center justify-center">
                    Go to Dashboard
                </a>
                <a href="{{ route('vendor.products.index') }}" class="btn-secondary inline-flex items-center justify-center">
                    Manage Products
                </a>
            </div>
        </div>
    </div>
@endsection
