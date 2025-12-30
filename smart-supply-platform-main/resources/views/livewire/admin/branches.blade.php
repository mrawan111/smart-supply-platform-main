<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class="space-y-4 sm:space-y-6">
{{-- max-w-7xl mx-auto  --}}
            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 shadow-2xl">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
                <div class="relative z-10">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 sm:gap-6">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-4xl sm:text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
                                🏢
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-1 tracking-tight">
                                    {{ translate_inc('Branches Management') }}
                                </h1>
                                <p class="text-white/80 text-sm sm:text-base">
                                    {{ translate_inc('Manage all organization branches') }}
                                </p>
                            </div>
                        </div>
                        <button wire:click="openCreateModal" 
                            class="group px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ translate_inc('Add Branch') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 hover:border-blue-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/20 transform hover:scale-105">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-xl bg-blue-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            🏢
                        </div>
                        <div class="flex-1">
                            <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Total Branches') }}</div>
                            <div class="text-white font-black text-3xl">{{ $totalBranches }}</div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 hover:border-green-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-green-500/20 transform hover:scale-105">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-xl bg-green-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            ✅
                        </div>
                        <div class="flex-1">
                            <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Active') }}</div>
                            <div class="text-white font-black text-3xl">{{ $activeBranches }}</div>
                        </div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 hover:border-red-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-red-500/20 transform hover:scale-105">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-xl bg-red-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            ❌
                        </div>
                        <div class="flex-1">
                            <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Inactive') }}</div>
                            <div class="text-white font-black text-3xl">{{ $inactiveBranches }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-white/20 shadow-xl">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="lg:col-span-2">
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Search') }}</label>
                        <div class="relative group">
                            <input type="text" 
                                wire:model.live.debounce.300ms="search"
                                placeholder="{{ translate_inc('Search branches...') }}"
                                class="w-full px-4 py-3 pl-10 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                            <svg class="w-5 h-5 text-white/40 absolute left-3 top-1/2 transform -translate-y-1/2 group-hover:text-white/60 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Organization Filter -->
                    <div>
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Organization') }}</label>
                        <select wire:model.live="organizationFilter" 
                            class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                            <option value="">{{ translate_inc('All Organizations') }}</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }}</label>
                        <select wire:model.live="statusFilter" 
                            class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                            <option value="">{{ translate_inc('All Status') }}</option>
                            <option value="active">{{ translate_inc('Active') }}</option>
                            <option value="inactive">{{ translate_inc('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Branches Table -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th class="px-6 py-4 text-left">
                                    <button wire:click="sortBy('name')" class="flex items-center gap-2 text-white/80 hover:text-white font-bold text-sm uppercase tracking-wider transition-colors group">
                                        {{ translate_inc('Branch Name') }}
                                        @if($sortField === 'name')
                                            <svg class="w-4 h-4 transition-transform duration-300 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 opacity-0 group-hover:opacity-50 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Organization') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Location') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Manager') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Status') }}</span>
                                </th>
                                <th class="px-6 py-4 text-right">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($branches as $branch)
                            <tr class="hover:bg-white/5 transition-all duration-200 group">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-white font-bold group-hover:text-blue-300 transition-colors">{{ localize($branch->name) }}</div>
                                        @if($branch->phone)
                                        <div class="text-white/60 text-sm flex items-center gap-1 mt-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            {{ $branch->phone }}
                                        </div>
                                        @endif

                                          ({{ $branch->branche_number??'' }}) 
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                  <a wire:navigate  href="/admin/organization/{{ $branch->organization->id }}" >
                                    <div class="text-white/90">{{ localize($branch->organization?->name) }} 
                                        ({{ $branch->organization?->organization_number }}) </div>
                                  </a>
                                </td>
                                <td class="px-6 py-4">
                                    @if($branch->city || $branch->state)
                                    <div class="flex items-start gap-1 text-white/80 text-sm">
                                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        </svg>
                                        <span>{{ $branch->city }}{{ $branch->state ? ', ' . $branch->state : '' }}


                                        </span>
                                    </div>
                                    @else
                                    <span class="text-white/40 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($branch->manager)
                                    <div class="flex items-center gap-2">
                                        <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                            {{ substr(localize($branch->manager->name), 0, 1) }}
                                        </div>
                                        <span class="text-white/90 text-sm">{{ localize($branch->manager->name) }}</span>
                                    </div>
                                    @else
                                    <span class="text-white/40 text-sm">{{ translate_inc('No manager') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold inline-flex items-center gap-1
                                        @if($branch->status === 'active') bg-green-500/20 text-green-300
                                        @else bg-red-500/20 text-red-300 @endif">
                                        <span class="w-1.5 h-1.5 rounded-full @if($branch->status === 'active') bg-green-400 @else bg-red-400 @endif"></span>
                                        {{ translate_inc(ucfirst($branch->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="openEditModal({{ $branch->id }})" 
                                            class="p-2 bg-blue-500/20 hover:bg-blue-500/40 text-blue-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-blue-500/50"
                                            title="{{ translate_inc('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $branch->id }})" 
                                            class="p-2 bg-red-500/20 hover:bg-red-500/40 text-red-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-red-500/50"
                                            title="{{ translate_inc('Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <div class="text-6xl animate-bounce">🏢</div>
                                        <div class="text-white/40 text-lg font-bold">{{ translate_inc('No branches found') }}</div>
                                        <div class="text-white/30 text-sm">{{ translate_inc('Create your first branch to get started') }}</div>
                                        <button wire:click="openCreateModal" 
                                            class="mt-4 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                                            {{ translate_inc('Add Branch') }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($branches->hasPages())
                <div class="px-6 py-4 border-t border-white/10 bg-white/5">
                    {{ $branches->links() }}
                </div>
                @endif
            </div>

        </div>
    </main>

    <!-- Create/Edit Modal -->
    @if($showCreateModal || $showEditModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fade-in"
         wire:click.self="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="sticky top-0 bg-slate-800/95 backdrop-blur-xl p-6 border-b border-white/10 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-black text-white">
                        {{ $showCreateModal ? translate_inc('Create New Branch') : translate_inc('Edit Branch') }}
                    </h3>
                    <button wire:click="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}" 
                        class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-white/60 hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <form wire:submit.prevent="{{ $showCreateModal ? 'createBranch' : 'updateBranch' }}">
                <div class="p-6 space-y-6">
                    <!-- Names Section -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-blue-500 rounded"></span>
                            {{ translate_inc('Branch Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Name (Arabic)') }} *</label>
                                <input type="text" wire:model="name_ar" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Enter name in Arabic') }}">
                                @error('name_ar') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Name (English)') }} *</label>
                                <input type="text" wire:model="name_en" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Enter name in English') }}">
                                @error('name_en') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            {{-- branche_number --}}
                              <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('branche_number') }} *</label>
                                <input type="text" wire:model="branche_number" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('branche_number') }}">
                                @error('branche_number') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Organization & Manager -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Organization') }} *</label>
                            <select wire:model="organization_id" 
                                class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                <option value="">{{ translate_inc('Select Organization') }}</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                                @endforeach
                            </select>
                            @error('organization_id') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Manager') }}</label>
                            <select wire:model="manager_id" 
                                class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                <option value="">{{ translate_inc('Select Manager') }}</option>
                                @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}">{{ localize($manager->name) }}</option>
                                @endforeach
                            </select>
                            @error('manager_id') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-purple-500 rounded"></span>
                            {{ translate_inc('Contact Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Phone') }}</label>
                                <input type="text" wire:model="phone" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Enter phone number') }}">
                                @error('phone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Email') }}</label>
                                <input type="email" wire:model="email" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Enter email address') }}">
                                @error('email') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Location Details -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-green-500 rounded"></span>
                            {{ translate_inc('Location Details') }}
                        </h4>
                        
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Address') }}</label>
                            <textarea wire:model="address" rows="2"
                                class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 resize-none"
                                placeholder="{{ translate_inc('Enter full address') }}"></textarea>
                            @error('address') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('City') }}</label>
                                <input type="text" wire:model="city" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('City') }}">
                                @error('city') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('State') }}</label>
                                <input type="text" wire:model="state" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('State') }}">
                                @error('state') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Country') }}</label>
                                <input type="text" wire:model="country" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Country') }}">
                                @error('country') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Postal Code') }}</label>
                                <input type="text" wire:model="postal_code" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Postal Code') }}">
                                @error('postal_code') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('City ID') }}</label>
                                <select wire:model="city_id" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                    <option value="">{{ translate_inc('Select City') }}</option>
                                    @foreach($cities as $cityItem)
                                        <option value="{{ $cityItem->id }}">{{ localize($cityItem->name) }}</option>
                                    @endforeach
                                </select>
                                @error('city_id') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Latitude') }}</label>
                                <input type="text" wire:model="latitude" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Latitude') }}">
                                @error('latitude') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Longitude') }}</label>
                                <input type="text" wire:model="longitude" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ translate_inc('Longitude') }}">
                                @error('longitude') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-yellow-500 rounded"></span>
                            {{ translate_inc('Description') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Description (Arabic)') }}</label>
                                <textarea wire:model="description_ar" rows="3"
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 resize-none"
                                    placeholder="{{ translate_inc('Enter description in Arabic') }}"></textarea>
                                @error('description_ar') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Description (English)') }}</label>
                                <textarea wire:model="description_en" rows="3"
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 resize-none"
                                    placeholder="{{ translate_inc('Enter description in English') }}"></textarea>
                                @error('description_en') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-pink-500 rounded"></span>
                            {{ translate_inc('Additional Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Contact Info (JSON)') }}</label>
                                <textarea wire:model="contact_info" rows="3"
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 resize-none font-mono text-sm"
                                    placeholder='{"social": "url", "website": "url"}'></textarea>
                                @error('contact_info') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }} *</label>
                                <select wire:model="status" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                    <option value="active">{{ translate_inc('Active') }}</option>
                                    <option value="inactive">{{ translate_inc('Inactive') }}</option>
                                </select>
                                @error('status') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="sticky bottom-0 bg-slate-800/95 backdrop-blur-xl p-6 border-t border-white/10 flex gap-3 justify-end">
                    <button type="button" wire:click="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}" 
                        class="px-8 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all transform hover:scale-105">
                        {{ translate_inc('Cancel') }}
                    </button>
                    <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                        {{ $showCreateModal ? translate_inc('Create Branch') : translate_inc('Update Branch') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Delete Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fade-in"
         wire:click.self="$set('showDeleteModal', false)">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-md w-full border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="p-6">
                <div class="text-6xl text-center mb-4 animate-bounce">⚠️</div>
                <h3 class="text-2xl font-black text-white text-center mb-2">{{ translate_inc('Delete Branch') }}</h3>
                <p class="text-white/60 text-center">{{ translate_inc('Are you sure you want to delete this branch? This action cannot be undone.') }}</p>
            </div>
            <div class="p-6 border-t border-white/10 flex gap-3">
                <button wire:click="$set('showDeleteModal', false)" 
                    class="flex-1 px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all transform hover:scale-105">
                    {{ translate_inc('Cancel') }}
                </button>
                <button wire:click="deleteBranch" 
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-red-600 to-pink-600 hover:from-red-700 hover:to-pink-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                    {{ translate_inc('Delete') }}
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Loading Indicator -->
    <div wire:loading class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/20 shadow-2xl">
            <div class="flex flex-col items-center gap-4">
                <div class="relative">
                    <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-t-4 border-blue-500"></div>
                    <div class="absolute inset-0 animate-ping rounded-full h-16 w-16 border-4 border-blue-400 opacity-20"></div>
                </div>
                <span class="text-white font-bold text-lg">{{ translate_inc('Loading...') }}</span>
            </div>
        </div>
    </div>

    <!-- Custom Animations -->
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes scale-in {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-fade-in {
            animation: fade-in 0.2s ease-out;
        }
        
        .animate-scale-in {
            animation: scale-in 0.3s ease-out;
        }

        /* Custom scrollbar for modal */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</div>