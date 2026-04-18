<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FoodHub') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-white antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-black">
            <!-- Logo and branding -->
            <div class="relative z-10 text-center mb-8">
                <a href="/" class="inline-flex items-center space-x-4 group">
                    <div class="relative">
                        <!-- FH Logo -->
                        <div class="w-16 h-16 bg-orange-500 rounded-lg flex items-center justify-center group-hover:bg-orange-400 transition-colors duration-200">
                            <span class="text-white font-bold text-2xl">FH</span>
                        </div>
                        <div class="absolute -inset-1 bg-orange-500 rounded-lg opacity-0 group-hover:opacity-20 blur transition-opacity duration-200"></div>
                    </div>
                    <div class="text-left">
                        <h1 class="text-3xl font-bold text-white">FOODHUB</h1>
                        <p class="text-sm text-orange-400 font-medium">FRESH COMFORT DELIVERED</p>
                    </div>
                </a>
            </div>

            <!-- Main form container -->
            <div class="relative z-10 w-full sm:max-w-md">
                <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
                    <!-- Form content with padding -->
                    <div class="px-8 py-8">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Additional info links -->
                <div class="mt-6 text-center">
                    <div class="flex items-center justify-center space-x-6 text-sm text-gray-500">
                        @if (Route::has('terms'))
                            <a href="{{ route('terms') }}" class="hover:text-gray-300 transition-colors">
                                {{ __('Terms') }}
                            </a>
                        @endif
                        @if (Route::has('privacy'))
                            <a href="{{ route('privacy') }}" class="hover:text-gray-300 transition-colors">
                                {{ __('Privacy') }}
                            </a>
                        @endif
                        @if (Route::has('help'))
                            <a href="{{ route('help') }}" class="hover:text-gray-300 transition-colors">
                                {{ __('Help') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification container for potential future use -->
        <div id="notification-container" class="fixed top-4 right-4 z-50"></div>
    </body>
</html>
