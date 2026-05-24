<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sunskin') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-neutral-900 antialiased bg-neutral-50">
        <div class="flex min-h-screen">
            <!-- Left Pane (Decorative) -->
            <div class="hidden lg:flex lg:w-1/2 relative bg-sun-900 overflow-hidden">
                <!-- Abstract decorative shapes -->
                <div class="absolute top-0 left-0 w-full h-full opacity-40 mix-blend-multiply">
                    <div class="absolute -top-48 -left-48 w-96 h-96 bg-sun-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
                    <div class="absolute bottom-20 -right-20 w-72 h-72 bg-blush-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
                </div>
                
                <div class="relative z-10 flex flex-col justify-center px-16 py-12 w-full h-full">
                    <a href="/" class="flex items-center gap-2 mb-16">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span class="text-3xl font-bold tracking-tight font-outfit text-white">Sun<span class="text-blush-400">skin</span></span>
                    </a>
                    
                    <h2 class="text-4xl font-bold text-white mb-6 font-outfit leading-tight">Elevate your skincare journey</h2>
                    <p class="text-sun-100 text-lg max-w-md">Discover personalized routines and premium products crafted specifically for your unique skin profile.</p>
                </div>
            </div>

            <!-- Right Pane (Auth Form) -->
            <div class="flex flex-col justify-center w-full lg:w-1/2 px-6 py-12 lg:px-16 xl:px-24">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex justify-center mb-10">
                    <a href="/" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-sun-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span class="text-2xl font-bold tracking-tight font-outfit text-neutral-900">Sun<span class="text-blush-500">skin</span></span>
                    </a>
                </div>

                <div class="w-full max-w-md mx-auto">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
