<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-t-blush-500 border-l border-r border-b border-white p-6 transition transform hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center">
                        <div class="p-3 rounded-md bg-blush-50 text-blush-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-neutral-500 truncate">Total Users</dt>
                                <dd class="text-3xl font-outfit font-bold text-neutral-900">{{ $totalUsers }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-t-sun-500 border-l border-r border-b border-white p-6 transition transform hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center">
                        <div class="p-3 rounded-md bg-sun-50 text-sun-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-neutral-500 truncate">Total Products</dt>
                                <dd class="text-3xl font-outfit font-bold text-neutral-900">{{ $totalProducts }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-t-sun-300 border-l border-r border-b border-white p-6 transition transform hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center">
                        <div class="p-3 rounded-md bg-nude text-sun-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-neutral-500 truncate">Total Consultations</dt>
                                <dd class="text-3xl font-outfit font-bold text-neutral-900">{{ $totalConsultations }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Consultations Table -->
            <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-lg border border-neutral-100">
                <div class="p-8 text-neutral-900">
                    <h3 class="text-xl font-outfit font-bold mb-6">Recent Consultations</h3>
                    
                    <div class="overflow-x-auto rounded-lg border border-neutral-200">
                        <table class="min-w-full divide-y divide-neutral-200">
                            <thead>
                                <tr class="bg-nude">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Skin Type</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Problem</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-neutral-100">
                                @forelse ($recentConsultations as $consultation)
                                    <tr class="hover:bg-sun-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900">{{ $consultation->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $consultation->skin_type }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $consultation->skin_problem }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-sun-100 text-sun-800">
                                                {{ $consultation->category }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $consultation->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 whitespace-nowrap text-sm text-neutral-500 text-center">No consultations found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
