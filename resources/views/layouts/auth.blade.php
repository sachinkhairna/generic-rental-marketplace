<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentication') - Rental Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Left Side: Image/Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-primary-600 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-600 to-primary-900 opacity-90"></div>
            <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                <h1 class="text-5xl font-bold mb-4">Generic Rental</h1>
                <p class="text-xl text-primary-100">Rent anything, anywhere. Your trusted marketplace for events,
                    products, and services.</p>
                <div class="mt-12 flex space-x-4">
                    <div class="h-2 w-2 bg-white rounded-full"></div>
                    <div class="h-2 w-2 bg-white/50 rounded-full"></div>
                    <div class="h-2 w-2 bg-white/50 rounded-full"></div>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-between p-6 sm:p-8 overflow-y-auto">
            <div class="flex justify-end mb-4">
                @include('partials.language-switcher', ['variant' => 'light'])
            </div>
            <div class="w-full @yield('auth_max_width', 'max-w-md') mx-auto my-auto">
                <div class="lg:hidden mb-8">
                    <h1 class="text-3xl font-bold text-primary-600">Generic Rental</h1>
                </div>
                @yield('content')
            </div>
            <div class="mt-6"></div>
        </div>
    </div>
</body>

</html>
