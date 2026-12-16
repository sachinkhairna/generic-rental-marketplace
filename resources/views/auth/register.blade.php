@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
        <p class="text-gray-500 mb-8">Join our marketplace today.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Role Selection -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="customer" class="peer sr-only" checked>
                    <div
                        class="p-4 rounded-lg border-2 border-gray-200 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition text-center">
                        <p class="font-semibold text-gray-900">Customer</p>
                        <p class="text-xs text-gray-500">I want to rent</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="vendor" class="peer sr-only">
                    <div
                        class="p-4 rounded-lg border-2 border-gray-200 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition text-center">
                        <p class="font-semibold text-gray-900">Vendor</p>
                        <p class="text-xs text-gray-500">I want to sell/rent out</p>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition outline-none">
            </div>

            <button type="submit"
                class="w-full bg-primary-600 text-white py-3 rounded-lg font-semibold hover:bg-primary-700 transition shadow-md hover:shadow-lg">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:text-primary-700">Sign in</a>
        </p>
    </div>
@endsection
