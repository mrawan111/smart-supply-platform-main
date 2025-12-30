{{-- Branches Section --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Branches List -->
    <div class="lg:col-span-2 space-y-6">
        @forelse($branches as $branch)
        <div class="group bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 hover:shadow-blue-500/20 transition-all duration-500 border border-white/20 hover:border-blue-400/50 hover:scale-105">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-start gap-4 mb-5">
                        <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl shadow-2xl flex-shrink-0">
                            🏢
                        </div>
                        <div>
                            <h4 class="text-2xl font-black text-white mb-2">
                                {{ localize($branch->name) ?? translate_inc('branch') }}
                            </h4>
                            <p class="text-base text-white/70 mb-2">{{ localize($branch->name) ?? '' }} </p>
                            <p class="text-base text-white/70 mb-2">({{ $branch->branche_number ?? '' }}) </p>
                            
                            @if($branch->description)
                            <p class="text-sm text-white/60">{{ localize($branch->description) ?? '' }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-3 mb-4">
                        @if($branch->city)
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500/20 text-blue-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            </svg>
                            {{ $branch->city->name ?? '' }}
                        </span>
                        @endif
                        @if($branch->phone)
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-500/20 text-green-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            {{ $branch->phone }}
                        </span>
                        @endif
                        @if($branch->latitude && $branch->longitude)
                        <a href="https://www.google.com/maps?q={{ $branch->latitude }},{{ $branch->longitude }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-red-500/20 text-red-300 rounded-xl text-sm font-bold backdrop-blur-sm hover:bg-red-500/30 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            {{ translate_inc('view_on_map') }}
                        </a>
                        @endif
                        @if($branch->manager)
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-purple-500/20 text-purple-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $branch->manager->name }}
                        </span>
                        @endif
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold backdrop-blur-sm
                            {{ $branch->status === 'active' ? 'bg-green-500/20 text-green-300' : 'bg-gray-500/20 text-gray-300' }}">
                            {{ $branch->status === 'active' ? '✓ ' . translate_inc('active') : '✕ ' . translate_inc('inactive') }}
                        </span>
                    </div>

                    @if($branch->institutionalWorks->count() > 0)
                        <div class="pt-4 border-t border-white/10">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm font-bold text-white/80">{{ translate_inc('institutional_works') }}:</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($branch->institutionalWorks as $branchWork)
                                    @php
                                        $workTitle = is_string($branchWork->institutionalWork->title) 
                                            ? json_decode($branchWork->institutionalWork->title, true) 
                                            : $branchWork->institutionalWork->title;
                                    @endphp
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-purple-500/20 text-purple-300 rounded-lg text-xs font-semibold backdrop-blur-sm">
                                        {{ localize($workTitle) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="flex gap-3 ml-4">
                    <button wire:click="editBranch({{ $branch->id }})"
                        class="p-4 bg-blue-500/20 text-blue-300 rounded-2xl hover:bg-blue-500/30 hover:scale-110 transition-all backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button wire:click="deleteBranch({{ $branch->id }})" wire:confirm="{{ translate_inc('are_you_sure') }}"
                        class="p-4 bg-red-500/20 text-red-300 rounded-2xl hover:bg-red-500/30 hover:scale-110 transition-all backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-20 text-center border border-white/20">
            <div class="text-9xl mb-8 animate-bounce">🏢</div>
            <h3 class="text-4xl font-black text-white mb-4">{{ translate_inc('no_branches_yet') }}</h3>
            <p class="text-white/70 text-xl">{{ translate_inc('start_by_adding_first_branch') }}</p>
        </div>
        @endforelse
    </div>

    <!-- Add Branch Form with Map -->
    @include('livewire.employee.organization.includes.branch-form')
</div>