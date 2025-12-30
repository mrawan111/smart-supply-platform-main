<div>
    {{-- Branches Section --}}
    @if ($branchesList = get_active_branches_by_org($organization_id))
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-8">
                <div class="h-1 w-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full"></div>
                <h4 class="text-3xl font-bold text-gray-900">{{ translate_inc('Our Branches') }}</h4>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-6">
                @foreach ($branchesList as $branch)
                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 hover:border-indigo-200 transform hover:-translate-y-1">
                        {{-- Branch Header --}}
                        <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 p-6 overflow-hidden">
                            {{-- Decorative circles --}}
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                            <div class="absolute -bottom-8 -left-8 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                            
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mb-3">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                </div>
                                <h5 class="text-xl font-bold text-white mb-2 leading-tight">
                                    {{ localize($branch->name) }}
                                </h5>
                                @if ($branch->description && localize($branch->description))
                                    <p class="text-sm text-indigo-50 leading-relaxed line-clamp-2">
                                        {{ localize($branch->description) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Branch Details --}}
                        <div class="p-6 space-y-4">
                            {{-- Address --}}
                            @if ($branch->address || $branch->city)
                                <div class="flex items-start gap-3 group/item">
                                    <div class="bg-indigo-50 rounded-lg p-2 group-hover/item:bg-indigo-100 transition-colors">
                                        <svg class="w-5 h-5 text-indigo-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div class="text-sm text-gray-700 flex-1 leading-relaxed">
                                        @if ($branch->address)
                                            <span class="block font-medium">{{ $branch->address }}</span>
                                        @endif
                                        @if ($branch->city || $branch->state)
                                            <span class="block text-gray-600">
                                                {{ collect([$branch->city, $branch->state])->filter()->implode(', ') }}
                                            </span>
                                        @endif
                                        @if ($branch->postal_code)
                                            <span class="block text-gray-600">{{ $branch->postal_code }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Phone --}}
                            @if ($branch->phone)
                                <div class="flex items-center gap-3 group/item">
                                    <div class="bg-green-50 rounded-lg p-2 group-hover/item:bg-green-100 transition-colors">
                                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <a href="tel:{{ $branch->phone }}" class="text-sm font-medium text-gray-700 hover:text-green-600 transition-colors">
                                        {{ $branch->phone }}
                                    </a>
                                </div>
                            @endif

                            {{-- Email --}}
                            @if ($branch->email)
                                <div class="flex items-center gap-3 group/item">
                                    <div class="bg-blue-50 rounded-lg p-2 group-hover/item:bg-blue-100 transition-colors">
                                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <a href="mailto:{{ $branch->email }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors truncate flex-1">
                                        {{ $branch->email }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Map Link --}}
                        @if ($branch->latitude && $branch->longitude)
                            <div class="px-6 pb-6">
                                <a href="https://www.google.com/maps?q={{ $branch->latitude }},{{ $branch->longitude }}" 
                                   target="_blank"
                                   class="group/btn flex items-center justify-center gap-2 w-full px-4 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 text-sm font-semibold shadow-md hover:shadow-lg transform hover:scale-105">
                                    <svg class="w-5 h-5 transition-transform group-hover/btn:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                    {{ translate_inc('View on Map') }}
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @else
        {{-- No Branches Found State --}}
        <div class="text-center py-16 px-4">
            <div class="max-w-md mx-auto">
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-8 border border-indigo-100">
                    <div class="bg-white rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 shadow-md">
                        <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ translate_inc('no-branch-found') }}</h3>
                    <p class="text-gray-600 text-sm">Check back soon for branch locations near you.</p>
                </div>
            </div>
        </div>
    @endif
</div>