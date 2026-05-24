<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit font-semibold text-2xl text-sun-900 leading-tight">
            {{ __('Skin Problems') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Create Form -->
                <div class="md:col-span-1">
                    <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-3xl border border-white p-6 sticky top-24">
                        <h3 class="text-lg font-outfit font-bold text-sun-900 mb-4">{{ isset($problem) ? 'Edit Skin Problem' : 'Add Skin Problem' }}</h3>
                        
                        <form action="{{ isset($problem) ? route('admin.problems.update', $problem) : route('admin.problems.store') }}" method="POST">
                            @csrf
                            @if(isset($problem)) @method('PUT') @endif
                            
                            <div class="mb-4">
                                <x-input-label for="problem_name" :value="__('Problem Name')" />
                                <x-text-input id="problem_name" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400" type="text" name="problem_name" :value="old('problem_name', $problem->problem_name ?? '')" required />
                                <x-input-error :messages="$errors->get('problem_name')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="description" :value="__('Description (Optional)')" />
                                <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-xl border-sun-200 focus:border-blush-400 focus:ring-blush-400 shadow-sm">{{ old('description', $problem->description ?? '') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="flex justify-end">
                                @if(isset($problem))
                                    <a href="{{ route('admin.problems.index') }}" class="mr-3 text-sm text-sun-600 hover:text-sun-900 pt-2 underline">Cancel</a>
                                @endif
                                <x-primary-button class="rounded-full bg-sun-800 hover:bg-sun-900 px-6">
                                    {{ isset($problem) ? 'Update' : 'Save' }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- List -->
                <div class="md:col-span-2">
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-3xl border border-white">
                        <div class="p-6">
                            <table class="min-w-full divide-y divide-sun-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider rounded-tl-xl">Problem</th>
                                        <th class="px-6 py-3 bg-sun-50 text-left text-xs font-medium text-sun-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 bg-sun-50 text-right text-xs font-medium text-sun-500 uppercase tracking-wider rounded-tr-xl">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-sun-100">
                                    @forelse($problems as $p)
                                        <tr class="hover:bg-sun-50 transition">
                                            <td class="px-6 py-4 text-sm font-medium text-sun-900">{{ $p->problem_name }}</td>
                                            <td class="px-6 py-4 text-sm text-sun-600 truncate max-w-xs">{{ $p->description ?? '-' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('admin.problems.edit', $p) }}" class="text-blush-500 hover:text-blush-700 mr-3">Edit</a>
                                                <form action="{{ route('admin.problems.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-8 text-center text-sun-500">No skin problems defined yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $problems->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
