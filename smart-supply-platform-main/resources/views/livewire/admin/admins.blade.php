<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class="space-y-4 sm:space-y-6">

            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-red-600 via-orange-600 to-pink-600 p-4 sm:p-8 shadow-2xl">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-red-400/20 via-orange-400/20 to-pink-400/20 animate-pulse"></div>
                <div class="relative z-10">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 sm:gap-6">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-4xl sm:text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
                                🛡️
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-1 tracking-tight">
                                    {{ translate_inc('Admins Management') }}
                                </h1>
                                <p class="text-white/80 text-sm sm:text-base">
                                    {{ translate_inc('Manage system administrators') }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ url('/admin/admins/create') }}" 
                            class="group px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ translate_inc('Add Admin') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-red-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-red-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">🛡️</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Total Admins') }}</div>
                        <div class="text-white font-black text-2xl">{{ $totalAdmins }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-green-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-green-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">✅</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Active') }}</div>
                        <div class="text-white font-black text-2xl">{{ $activeAdmins }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-gray-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-gray-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">⏸️</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Inactive') }}</div>
                        <div class="text-white font-black text-2xl">{{ $inactiveAdmins }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-yellow-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-yellow-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">🚫</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Suspended') }}</div>
                        <div class="text-white font-black text-2xl">{{ $suspendedAdmins }}</div>
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-white/20 shadow-xl">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="lg:col-span-1">
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Search') }}</label>
                        <div class="relative group">
                            <input type="text" 
                                wire:model.live.debounce.300ms="search"
                                placeholder="{{ translate_inc('Search admins...') }}"
                                class="w-full px-4 py-3 pl-10 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                            <svg class="w-5 h-5 text-white/40 absolute left-3 top-1/2 transform -translate-y-1/2 group-hover:text-white/60 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }}</label>
                        <select wire:model.live="statusFilter" 
                            class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                            <option value="">{{ translate_inc('All Status') }}</option>
                            <option value="active">{{ translate_inc('Active') }}</option>
                            <option value="inactive">{{ translate_inc('Inactive') }}</option>
                            <option value="suspended">{{ translate_inc('Suspended') }}</option>
                        </select>
                    </div>

                    <!-- Per Page -->
                    <div>
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Per Page') }}</label>
                        <select wire:model.live="perPage" 
                            class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Admins Table -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th class="px-6 py-4 text-left">
                                    <button wire:click="sortBy('name')" class="flex items-center gap-2 text-white/80 hover:text-white font-bold text-sm uppercase tracking-wider transition-colors group">
                                        {{ translate_inc('Admin') }}
                                        @if($sortField === 'name')
                                            <svg class="w-4 h-4 transition-transform duration-300 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Contact') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('organization') }}</span>
                                </th>
                                 <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Status') }}</span>
                                </th>
                                {{-- organization_users --}}
                                <th class="px-6 py-4 text-left">
                                    <button wire:click="sortBy('created_at')" class="flex items-center gap-2 text-white/80 hover:text-white font-bold text-sm uppercase tracking-wider transition-colors group">
                                        {{ translate_inc('Joined') }}
                                        @if($sortField === 'created_at')
                                            <svg class="w-4 h-4 transition-transform duration-300 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </th>

                                <th class="px-6 py-4 text-right">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($admins as $admin)
                            <tr class="hover:bg-white/5 transition-all duration-200 group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-red-500 to-orange-500 flex items-center justify-center text-white text-sm font-bold shadow-lg">
                                            {{ substr($admin->name ?? 'A', 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="text-white font-bold group-hover:text-red-300 transition-colors">
                                                {{ $admin->name ?? 'N/A' }}
                                                ({{ $admin->number ?? 'N/A' }})
                                            </div>
                                            @if(($admin->name['ar'] ?? '') && ($admin->name['en'] ?? ''))
                                            <div class="text-white/60 text-sm">
                                                {{ $admin->name['en'] }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <div class="text-white/90 text-sm flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $admin->email }}
                                        </div>
                                        @if($admin->phone)
                                        <div class="text-white/60 text-sm flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            {{ $admin->phone }}
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                                                <td class="px-6 py-4">
                                                                                                          @foreach ($admin->organization_users as $item)
                                                                                                              {{ localize($item->organization?->name) }}
                                                                                                              ({{ localize($item->role?->name) }})
                                                                                                              ( {{ $item->organization?->organization_number }}) <br>
                                                                                                          @endforeach


                                
                                                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold inline-flex items-center gap-1
                                        @if($admin->status === 'active') bg-green-500/20 text-green-300
                                        @elseif($admin->status === 'suspended') bg-red-500/20 text-red-300
                                        @else bg-gray-500/20 text-gray-300 @endif">
                                        <span class="w-1.5 h-1.5 rounded-full
                                            @if($admin->status === 'active') bg-green-400
                                            @elseif($admin->status === 'suspended') bg-red-400
                                            @else bg-gray-400 @endif"></span>
                                        {{ translate_inc(ucfirst($admin->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-white/80 text-sm">
                                        {{ $admin->created_at->format('Y-m-d') }}
                                    </div>
                                    <div class="text-white/40 text-xs">
                                        {{ $admin->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ url('/admin/admins/'.$admin->id.'/edit') }}" 
                                            class="p-2 bg-blue-500/20 hover:bg-blue-500/40 text-blue-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-blue-500/50"
                                            title="{{ translate_inc('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <button wire:click="toggleStatus({{ $admin->id }})" 
                                            class="p-2 bg-yellow-500/20 hover:bg-yellow-500/40 text-yellow-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-yellow-500/50"
                                            title="{{ translate_inc('Toggle Status') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                            </svg>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $admin->id }})" 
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
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <div class="text-6xl animate-bounce">🛡️</div>
                                        <div class="text-white/40 text-lg font-bold">{{ translate_inc('No admins found') }}</div>
                                        <div class="text-white/30 text-sm">{{ translate_inc('Create your first admin to get started') }}</div>
                                        <a href="{{ url('/admin/admins/create') }}" 
                                            class="mt-4 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                                            {{ translate_inc('Add Admin') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($admins->hasPages())
                <div class="px-6 py-4 border-t border-white/10 bg-white/5">
                    {{ $admins->links() }}
                </div>
                @endif
            </div>

        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fade-in"
         wire:click.self="$set('showDeleteModal', false)">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-md w-full border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="p-6 space-y-4">
                <div class="text-center">
                    <div class="h-16 w-16 mx-auto rounded-full bg-red-500/20 flex items-center justify-center text-3xl mb-4">
                        ⚠️
                    </div>
                    <h3 class="text-xl font-black text-white mb-2">
                        {{ translate_inc('Delete Admin') }}
                    </h3>
                    <p class="text-white/60">
                        {{ translate_inc('Are you sure you want to delete this admin? This action cannot be undone.') }}
                    </p>
                </div>

                <div class="flex items-center justify-center gap-4 pt-4">
                    <button wire:click="$set('showDeleteModal', false)" 
                        class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg">
                        {{ translate_inc('Cancel') }}
                    </button>
                    <button wire:click="deleteAdmin" 
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg">
                        {{ translate_inc('Delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <style>
        .animate-fade-in {
            animation: fade-in 0.2s ease-out;
        }
        
        .animate-scale-in {
            animation: scale-in 0.3s ease-out;
        }
        
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes scale-in {
            from { 
                opacity: 0;
                transform: scale(0.95);
            }
            to { 
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</div>