<div>
    <div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class="space-y-4 sm:space-y-6">

            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 shadow-2xl">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
                <div class="relative z-10">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 sm:gap-6">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-4xl sm:text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
                                👥
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-1 tracking-tight">
                                    {{ translate_inc('Users Management') }}
                                </h1>
                                <p class="text-white/80 text-sm sm:text-base">
                                    {{ translate_inc('Manage all system users') }}
                                </p>
                            </div>
                        </div>
                        <button wire:click="openCreateModal" 
                            class="group px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ translate_inc('Add User') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-blue-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">👥</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Total Users') }}</div>
                        <div class="text-white font-black text-2xl">{{ $totalUsers }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-green-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-green-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">✅</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Active') }}</div>
                        <div class="text-white font-black text-2xl">{{ $activeUsers }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-yellow-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-yellow-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">⏸️</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Suspended') }}</div>
                        <div class="text-white font-black text-2xl">{{ $suspendedUsers }}</div>
                    </div>
                </div>

                <div class="group bg-white/10 backdrop-blur-2xl rounded-xl p-4 border border-white/20 hover:border-orange-400/50 transition-all duration-300 hover:shadow-xl hover:shadow-orange-500/20 transform hover:scale-105">
                    <div class="flex flex-col">
                        <div class="text-3xl mb-2">⏳</div>
                        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Pending') }}</div>
                        <div class="text-white font-black text-2xl">{{ $pendingUsers }}</div>
                    </div>
                </div>
            </div>

            <!-- Role Statistics -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Admin') }}</div>
                    <div class="text-white font-bold text-lg">{{ $adminCount }}</div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Owner') }}</div>
                    <div class="text-white font-bold text-lg">{{ $ownerCount }}</div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Manager') }}</div>
                    <div class="text-white font-bold text-lg">{{ $managerCount }}</div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Employee') }}</div>
                    <div class="text-white font-bold text-lg">{{ $employeeCount }}</div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Vendor') }}</div>
                    <div class="text-white font-bold text-lg">{{ $vendorCount }}</div>
                </div>
                <div class="bg-white/5 backdrop-blur-xl rounded-lg p-3 border border-white/10">
                    <div class="text-white/60 text-xs mb-1">{{ translate_inc('Customer') }}</div>
                    <div class="text-white font-bold text-lg">{{ $customerCount }}</div>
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
                                placeholder="{{ translate_inc('Search users...') }}"
                                class="w-full px-4 py-3 pl-10 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                            <svg class="w-5 h-5 text-white/40 absolute left-3 top-1/2 transform -translate-y-1/2 group-hover:text-white/60 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Role Filter -->
                    <div>
                        <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Role') }}</label>
                        <select wire:model.live="roleFilter" 
                            class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                            <option value="">{{ translate_inc('All Roles') }}</option>
                            <option value="admin">{{ translate_inc('Admin') }}</option>
                            <option value="owner">{{ translate_inc('Owner') }}</option>
                            <option value="manager">{{ translate_inc('Manager') }}</option>
                            <option value="employee">{{ translate_inc('Employee') }}</option>
                            <option value="vendor">{{ translate_inc('Vendor') }}</option>
                            <option value="customer">{{ translate_inc('Customer') }}</option>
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
                            <option value="suspended">{{ translate_inc('Suspended') }}</option>
                            <option value="pending">{{ translate_inc('Pending') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bulk Actions Bar -->
            @if(count($selectedUsers) > 0)
            <div class="bg-gradient-to-r from-purple-600/90 to-blue-600/90 backdrop-blur-xl rounded-2xl p-4 border border-white/20 shadow-xl animate-slide-down">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-white font-bold text-lg">{{ count($selectedUsers) }} {{ translate_inc('Selected') }}</div>
                            <div class="text-white/70 text-sm">{{ translate_inc('Users selected for bulk action') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button wire:click="openBulkStatusModal" 
                            class="px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            {{ translate_inc('Change Status') }}
                        </button>
                        <button wire:click="$set('selectedUsers', [])" 
                            class="px-6 py-3 bg-red-500/20 hover:bg-red-500/40 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            {{ translate_inc('Clear') }}
                        </button>
                    </div>
                </div>
            </div>
            @endif

            <!-- Users Table -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th class="px-6 py-4 text-left w-12">
                                    <input type="checkbox" 
                                        wire:model.live="selectAll"
                                        class="w-5 h-5 rounded bg-white/10 border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <button wire:click="sortBy('name')" class="flex items-center gap-2 text-white/80 hover:text-white font-bold text-sm uppercase tracking-wider transition-colors group">
                                        {{ translate_inc('User') }}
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
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Role') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Status') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Joined') }}</span>
                                </th>
                                <th class="px-6 py-4 text-right">
                                    <span class="text-white/80 font-bold text-sm uppercase tracking-wider">{{ translate_inc('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($users as $user)
                            <tr class="hover:bg-white/5 transition-all duration-200 group {{ in_array($user->id, $selectedUsers) ? 'bg-blue-500/10' : '' }}">
                                <td class="px-6 py-4">
                                    <input type="checkbox" 
                                        wire:model.live="selectedUsers" 
                                        value="{{ $user->id }}"
                                        class="w-5 h-5 rounded bg-white/10 border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-sm font-bold shadow-lg">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="text-white font-bold group-hover:text-blue-300 transition-colors">
                                                {{ $user->name }}
                                            </div>
                                            @if($user->first_name || $user->last_name)
                                            <div class="text-white/60 text-sm">
                                                {{ $user->first_name }} {{ $user->last_name }}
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
                                            {{ $user->email }}
                                        </div>
                                        @if($user->phone)
                                        <div class="text-white/60 text-sm flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            {{ $user->phone }}
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold
                                        @if($user->role === 'admin') bg-red-500/20 text-red-300
                                        @elseif($user->role === 'owner') bg-purple-500/20 text-purple-300
                                        @elseif($user->role === 'manager') bg-blue-500/20 text-blue-300
                                        @elseif($user->role === 'employee') bg-cyan-500/20 text-cyan-300
                                        @elseif($user->role === 'vendor') bg-yellow-500/20 text-yellow-300
                                        @else bg-gray-500/20 text-gray-300 @endif">
                                        {{ translate_inc(ucfirst($user->role)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="relative group/status">
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold inline-flex items-center gap-1 cursor-pointer
                                            @if($user->status === 'active') bg-green-500/20 text-green-300
                                            @elseif($user->status === 'suspended') bg-red-500/20 text-red-300
                                            @elseif($user->status === 'pending') bg-yellow-500/20 text-yellow-300
                                            @else bg-gray-500/20 text-gray-300 @endif">
                                            <span class="w-1.5 h-1.5 rounded-full
                                                @if($user->status === 'active') bg-green-400
                                                @elseif($user->status === 'suspended') bg-red-400
                                                @elseif($user->status === 'pending') bg-yellow-400
                                                @else bg-gray-400 @endif"></span>
                                            {{ translate_inc(ucfirst($user->status)) }}
                                        </span>
                                        
                                        <!-- Quick Status Change Dropdown -->
                                        <div class="hidden group-hover/status:block absolute top-full left-0 mt-1 bg-slate-800/95 backdrop-blur-xl rounded-xl border border-white/20 shadow-2xl z-10 min-w-[150px] py-1">
                                            <button wire:click="quickStatusChange({{ $user->id }}, 'active')" 
                                                class="w-full px-4 py-2 text-left text-sm text-green-300 hover:bg-green-500/20 transition-colors flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                                {{ translate_inc('Active') }}
                                            </button>
                                            <button wire:click="quickStatusChange({{ $user->id }}, 'inactive')" 
                                                class="w-full px-4 py-2 text-left text-sm text-gray-300 hover:bg-gray-500/20 transition-colors flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                                                {{ translate_inc('Inactive') }}
                                            </button>
                                            <button wire:click="quickStatusChange({{ $user->id }}, 'suspended')" 
                                                class="w-full px-4 py-2 text-left text-sm text-red-300 hover:bg-red-500/20 transition-colors flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-red-400"></span>
                                                {{ translate_inc('Suspended') }}
                                            </button>
                                            <button wire:click="quickStatusChange({{ $user->id }}, 'pending')" 
                                                class="w-full px-4 py-2 text-left text-sm text-yellow-300 hover:bg-yellow-500/20 transition-colors flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                                                {{ translate_inc('Pending') }}
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-white/80 text-sm">
                                        {{ $user->created_at->format('Y-m-d') }}
                                    </div>
                                    <div class="text-white/40 text-xs">
                                        {{ $user->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="openViewModal({{ $user->id }})" 
                                            class="p-2 bg-green-500/20 hover:bg-green-500/40 text-green-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-green-500/50"
                                            title="{{ translate_inc('View') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        <button wire:click="openEditModal({{ $user->id }})" 
                                            class="p-2 bg-blue-500/20 hover:bg-blue-500/40 text-blue-300 rounded-lg transition-all hover:scale-110 transform duration-200 shadow-lg hover:shadow-blue-500/50"
                                            title="{{ translate_inc('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $user->id }})" 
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
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <div class="text-6xl animate-bounce">👥</div>
                                        <div class="text-white/40 text-lg font-bold">{{ translate_inc('No users found') }}</div>
                                        <div class="text-white/30 text-sm">{{ translate_inc('Create your first user to get started') }}</div>
                                        <button wire:click="openCreateModal" 
                                            class="mt-4 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                                            {{ translate_inc('Add User') }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($users->hasPages())
                <div class="px-6 py-4 border-t border-white/10 bg-white/5">
                    {{ $users->links() }}
                </div>
                @endif
            </div>

        </div>
    </main>

    <!-- Create/Edit Modal -->
    @if($showCreateModal || $showEditModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fade-in"
         wire:click.self="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="sticky top-0 bg-slate-800/95 backdrop-blur-xl p-6 border-b border-white/10 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-black text-white">
                        {{ $showCreateModal ? translate_inc('Create New User') : translate_inc('Edit User') }}
                    </h3>
                    <button wire:click="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}" 
                        class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-white/60 hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <form wire:submit.prevent="{{ $showCreateModal ? 'createUser' : 'updateUser' }}">
                <div class="p-6 space-y-6">
                    
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-blue-500 rounded"></span>
                            {{ translate_inc('Basic Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Name') }} *</label>
                                <input type="text" wire:model="name" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Email') }} *</label>
                                <input type="email" wire:model="email" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('email') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Phone') }}</label>
                                <input type="text" wire:model="phone" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('phone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Password') }} {{ !$userId ? '*' : '' }}</label>
                                <input type="password" wire:model="password" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10"
                                    placeholder="{{ $userId ? translate_inc('Leave blank to keep current') : '' }}">
                                @error('password') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Confirm Password') }} {{ !$userId ? '*' : '' }}</label>
                                <input type="password" wire:model="password_confirmation" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('password_confirmation') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Role') }} *</label>
                                <select wire:model="role" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                    <option value="admin">{{ translate_inc('Admin') }}</option>
                                    <option value="owner">{{ translate_inc('Owner') }}</option>
                                    <option value="manager">{{ translate_inc('Manager') }}</option>
                                    <option value="employee">{{ translate_inc('Employee') }}</option>
                                    <option value="vendor">{{ translate_inc('Vendor') }}</option>
                                    <option value="customer">{{ translate_inc('Customer') }}</option>
                                </select>
                                @error('role') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }} *</label>
                                <select wire:model="status" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                    <option value="active">{{ translate_inc('Active') }}</option>
                                    <option value="inactive">{{ translate_inc('Inactive') }}</option>
                                    <option value="suspended">{{ translate_inc('Suspended') }}</option>
                                    <option value="pending">{{ translate_inc('Pending') }}</option>
                                </select>
                                @error('status') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-purple-500 rounded"></span>
                            {{ translate_inc('Profile Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('First Name') }}</label>
                                <input type="text" wire:model="first_name" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('first_name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Last Name') }}</label>
                                <input type="text" wire:model="last_name" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('last_name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Date of Birth') }}</label>
                                <input type="date" wire:model="date_of_birth" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('date_of_birth') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Gender') }}</label>
                                <select wire:model="gender" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                    <option value="">{{ translate_inc('Select Gender') }}</option>
                                    <option value="male">{{ translate_inc('Male') }}</option>
                                    <option value="female">{{ translate_inc('Female') }}</option>
                                    <option value="other">{{ translate_inc('Other') }}</option>
                                </select>
                                @error('gender') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Nationality') }}</label>
                                <input type="text" wire:model="nationality" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('nationality') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('National ID') }}</label>
                                <input type="text" wire:model="national_id" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('national_id') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Business Information (Conditional) -->
                    @if(in_array($role, ['vendor', 'owner']))
                    <div class="space-y-4">
                        <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                            <span class="w-1 h-6 bg-orange-500 rounded"></span>
                            {{ translate_inc('Business Information') }}
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Company Name') }}</label>
                                <input type="text" wire:model="company_name" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('company_name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Business License') }}</label>
                                <input type="text" wire:model="business_license" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('business_license') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Tax Number') }}</label>
                                <input type="text" wire:model="tax_number" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('tax_number') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Industry') }}</label>
                                <input type="text" wire:model="industry" 
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-white/10">
                                @error('industry') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                <!-- Footer Actions -->
                <div class="sticky bottom-0 bg-slate-800/95 backdrop-blur-xl p-6 border-t border-white/10 flex items-center justify-end gap-3">
                    <button type="button" 
                        wire:click="{{ $showCreateModal ? '$set(\'showCreateModal\', false)' : '$set(\'showEditModal\', false)' }}"
                        class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all border border-white/10">
                        {{ translate_inc('Cancel') }}
                    </button>
                    <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                        {{ $showCreateModal ? translate_inc('Create User') : translate_inc('Update User') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- View Modal -->
    @if($showViewModal && $viewUser)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4"
         wire:click.self="$set('showViewModal', false)">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto border border-white/20 shadow-2xl"
             @click.stop>
            <div class="sticky top-0 bg-slate-800/95 backdrop-blur-xl p-6 border-b border-white/10 z-10">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-black text-white">{{ translate_inc('User Details') }}</h3>
                    <button wire:click="$set('showViewModal', false)" 
                        class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-white/60 hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <!-- User Header -->
                <div class="flex items-center gap-4 p-6 bg-white/5 rounded-xl border border-white/10">
                    <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        {{ substr($viewUser->name, 0, 2) }}
                    </div>
                    <div class="flex-1">
                        <h4 class="text-2xl font-bold text-white">{{ $viewUser->name }}</h4>
                        <p class="text-white/60">{{ $viewUser->email }}</p>
                        <div class="flex gap-2 mt-2">
                            <span class="px-3 py-1 rounded-lg text-xs font-bold
                                @if($viewUser->role === 'admin') bg-red-500/20 text-red-300
                                @elseif($viewUser->role === 'owner') bg-purple-500/20 text-purple-300
                                @else bg-blue-500/20 text-blue-300 @endif">
                                {{ translate_inc(ucfirst($viewUser->role)) }}
                            </span>
                            <span class="px-3 py-1 rounded-lg text-xs font-bold
                                @if($viewUser->status === 'active') bg-green-500/20 text-green-300
                                @else bg-gray-500/20 text-gray-300 @endif">
                                {{ translate_inc(ucfirst($viewUser->status)) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($viewUser->phone)
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <div class="text-white/60 text-sm mb-1">{{ translate_inc('Phone') }}</div>
                        <div class="text-white font-bold">{{ $viewUser->phone }}</div>
                    </div>
                    @endif

                    @if($viewUser->first_name || $viewUser->last_name)
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <div class="text-white/60 text-sm mb-1">{{ translate_inc('Full Name') }}</div>
                        <div class="text-white font-bold">{{ $viewUser->first_name }} {{ $viewUser->last_name }}</div>
                    </div>
                    @endif

                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <div class="text-white/60 text-sm mb-1">{{ translate_inc('Joined') }}</div>
                        <div class="text-white font-bold">{{ $viewUser->created_at->format('Y-m-d') }}</div>
                        <div class="text-white/40 text-xs">{{ $viewUser->created_at->diffForHumans() }}</div>
                    </div>

                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <div class="text-white/60 text-sm mb-1">{{ translate_inc('Last Updated') }}</div>
                        <div class="text-white font-bold">{{ $viewUser->updated_at->format('Y-m-d') }}</div>
                        <div class="text-white/40 text-xs">{{ $viewUser->updated_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>

            <div class="sticky bottom-0 bg-slate-800/95 backdrop-blur-xl p-6 border-t border-white/10 flex justify-end gap-3">
                <button wire:click="$set('showViewModal', false)" 
                    class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all border border-white/10">
                    {{ translate_inc('Close') }}
                </button>
                <button wire:click="openEditModal({{ $viewUser->id }})" 
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                    {{ translate_inc('Edit User') }}
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4"
         wire:click.self="$set('showDeleteModal', false)">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-md w-full border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-red-500/20">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-black text-white text-center mb-2">
                    {{ translate_inc('Delete User') }}
                </h3>
                <p class="text-white/60 text-center mb-6">
                    {{ translate_inc('Are you sure you want to delete this user? This action cannot be undone.') }}
                </p>

                <div class="flex gap-3">
                    <button wire:click="$set('showDeleteModal', false)" 
                        class="flex-1 px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all border border-white/10">
                        {{ translate_inc('Cancel') }}
                    </button>
                    <button wire:click="deleteUser" 
                        class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                        {{ translate_inc('Delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Bulk Status Change Modal -->
    @if($showBulkStatusModal)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4"
         wire:click.self="$set('showBulkStatusModal', false)">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl max-w-md w-full border border-white/20 shadow-2xl transform animate-scale-in"
             @click.stop>
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-purple-500/20">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-black text-white text-center mb-2">
                    {{ translate_inc('Bulk Status Change') }}
                </h3>
                <p class="text-white/60 text-center mb-6">
                    {{ translate_inc('Change status for') }} {{ count($selectedUsers) }} {{ translate_inc('selected users') }}
                </p>

                <div class="space-y-4 mb-6">
                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Select New Status') }}</label>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" 
                            wire:click="$set('bulkStatus', 'active')"
                            class="p-4 rounded-xl border-2 transition-all {{ $bulkStatus === 'active' ? 'border-green-500 bg-green-500/20' : 'border-white/10 bg-white/5 hover:bg-white/10' }}">
                            <div class="flex flex-col items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-green-400"></span>
                                <span class="text-white font-bold text-sm">{{ translate_inc('Active') }}</span>
                            </div>
                        </button>

                        <button type="button"
                            wire:click="$set('bulkStatus', 'inactive')"
                            class="p-4 rounded-xl border-2 transition-all {{ $bulkStatus === 'inactive' ? 'border-gray-500 bg-gray-500/20' : 'border-white/10 bg-white/5 hover:bg-white/10' }}">
                            <div class="flex flex-col items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-gray-400"></span>
                                <span class="text-white font-bold text-sm">{{ translate_inc('Inactive') }}</span>
                            </div>
                        </button>

                        <button type="button"
                            wire:click="$set('bulkStatus', 'suspended')"
                            class="p-4 rounded-xl border-2 transition-all {{ $bulkStatus === 'suspended' ? 'border-red-500 bg-red-500/20' : 'border-white/10 bg-white/5 hover:bg-white/10' }}">
                            <div class="flex flex-col items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-400"></span>
                                <span class="text-white font-bold text-sm">{{ translate_inc('Suspended') }}</span>
                            </div>
                        </button>

                        <button type="button"
                            wire:click="$set('bulkStatus', 'pending')"
                            class="p-4 rounded-xl border-2 transition-all {{ $bulkStatus === 'pending' ? 'border-yellow-500 bg-yellow-500/20' : 'border-white/10 bg-white/5 hover:bg-white/10' }}">
                            <div class="flex flex-col items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                                <span class="text-white font-bold text-sm">{{ translate_inc('Pending') }}</span>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button wire:click="$set('showBulkStatusModal', false)" 
                        class="flex-1 px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all border border-white/10">
                        {{ translate_inc('Cancel') }}
                    </button>
                    <button wire:click="applyBulkStatusChange" 
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                        {{ translate_inc('Apply') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Loading Overlay -->
    <div wire:loading class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl p-8 border border-white/20 shadow-2xl">
            <div class="flex flex-col items-center gap-4">
                <div class="relative">
                    <div class="w-16 h-16 border-4 border-white/20 border-t-blue-500 rounded-full animate-spin"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-8 h-8 border-4 border-white/20 border-t-purple-500 rounded-full animate-spin" style="animation-direction: reverse; animation-duration: 0.8s;"></div>
                    </div>
                </div>
                <p class="text-white font-bold text-lg">{{ translate_inc('Processing...') }}</p>
            </div>
        </div>
    </div>
</div>

<style>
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

    @keyframes slide-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.2s ease-out;
    }

    .animate-scale-in {
        animation: scale-in 0.2s ease-out;
    }

    .animate-slide-down {
        animation: slide-down 0.3s ease-out;
    }

    /* Custom scrollbar for modal */
    .overflow-y-auto::-webkit-scrollbar {
        width: 8px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 4px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Select dropdown styling */
    select option {
        background-color: #1e293b;
        color: white;
        padding: 8px;
    }

    /* Smooth transitions */
    * {
        transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    /* Checkbox styling */
    input[type="checkbox"] {
        accent-color: #3b82f6;
    }
</style>

<script>
    // Auto-hide notifications
    window.addEventListener('notify', function(event) {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-2xl transform transition-all duration-300 ${
            event.detail.type === 'success' ? 'bg-green-600' : 
            event.detail.type === 'error' ? 'bg-red-600' : 
            'bg-blue-600'
        } text-white font-bold`;
        notification.textContent = event.detail.message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(400px)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('input[wire\\:model*="search"]');
            if (searchInput) searchInput.focus();
        }

        // Escape to close modals
        if (e.key === 'Escape') {
            Livewire.dispatch('closeModals');
        }
    });
</script>

<!-- Scroll to Top Button -->
<button id="scrollTopBtn" 
    onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
    class="hidden fixed bottom-8 right-8 z-40 p-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-full shadow-2xl transform hover:scale-110 transition-all duration-300">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
    </svg>
</button>

<script>
    // Show scroll to top button
    window.addEventListener('scroll', function() {
        const scrollBtn = document.getElementById('scrollTopBtn');
        if (scrollBtn) {
            if (window.pageYOffset > 300) {
                scrollBtn.classList.remove('hidden');
            } else {
                scrollBtn.classList.add('hidden');
            }
        }
    });
</script>
</div>