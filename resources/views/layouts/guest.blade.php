<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome for Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="auth-background">
            <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
                <!-- Logo Container -->
                <div class="auth-logo-container auth-fade-in">
                    <a href="/" class="block">
                        <x-application-logo class="w-16 h-16 fill-current text-gray-700" />
                    </a>
                </div>

                <!-- Auth Card -->
                <div class="w-full max-w-md auth-card auth-slide-up p-8">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <div class="auth-footer-links auth-fade-in" style="animation-delay: 0.3s;">
                    <p class="text-white text-sm opacity-80">
                        &copy; {{ date('Y') }} {{ config('app.name', 'SandyWear') }}. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
