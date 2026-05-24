<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sunskin') }} - Premium Skincare & Consultation</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-neutral-800 bg-neutral-50 selection:bg-sun-200 selection:text-sun-900">

    <!-- Navigation -->
    <header class="fixed top-0 z-50 w-full transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-neutral-100">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="#" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-sun-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span class="text-2xl font-bold tracking-tight font-outfit text-neutral-900">Sun<span class="text-blush-500">skin</span></span>
                    </a>
                </div>
                
                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-medium text-neutral-600 hover:text-sun-600 transition-colors">Features</a>
                    <a href="#about" class="text-sm font-medium text-neutral-600 hover:text-sun-600 transition-colors">About</a>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4 ml-4 pl-4 border-l border-neutral-200">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-sun-600 hover:text-sun-700 transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-neutral-600 hover:text-sun-600 transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white transition-all duration-200 rounded-full bg-sun-600 hover:bg-sun-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sun-600 shadow-sm hover:shadow-md">
                                        Get Started
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Decorative background elements -->
        <div class="absolute inset-0 z-0 bg-neutral-50">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-sun-50/50 rounded-l-[50px] transform translate-x-1/3"></div>
            <div class="absolute top-40 -left-48 w-96 h-96 bg-blush-100/40 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
            <div class="absolute top-20 right-20 w-72 h-72 bg-sun-200/40 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
        </div>

        <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-8 items-center">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 mb-6 text-xs font-semibold tracking-wider text-sun-700 uppercase rounded-full bg-sun-100">
                        Elevate Your Routine
                    </span>
                    <h1 class="mb-6 text-4xl font-bold tracking-tight font-outfit text-neutral-900 sm:text-5xl lg:text-6xl lg:leading-tight">
                        Discover Your True <br class="hidden lg:block">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-sun-600 to-blush-500">Natural Radiance</span>
                    </h1>
                    <p class="mb-10 text-lg leading-relaxed text-neutral-600 sm:text-xl">
                        Personalized skincare consultations and premium products tailored to your unique skin profile. Achieve the glowing, healthy skin you deserve with Sunskin.
                    </p>
                    <div class="flex flex-col space-y-4 sm:flex-row sm:space-y-0 sm:space-x-5">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium text-white transition-all duration-200 rounded-full bg-sun-600 hover:bg-sun-700 shadow-lg shadow-sun-500/30 hover:shadow-xl hover:-translate-y-0.5">
                            Start Free Consultation
                            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium transition-all duration-200 border-2 rounded-full text-neutral-700 border-neutral-200 hover:border-sun-200 hover:bg-sun-50">
                            Explore Features
                        </a>
                    </div>
                </div>
                
                <div class="relative lg:ml-10">
                    <div class="relative w-full overflow-hidden rounded-xl shadow-2xl aspect-[4/5] lg:aspect-[3/4] bg-neutral-200">
                        <!-- Abstract placeholder since we don't have an image -->
                        <div class="absolute inset-0 bg-gradient-to-br from-sun-100 via-sun-50 to-blush-50 flex items-center justify-center">
                            <svg class="w-32 h-32 text-sun-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Floating card -->
                    <div class="absolute -bottom-6 -left-6 md:-left-12 p-5 bg-white/90 backdrop-blur-md rounded-xl shadow-xl border border-white/50 max-w-[200px]">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blush-100 text-blush-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-bold text-neutral-900 text-lg">100%</span>
                        </div>
                        <p class="text-sm text-neutral-600 font-medium">Personalized Matches</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold tracking-tight font-outfit text-neutral-900 sm:text-4xl">Everything your skin needs</h2>
                <p class="mt-4 text-lg text-neutral-600">Our comprehensive platform provides you with the tools and knowledge to achieve your skincare goals.</p>
            </div>

            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <!-- Feature 1 -->
                <div class="p-8 transition-all duration-300 bg-neutral-50 rounded-xl hover:bg-white hover:shadow-xl hover:-translate-y-1 border border-transparent hover:border-neutral-100 group">
                    <div class="flex items-center justify-center w-14 h-14 mb-6 rounded-lg bg-sun-100 text-sun-600 group-hover:bg-sun-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="mb-3 text-xl font-bold text-neutral-900 font-outfit">Expert Consultation</h3>
                    <p class="text-neutral-600 leading-relaxed">Connect with skincare professionals to analyze your skin type, identify problems, and get personalized recommendations.</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 transition-all duration-300 bg-neutral-50 rounded-xl hover:bg-white hover:shadow-xl hover:-translate-y-1 border border-transparent hover:border-neutral-100 group">
                    <div class="flex items-center justify-center w-14 h-14 mb-6 rounded-lg bg-blush-100 text-blush-600 group-hover:bg-blush-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="mb-3 text-xl font-bold text-neutral-900 font-outfit">Premium Products</h3>
                    <p class="text-neutral-600 leading-relaxed">Discover curated, high-quality skincare products matched specifically to your skin profile and concerns.</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 transition-all duration-300 bg-neutral-50 rounded-xl hover:bg-white hover:shadow-xl hover:-translate-y-1 border border-transparent hover:border-neutral-100 group">
                    <div class="flex items-center justify-center w-14 h-14 mb-6 rounded-lg bg-sun-100 text-sun-600 group-hover:bg-sun-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="mb-3 text-xl font-bold text-neutral-900 font-outfit">Progress Tracking</h3>
                    <p class="text-neutral-600 leading-relaxed">Monitor your skin's journey over time with our intuitive dashboard and see the real results of your routine.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-neutral-900 py-12 border-t border-neutral-800">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center gap-2 mb-6 md:mb-0">
                <svg class="w-6 h-6 text-sun-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="text-xl font-bold tracking-tight font-outfit text-white">Sun<span class="text-blush-400">skin</span></span>
            </div>
            
            <p class="text-neutral-400 text-sm text-center md:text-left">
                &copy; {{ date('Y') }} Sunskin. All rights reserved. Crafted with care.
            </p>
        </div>
    </footer>
</body>
</html>
