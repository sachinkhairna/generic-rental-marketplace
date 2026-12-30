@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Welcome Back') }}</h2>
        <p class="text-gray-500 mb-8">{{ __('Please enter your details to sign in.') }}</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Address') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
                    <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700">{{ __('Forgot password?') }}</a>
                </div>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember"
                    class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">{{ __('Remember me for 30 days') }}</label>
            </div>

            <button type="submit"
                class="w-full bg-primary-600 text-white py-3 rounded-lg font-semibold hover:bg-primary-700 transition shadow-md hover:shadow-lg">
                {{ __('Sign In') }}
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:text-primary-700">{{ __('Create free account') }}</a>
        </p>
    </div>
@endsection
