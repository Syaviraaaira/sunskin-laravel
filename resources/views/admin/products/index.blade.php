<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
                {{ __('Skincare Products') }}
            </h2>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-blush-500 border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-blush-600 focus:bg-blush-600 active:bg-blush-700 focus:outline-none focus:ring-2 focus:ring-blush-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-3xl border border-white">
                <div class="p-6 text-sun-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-sun-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider rounded-tl-xl">Image</th>
                                <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider">Product Name</th>
                                <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider">Brand</th>
                                <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider">Skin Type</th>
                                <th class="px-6 py-3 bg-sun-50 text-right text-xs font-medium text-sun-500 uppercase tracking-wider rounded-tr-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-sun-100">
                            @forelse($products as $product)
                                <tr class="hover:bg-sun-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($product->image)
                                            <img src="{{ Storage::url($product->image) }}" class="h-10 w-10 rounded-full object-cover border border-sun-200" alt="{{ $product->product_name }}">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-nude flex items-center justify-center text-sun-500 border border-sun-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-sun-900">{{ $product->product_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-sun-600">{{ $product->brand }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-sun-600">{{ $product->category }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-sun-600">{{ $product->skin_type }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="text-blush-500 hover:text-blush-700 mr-3">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sun-500">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
