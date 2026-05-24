<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
            {{ __('Skin Consultation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-[2rem] border border-white relative">
                
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-nude via-blush-400 to-sun-300"></div>

                <div class="p-8 sm:p-12">
                    <div class="text-center mb-10">
                        <h3 class="text-3xl font-outfit font-bold text-sun-900 mb-2">Let's Analyze Your Skin</h3>
                        <p class="text-sun-500">Tell us about your skin so our AI can curate the perfect recommendation.</p>
                    </div>

                    <form method="POST" action="{{ route('user.consultation.store') }}" class="space-y-8">
                        @csrf

                        <!-- Skin Type -->
                        <div>
                            <x-input-label for="skin_type" :value="__('1. What is your skin type?')" class="text-lg font-medium text-sun-800 mb-3" />
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($skinTypes as $type)
                                    <div>
                                        <input type="radio" name="skin_type" id="type_{{ $type }}" value="{{ $type }}" class="peer hidden" required>
                                        <label for="type_{{ $type }}" class="block text-center px-4 py-3 border border-sun-200 rounded-2xl cursor-pointer transition-all peer-checked:bg-blush-50 peer-checked:border-blush-400 peer-checked:text-blush-700 hover:bg-sun-50 text-sun-700 font-medium shadow-sm">
                                            {{ $type }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('skin_type')" class="mt-2" />
                        </div>

                        <!-- Skin Problem -->
                        <div>
                            <x-input-label for="skin_problem" :value="__('2. What is your primary skin concern?')" class="text-lg font-medium text-sun-800 mb-3" />
                            <select name="skin_problem" id="skin_problem" class="block w-full border-sun-200 focus:border-blush-400 focus:ring-blush-400 rounded-2xl shadow-sm text-sun-700 py-3 px-4 bg-white/50 backdrop-blur-sm" required>
                                <option value="" disabled selected>Select a concern</option>
                                @foreach($skinProblems as $problem)
                                    <option value="{{ $problem->problem_name }}">{{ $problem->problem_name }}</option>
                                @endforeach
                                <!-- Fallback if DB is empty -->
                                @if($skinProblems->isEmpty())
                                    <option value="Acne">Acne / Breakouts</option>
                                    <option value="Dark Spots">Dark Spots / Hyperpigmentation</option>
                                    <option value="Aging">Aging / Wrinkles</option>
                                    <option value="Redness">Redness / Rosacea</option>
                                    <option value="Dullness">Dullness</option>
                                    <option value="Texture">Uneven Texture</option>
                                @endif
                            </select>
                            <x-input-error :messages="$errors->get('skin_problem')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div>
                            <x-input-label for="category" :value="__('3. Which product type are you looking for?')" class="text-lg font-medium text-sun-800 mb-3" />
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($categories as $category)
                                    <div>
                                        <input type="radio" name="category" id="cat_{{ $category }}" value="{{ $category }}" class="peer hidden" required>
                                        <label for="cat_{{ $category }}" class="block text-center px-4 py-3 border border-sun-200 rounded-2xl cursor-pointer transition-all peer-checked:bg-blush-50 peer-checked:border-blush-400 peer-checked:text-blush-700 hover:bg-sun-50 text-sun-700 font-medium shadow-sm">
                                            {{ $category }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full flex justify-center items-center px-6 py-4 border border-transparent text-lg font-medium rounded-full text-white bg-sun-800 hover:bg-sun-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sun-900 shadow-xl transition transform hover:-translate-y-1">
                                Get Recommendation
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
