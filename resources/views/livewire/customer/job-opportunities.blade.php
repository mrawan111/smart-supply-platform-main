<div>
    <main class="px-4 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('job_opportunities') }} 💼</h2>
                    <p class="text-gray-600">{{ translate_inc('career_opportunities') }}</p>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    
                    <!-- Search Input -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            {{ translate_inc('search') }}
                        </label>
                        <input 
                            type="text" 
                            wire:model.live.debounce.500ms="search"
                            placeholder="{{ translate_inc('search_jobs') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            {{ translate_inc('category') }}
                        </label>
                        <select 
                            wire:model.live="selectedCategory"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >
                            <option value="">{{ translate_inc('all_categories') }}</option>
                            @foreach($JobCategory as $category)
                                <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Job Type Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ translate_inc('job_type') }}
                        </label>
                        <select 
                            wire:model.live="selectedType"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >
                            <option value="">{{ translate_inc('all_types') }}</option>
                            <option value="full_time">{{ translate_inc('full_time') }}</option>
                            <option value="part_time">{{ translate_inc('part_time') }}</option>
                            <option value="remote">{{ translate_inc('remote') }}</option>
                            <option value="contract">{{ translate_inc('contract') }}</option>
                        </select>
                    </div>

                    <!-- Salary Range -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ translate_inc('salary_range') }}
                        </label>
                        <div class="flex gap-2">
                            <input 
                                type="number" 
                                wire:model.live.debounce.500ms="salaryMin"
                                placeholder="{{ translate_inc('min') }}"
                                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            >
                            <input 
                                type="number" 
                                wire:model.live.debounce.500ms="salaryMax"
                                placeholder="{{ translate_inc('max') }}"
                                class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            >
                        </div>
                    </div>

                </div>

                <!-- Filter Actions -->
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        <span class="font-semibold">{{ count($jobOffers) }}</span> {{ translate_inc('jobs_found') }}
                    </div>
                    <button 
                        wire:click="resetFilters"
                        class="px-4 py-2 text-sm font-semibold text-gray-700 hover:text-red-600 transition flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        {{ translate_inc('reset_filters') }}
                    </button>
                </div>
            </div>

            <!-- Jobs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($jobOffers as $job)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift">
                    <div class="p-6">
                        <!-- Header with Category Badge -->
                        <div class="flex items-start justify-between mb-4">
                            <span class="px-3 py-1 bg-{{ $job['color'] }}-100 text-{{ $job['color'] }}-700 text-xs rounded-full font-semibold">
                                {{ $job['category'] }}
                            </span>
                            @if($job['days_remaining'] !== null && $job['days_remaining'] > 0)
                            <span class="text-xs text-red-600 font-semibold">
                                {{ round($job['days_remaining'],1) }} {{ translate_inc('days_left') }}
                            </span>
                            @endif
                        </div>

                        <!-- Job Title -->
                        <h3 class="text-lg font-black text-gray-900 mb-2">{{ $job['title'] }}</h3>
                        
                        <!-- Organization -->
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="text-sm text-gray-600">{{ $job['organization'] }}</span>
                        </div>

                        <!-- Description -->
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $job['description'] }}</p>

                        <!-- Job Details -->
                        <div class="space-y-2 mb-4">
                            <!-- Location -->
                            @if($job['location'])
                            <div class="flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-gray-600">{{ $job['location'] }}</span>
                            </div>
                            @endif

                            <!-- Job Type -->
                            <div class="flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-gray-600">{{ $job['type_label'] }}</span>
                            </div>

                            <!-- Salary Range -->
                            @if($job['salary_min'] || $job['salary_max'])
                            <div class="flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-gray-600 font-semibold">
                                    @if($job['salary_min'] && $job['salary_max'])
                                        {{ number_format($job['salary_min'], 0) }} - {{ number_format($job['salary_max'], 0) }} {{ translate_inc('sar') }}
                                    @elseif($job['salary_min'])
                                        {{ translate_inc('from') }} {{ number_format($job['salary_min'], 0) }} {{ translate_inc('sar') }}
                                    @else
                                        {{ translate_inc('up_to') }} {{ number_format($job['salary_max'], 0) }} {{ translate_inc('sar') }}
                                    @endif
                                </span>
                            </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <a  href="/customer/job-opportunities/{{ $job['id']  }}" wire:navigate  class="w-full px-4 py-3 bg-gradient-to-r from-{{ $job['color'] }}-600 to-{{ $job['color'] }}-700 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ translate_inc('view_details') }}
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-500 text-lg">{{ translate_inc('no_jobs_available') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>
</div>