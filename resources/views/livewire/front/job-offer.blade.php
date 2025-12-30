<div>
    <div dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-12 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">
    
    <div class="container max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar Filters -->
            <aside class="lg:w-80 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                    
                    <!-- Filter Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-black text-gray-900 flex items-center gap-2">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            {{ translate_inc('filters') }}
                        </h2>
                        <button wire:click="clearFilters" class="text-sm text-purple-600 font-bold hover:text-purple-700">
                            {{ translate_inc('clear_all') }}
                        </button>
                    </div>

                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('search') }}</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                wire:model.live.debounce.500ms="search"
                                placeholder="{{ translate_inc('search_jobs') }}..."
                                class="w-full px-4 py-3 pr-10 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none"
                            >
                            <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Category Filter -->
               <div class="mb-6">
    <label class="block text-sm font-bold text-gray-700 mb-3">{{ translate_inc('category') }}</label>

    <!-- Scrollable container -->
    <div class="space-y-2 max-h-64 overflow-y-auto pr-1 scrollbar-thin scrollbar-thumb-purple-300 scrollbar-track-gray-100 rounded-lg">
        <label class="flex items-center p-3 {{ empty($selectedCategories) ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
            <input 
                type="checkbox" 
                wire:model.live="selectedCategories"
                value=""
                class="w-5 h-5 text-purple-600 rounded"
                {{ empty($selectedCategories) ? 'checked' : '' }}
            >
            <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('all_categories') }}</span>
            <span class="mr-auto text-sm text-gray-500">({{ $totalJobs }})</span>
        </label>
        
        @foreach($categories as $category)
            <label class="flex items-center p-3 {{ in_array($category->id, $selectedCategories) ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                <input 
                    type="checkbox" 
                    wire:click="toggleCategory({{ $category->id }})"
                    {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}
                    class="w-5 h-5 text-purple-600 rounded"
                >
                <span class="mr-3 font-semibold text-gray-700">{{ localize($category->name) }}</span>
                <span class="mr-auto text-sm text-gray-500">{{ $category->job_offers_count }}</span>
            </label>
        @endforeach
    </div>
</div>


                    <!-- Budget Range -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3">{{ translate_inc('budget_range') }}</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 {{ $budgetRange == 'under_200k' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="budgetRange" value="under_200k" name="budget" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('under_200k') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $budgetRange == '200k_500k' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="budgetRange" value="200k_500k" name="budget" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">200,000 - 500,000 {{ translate_inc('egp_short') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $budgetRange == '500k_1m' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="budgetRange" value="500k_1m" name="budget" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">500,000 - 1,000,000 {{ translate_inc('egp_short') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $budgetRange == 'over_1m' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="budgetRange" value="over_1m" name="budget" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('over_1m') }}</span>
                            </label>
                        </div>
                    </div>

                    <!-- Location Filter -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3">{{ translate_inc('location') }}</label>
                        <select wire:model.live="location" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none font-semibold">
                            <option value="">{{ translate_inc('all_locations') }}</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ localize($city->name) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3">{{ translate_inc('status') }}</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 {{ $status == 'all' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="status" value="all" name="status" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('all') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $status == 'new' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="status" value="new" name="status" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('new') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $status == 'urgent' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="status" value="urgent" name="status" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('urgent') }}</span>
                            </label>
                            <label class="flex items-center p-3 {{ $status == 'featured' ? 'bg-purple-50 border-2 border-purple-200' : 'bg-gray-50 hover:bg-purple-50' }} rounded-lg cursor-pointer transition-all">
                                <input type="radio" wire:model.live="status" value="featured" name="status" class="w-5 h-5 text-purple-600">
                                <span class="mr-3 font-semibold text-gray-700">{{ translate_inc('featured') }}</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">{{ translate_inc('sort_by') }}</label>
                        <select wire:model.live="sortBy" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none font-semibold">
                            <option value="newest">{{ translate_inc('newest') }}</option>
                            <option value="salary_high">{{ translate_inc('salary_high_first') }}</option>
                            <option value="salary_low">{{ translate_inc('salary_low_first') }}</option>
                            <option value="applications">{{ translate_inc('applications_count') }}</option>
                        </select>
                    </div>

                </div>
            </aside>

            <!-- Job Listings -->
            <main class="flex-1">
                
                <!-- Results Header -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-gray-900 mb-1">{{ translate_inc('available_jobs') }}</h2>
                            <p class="text-gray-600">{{ translate_inc('found') }} <span class="font-bold text-purple-600">{{ $totalJobs }}</span> {{ translate_inc('job_opportunities') }}</p>
                        </div>
                        <div wire:loading class="flex items-center gap-2 text-purple-600">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="font-semibold">{{ translate_inc('loading') }}...</span>
                        </div>
                    </div>
                </div>

                <!-- Jobs Grid -->
                <div class="grid md:grid-cols-2 gap-6">
                    @php
                        $colorSchemes = [
                            ['bg_from' => 'from-blue-500', 'bg_to' => 'to-indigo-600'],
                            ['bg_from' => 'from-purple-500', 'bg_to' => 'to-pink-600'],
                            ['bg_from' => 'from-green-500', 'bg_to' => 'to-emerald-600'],
                            ['bg_from' => 'from-orange-500', 'bg_to' => 'to-red-600'],
                            ['bg_from' => 'from-cyan-500', 'bg_to' => 'to-blue-600'],
                            ['bg_from' => 'from-pink-500', 'bg_to' => 'to-rose-600'],
                        ];
                    @endphp

                    @forelse($jobOffers as $key => $item)
                        @php
                            $scheme = $colorSchemes[$key % count($colorSchemes)];
                            $isNew = $item->created_at->gt(now()->subDays(7));
                            $isUrgent = $item->deadline && $item->deadline->lte(now()->addDays(7));
                        @endphp
                        
                        <!-- Job Card -->
                        <div class="job-card-hover bg-white rounded-3xl p-6 border-2 border-gray-100 shadow-lg transition-all hover:shadow-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex gap-2">
                                    @if($isNew)
                                        <span class="px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                                            {{ translate_inc('new') }}
                                        </span>
                                    @endif
                                    @if($isUrgent)
                                        <span class="px-4 py-1 bg-red-100 text-red-700 rounded-full text-sm font-bold">
                                            {{ translate_inc('urgent') }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-gray-500 text-sm font-semibold">
                                    {{ $item->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <div class="flex items-start gap-4 mb-4">
                                <div class="h-14 w-14 bg-gradient-to-br {{ $scheme['bg_from'] }} {{ $scheme['bg_to'] }} rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-900 mb-1">
                                        {{ localize($item->title) }}
                                    </h3>
                                    @if($item->category)
                                        <p class="text-gray-600 text-sm font-semibold">
                                            {{ localize($item->category->name) }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <p class="text-gray-600 mb-4 leading-relaxed line-clamp-2">
                                {{ localize($item->description) }}
                            </p>

                            <div class="flex flex-wrap gap-2 mb-4">
                                @if($item->category)
                                    <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg text-xs font-bold">
                                        {{ localize($item->category->name) }}
                                    </span>
                                @endif
                                @if($item->type)
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold">
                                        {{ translate_inc($item->type) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center gap-3 mb-5 text-sm">
                                @if($item->branch && $item->branch->branch_city)
                                    <div class="flex items-center gap-1.5 text-gray-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        <span class="font-semibold">{{ localize($item->branch->branch_city->name) }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center gap-1.5 text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <span class="font-semibold">{{ $item->applications_count ?? 0 }} {{ translate_inc('applications') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div>
                                    <p class="text-sm text-gray-500">{{ translate_inc('salary_range') }}</p>
                                    <p class="text-xl font-black text-gray-900">
                                        {{ round_price($item->salary_min) }} - {{ round_price($item->salary_max) }} {{ translate_inc('egp_short') }}
                                    </p>
                                </div>
                                <a href="{{ route('job-offers.show', $item->id) }}" wire:navigate class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-xl transition-all">
                                    {{ translate_inc('submit_offer') }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-12">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ translate_inc('no_jobs_found') }}</h3>
                            <p class="text-gray-600 mb-4">{{ translate_inc('try_different_filters') }}</p>
                            <button wire:click="clearFilters" class="px-6 py-2 bg-purple-600 text-white font-bold rounded-xl hover:bg-purple-700 transition-all">
                                {{ translate_inc('clear_filters') }}
                            </button>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $jobOffers->links() }}
                </div>

            </main>

        </div>
    </div>
</div>

<style>
.job-card-hover {
    transition: all 0.3s ease;
}

.job-card-hover:hover {
    transform: translateY(-4px);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
</div>