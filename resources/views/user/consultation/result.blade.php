<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
            {{ __('Rekomendasi Untuk Anda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-white">
                <div class="p-8 sm:p-14 text-center">
                    
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-blush-50 text-blush-500 mb-8 shadow-inner border border-blush-100">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>

                    <h3 class="text-3xl sm:text-4xl font-outfit font-bold text-sun-900 mb-4">Kami Menemukan Produk yang Tepat!</h3>
                    <p class="text-sun-600 text-lg max-w-2xl mx-auto mb-10">Berdasarkan kulit {{ strtolower($consultation->skin_type) }} Anda dan masalah terkait {{ strtolower($consultation->skin_problem) }}, AI kami merekomendasikan {{ strtolower($consultation->category) }} ini.</p>

                    <div class="bg-gradient-to-br from-cream to-white p-8 rounded-3xl border border-sun-100 shadow-sm relative overflow-hidden text-left max-w-2xl mx-auto">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-32 h-32 text-blush-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
                        </div>
                        
                        <div class="relative z-10">
                            <div class="uppercase tracking-widest text-xs font-bold text-blush-500 mb-2">Produk Rekomendasi</div>
                            <h4 class="text-2xl font-outfit font-bold text-sun-900 mb-4">{{ $consultation->recommendation_result }}</h4>
                            
                            @php
                                $details = json_decode($consultation->recommendation_description, true);
                            @endphp
                            
                            @if(is_array($details) && isset($details['description']))
                                <div class="flex flex-col md:flex-row gap-6 items-start">
                                    @if(isset($details['picture_src']) && $details['picture_src'])
                                        <div class="shrink-0">
                                            <img src="{{ $details['picture_src'] }}" alt="Product Image" class="w-32 h-32 object-contain rounded-xl border border-neutral-100 bg-white shadow-sm p-2">
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sun-700 leading-relaxed text-sm mb-3">{{ $details['description'] }}</p>
                                        @if(isset($details['notable_effects']) && $details['notable_effects'])
                                            <div class="flex flex-wrap gap-2 mb-3">
                                                @foreach(explode(',', $details['notable_effects']) as $effect)
                                                    <span class="px-2 py-1 bg-sun-100 text-sun-700 rounded text-xs font-medium">{{ trim($effect) }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if(isset($details['price']) && $details['price'])
                                            <p class="text-blush-600 font-bold">{{ $details['price'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @elseif($consultation->recommendation_description)
                                <p class="text-sun-700 leading-relaxed">{{ $consultation->recommendation_description }}</p>
                            @else
                                <p class="text-sun-700 leading-relaxed">Produk ini diformulasikan khusus untuk mengatasi {{ strtolower($consultation->skin_problem) }} sembari menjaga keseimbangan kulit {{ strtolower($consultation->skin_type) }} Anda.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-12 flex flex-col sm:flex-row justify-center items-center gap-4">
                        <a href="{{ route('user.dashboard') }}" class="w-full sm:w-auto px-8 py-3 bg-white border border-sun-200 text-sun-700 font-medium rounded-full hover:bg-sun-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sun-200 transition shadow-sm">
                            Kembali ke Dashboard
                        </a>
                        <a href="{{ route('user.consultation.index') }}" class="w-full sm:w-auto px-8 py-3 bg-blush-500 border border-transparent text-white font-medium rounded-full hover:bg-blush-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blush-500 transition shadow-md hover:shadow-lg">
                            Ulangi Konsultasi
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
