<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('job_offers') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_job_offers') }}</p>
            </div>
            <div class="text-6xl">💼</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Category Filter -->
            <div>
                <select wire:model.live="filter_category" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <select wire:model.live="filter_type" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_types') }}</option>
                    <option value="full_time">{{ translate_inc('full_time') }}</option>
                    <option value="part_time">{{ translate_inc('part_time') }}</option>
                    <option value="remote">{{ translate_inc('remote') }}</option>
                    <option value="contract">{{ translate_inc('contract') }}</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filter_status" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_status') }}</option>
                    <option value="1">{{ translate_inc('active') }}</option>
                    <option value="0">{{ translate_inc('inactive') }}</option>
                </select>
            </div>

            <!-- Add Button -->
            <div>
                <button wire:click="openModal" 
                    class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_job') }}
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!-- Jobs List -->
    <div class="space-y-4">
        @forelse($jobs as $job)
            @php
                $title = is_string($job->title) ? json_decode($job->title, true) : $job->title;
                $description = is_string($job->description) ? json_decode($job->description, true) : $job->description;
                $location = is_string($job->location) ? json_decode($job->location, true) : $job->location;
                $categoryName = is_string($job->jobCategory->name) ? json_decode($job->jobCategory->name, true) : $job->jobCategory->name;
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 {{ !$job->is_active ? 'opacity-60' : '' }}">
                <div class="flex items-start justify-between">
                    <!-- Job Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-2xl font-bold text-white">{{ localize($title) }}</h3>
                            @if(!$job->is_active)
                                <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ translate_inc('inactive') }}
                                </span>
                            @endif
                            @if($job->deadline && $job->deadline->isPast())
                                <span class="bg-orange-500/20 text-orange-300 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ translate_inc('expired') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-4 mb-3 text-sm">
                            <span class="text-purple-400">📋 {{ localize($categoryName) }}</span>
                            @if($location && localize($location))
                                <span class="text-blue-400">📍 {{ localize($location) }}</span>
                            @endif
                            @if($job->branch)
                                <span class="text-green-400">🏢 {{ localize($job->branch->name) }}</span>
                            @endif
                        </div>

                        @if($description && localize($description))
                            <p class="text-slate-300 mb-3 line-clamp-2">{{ localize($description) }}</p>
                        @endif

                        <div class="flex flex-wrap gap-3">
                            <!-- Type Badge -->
                            <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm">
                                @if($job->type === 'full_time') ⏰ {{ translate_inc('full_time') }}
                                @elseif($job->type === 'part_time') ⏱️ {{ translate_inc('part_time') }}
                                @elseif($job->type === 'remote') 🌐 {{ translate_inc('remote') }}
                                @else 📝 {{ translate_inc('contract') }}
                                @endif
                            </span>

                            <!-- Salary Range -->
                            @if($job->salary_min || $job->salary_max)
                                <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm">
                                    💰 
                                    @if($job->salary_min && $job->salary_max)
                                        {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                                    @elseif($job->salary_min)
                                        {{ translate_inc('from') }} {{ number_format($job->salary_min) }}
                                    @else
                                        {{ translate_inc('up_to') }} {{ number_format($job->salary_max) }}
                                    @endif
                                </span>
                            @endif

                            <!-- Deadline -->
                            @if($job->deadline)
                                <span class="bg-orange-500/20 text-orange-300 px-3 py-1 rounded-full text-sm">
                                    📅 {{ translate_inc('deadline') }}: {{ $job->deadline->format('Y-m-d') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 ml-4">
                        {{-- /job-offers --}}
                                
                        <a   wire:navigate   href="/employee/jobs/{{ $job->id }}" 
                            class="bg-{{ $job->is_active ? 'orange' : 'green' }}-500/20 hover:bg-{{ $job->is_active ? 'orange' : 'green' }}-500/30 text-{{ $job->is_active ? 'orange' : 'green' }}-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                
                            </svg>
                             {{ translate_inc('view') }}
                        </a>

                        <button wire:click="toggleStatus({{ $job->id }})" 
                            class="bg-{{ $job->is_active ? 'orange' : 'green' }}-500/20 hover:bg-{{ $job->is_active ? 'orange' : 'green' }}-500/30 text-{{ $job->is_active ? 'orange' : 'green' }}-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($job->is_active)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                @endif
                            </svg>
                        </button>
                        <button wire:click="edit({{ $job->id }})" 
                            class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $job->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">💼</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_jobs') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-5xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_job') : translate_inc('add_new_job') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Category and Branch -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('category') }} *</label>
                            <select wire:model="job_category_id"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                                @endforeach
                            </select>
                            @error('job_category_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                            <select wire:model="branch_id"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                                @endforeach
                            </select>
                            @error('branch_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_ar') }} *</label>
                            <input wire:model="title_ar" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_en') }} *</label>
                            <input wire:model="title_en" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description_ar" rows="4"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('description_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="4"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('description_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('requirements_ar') }}</label>
                            <div class="space-y-2">
                                @foreach($requirements_ar as $index => $req)
                                    <div class="flex gap-2">
                                        <input type="text" value="{{ $req }}" disabled
                                            class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2">
                                        <button type="button" wire:click="removeRequirement({{ $index }}, 'ar')"
                                            class="bg-red-500/20 text-red-300 px-3 rounded-xl hover:bg-red-500/30">✕</button>
                                    </div>
                                @endforeach
                                <div class="flex gap-2">
                                    <input wire:model="new_requirement_ar" type="text" placeholder="{{ translate_inc('add_requirement') }}"
                                        class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <button type="button" wire:click="addRequirement"
                                        class="bg-purple-500/20 text-purple-300 px-3 rounded-xl hover:bg-purple-500/30">+</button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('requirements_en') }}</label>
                            <div class="space-y-2">
                                @foreach($requirements_en as $index => $req)
                                    <div class="flex gap-2">
                                        <input type="text" value="{{ $req }}" disabled
                                            class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2">
                                        <button type="button" wire:click="removeRequirement({{ $index }}, 'en')"
                                            class="bg-red-500/20 text-red-300 px-3 rounded-xl hover:bg-red-500/30">✕</button>
                                    </div>
                                @endforeach
                                <div class="flex gap-2">
                                    <input wire:model="new_requirement_en" type="text" placeholder="{{ translate_inc('add_requirement') }}"
                                        class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <button type="button" wire:click="addRequirement"
                                        class="bg-purple-500/20 text-purple-300 px-3 rounded-xl hover:bg-purple-500/30">+</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('location_ar') }}</label>
                            <input wire:model="location_ar" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('location_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('location_en') }}</label>
                            <input wire:model="location_en" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('location_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Type, Salary, Deadline -->
                    <div class="grid grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('type') }} *</label>
                            <select wire:model="type"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="full_time">{{ translate_inc('full_time') }}</option>
                                <option value="part_time">{{ translate_inc('part_time') }}</option>
                                <option value="remote">{{ translate_inc('remote') }}</option>
                                <option value="contract">{{ translate_inc('contract') }}</option>
                            </select>
                            @error('type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('salary_min') }}</label>
                            <input wire:model="salary_min" type="number" min="0" step="0.01"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('salary_min') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('salary_max') }}</label>
                            <input wire:model="salary_max" type="number" min="0" step="0.01"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('salary_max') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('deadline') }}</label>
                            <input wire:model="deadline" type="date"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('deadline') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Active Status -->
                    <div class="mb-6">
                        <label class="flex items-center text-white cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="mr-3 w-5 h-5">
                            <span class="font-semibold">{{ translate_inc('is_active') }}</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>