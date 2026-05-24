<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
            {{ __('Welcome, ') }} <span class="text-blush-500">{{ Auth::user()->name }}</span> ✨
        </h2>
    </x-slot>

    <div class="py-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Hero Banner -->
            <div class="bg-gradient-to-r from-blush-100 to-sun-50 overflow-hidden shadow-sm sm:rounded-lg border border-white p-8 md:p-12 relative">
                <div class="md:w-2/3 relative z-10">
                    <h3 class="text-3xl font-outfit font-bold text-sun-900 mb-4">Discover Your Perfect Skincare Routine</h3>
                    <p class="text-sun-700 text-lg mb-8 leading-relaxed">Let our AI analyze your skin type and concerns to recommend the perfect products customized just for you.</p>
                    <a href="{{ route('user.consultation.index') }}" class="inline-flex items-center px-6 py-3 bg-blush-500 border border-transparent rounded-full font-semibold text-white uppercase tracking-widest hover:bg-blush-600 active:bg-blush-700 focus:outline-none focus:ring-2 focus:ring-blush-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Start Consultation
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
                <!-- Decorative Elements -->
                <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-1/4 translate-y-1/4 hidden md:block">
                    <svg width="300" height="300" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                      <path fill="#FF98C0" d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,81.3,-46.3C90.8,-33.5,96.9,-18.1,96.5,-2.9C96.1,12.3,89.3,27.3,79.5,39.6C69.7,51.9,56.9,61.5,42.8,68.4C28.7,75.3,13.3,79.5,-1.9,82.8C-17.1,86.1,-32.2,88.5,-45.5,82.7C-58.8,76.9,-70.3,62.9,-77.8,47.8C-85.3,32.7,-88.8,16.5,-87.3,1C-85.8,-14.5,-79.3,-29.8,-70.5,-42.6C-61.7,-55.4,-50.6,-65.7,-38.1,-73.4C-25.6,-81.1,-11.7,-86.2,2.2,-89.3C16.1,-92.4,30.5,-83.6,44.7,-76.4Z" transform="translate(100 100)" />
                    </svg>
                </div>
            </div>

            <!-- Stats & History Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Stat Card -->
                <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-t-sun-500 border-l border-r border-b border-white p-6 text-center transition transform hover:-translate-y-1">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-cream text-sun-600 mb-4 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h4 class="text-lg font-medium text-sun-600">Total Consultations</h4>
                    <p class="text-4xl font-outfit font-bold text-blush-500 mt-2">{{ $totalConsultations }}</p>
                </div>

                <!-- History -->
                <div class="md:col-span-2 bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-t-blush-500 border-l border-r border-b border-white p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-outfit font-semibold text-sun-900">Recent History</h3>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse ($consultations as $consultation)
                            <div class="p-4 bg-sun-50/50 rounded-lg border border-sun-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 transition hover:bg-sun-50">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-nude text-sun-800">
                                            {{ $consultation->skin_type }}
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-white text-sun-600 border border-sun-200">
                                            {{ $consultation->skin_problem }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-sun-500">{{ $consultation->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-sun-900">Recommendation:</p>
                                    <p class="text-sm text-blush-600 font-semibold">{{ $consultation->recommendation_result }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <p class="text-sun-500">You haven't taken any consultations yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
