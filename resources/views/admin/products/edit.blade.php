<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
            {{ __('Edit Product: ') }} {{ $product->product_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-3xl border border-white">
                <div class="p-8 text-sun-900">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="product_name" :value="__('Product Name')" />
                                <x-text-input id="product_name" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="text" name="product_name" :value="old('product_name', $product->product_name)" required autofocus />
                                <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="brand" :value="__('Brand')" />
                                <x-text-input id="brand" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="text" name="brand" :value="old('brand', $product->brand)" required />
                                <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="category" :value="__('Category')" />
                                <x-text-input id="category" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="text" name="category" :value="old('category', $product->category)" required />
                                <x-input-error :messages="$errors->get('category')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="skin_type" :value="__('Skin Type')" />
                                <x-text-input id="skin_type" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="text" name="skin_type" :value="old('skin_type', $product->skin_type)" required />
                                <x-input-error :messages="$errors->get('skin_type')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="price" :value="__('Price ($)')" />
                            <x-text-input id="price" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="number" step="0.01" name="price" :value="old('price', $product->price)" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="4" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400 shadow-sm" required>{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="image" :value="__('Product Image (Leave blank to keep current)')" />
                            
                            @if($product->image)
                                <div class="mt-2 mb-4">
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->product_name }}" class="h-20 w-20 object-cover rounded-xl border border-sun-200">
                                </div>
                            @endif

                            <input id="image" class="block mt-1 w-full text-sm text-sun-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blush-50 file:text-blush-700 hover:file:bg-blush-100 transition" type="file" name="image" accept="image/*" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.products.index') }}" class="underline text-sm text-sun-600 hover:text-sun-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blush-500 mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <x-primary-button class="rounded-full bg-sun-800 hover:bg-sun-900 focus:bg-sun-900 active:bg-sun-900 px-6">
                                {{ __('Update Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
