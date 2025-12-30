<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('roles_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_roles_permissions') }}</p>
            </div>
            <div class="text-6xl">🎭</div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex gap-4 mb-8">
        <a href="/employee/users" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm">
            <span class="text-2xl">👥</span>
            <span class="text-lg font-semibold">{{ translate_inc('employees') }}</span>
        </a>
        
      
        
        <button class="flex items-center gap-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-2xl shadow-lg transition duration-300">
            <span class="text-2xl">🎭</span>
            <span class="text-lg font-semibold">{{ translate_inc('roles') }}</span>
            <span class="bg-white/20 text-white text-sm px-3 py-1 rounded-full">{{ $roles->total() }}</span>
        </button>

        <a href="/employee/branches" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm">
            <span class="text-2xl">📍</span>
            <span class="text-lg font-semibold">{{ translate_inc('branches') }}</span>
        </a>
            <a href="/employee/organization" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm ml-auto">
            <span class="text-2xl">🏢</span>
            <span class="text-lg font-semibold">{{ translate_inc('organization_data') }}</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Controls -->
        <div class="lg:col-span-1 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_role') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_roles') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Messages -->
            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Quick Stats -->
            <div class="space-y-4">
                <div class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-xl p-4 border border-blue-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm">{{ translate_inc('total_roles') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $roles->total() }}</p>
                        </div>
                        <div class="text-4xl">🎭</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Roles List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($roles as $role)
                @php
                    $nameInfo = is_string($role->name_info) ? json_decode($role->name_info, true) : $role->name_info;
                @endphp
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-2xl">
                                    🎭
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-white">{{ localize($nameInfo) ?? $role->name }}</h3>
                                    @if($role->key)
                                        <p class="text-gray-400 text-sm">{{ $role->key }}</p>
                                    @endif
                                </div>
                            </div>

                            @if($role->description)
                                <p class="text-gray-300 text-sm mb-4">{{ $role->description }}</p>
                            @endif

                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>🔐</span>
                                    <span class="text-sm">{{ $role->permissions_count }} {{ translate_inc('permissions') }}</span>
                                </div>

                                @if($role->key === 'superadmin')
                                    <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-xs font-medium">
                                        {{ translate_inc('system_role') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <!-- Manage Permissions Button -->
                            <button wire:click="openPermissionsModal({{ $role->id }})" 
                                class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                <span class="text-sm font-semibold">{{ translate_inc('permissions') }}</span>
                            </button>

                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $role->id }})" 
                                    class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                @if($role->key !== 'superadmin')
                                    <button wire:click="delete({{ $role->id }})" 
                                        wire:confirm="{{ translate_inc('confirm_delete_role') }}"
                                        class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">🎭</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_roles_found') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            @if($roles->hasPages())
                <div class="mt-6">
                    {{ $roles->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Role Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_role') : translate_inc('add_new_role') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('role_name') }} *</label>
                        <input wire:model="name" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_role_name') }}">
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Name AR/EN -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('role_name_ar') }} *</label>
                            <input wire:model="name_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="مدير المشتريات">
                            @error('name_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('role_name_en') }} *</label>
                            <input wire:model="name_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Purchasing Manager">
                            @error('name_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Key -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('key') }}</label>
                        <input wire:model="key" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="purchasing_manager">
                        @error('key') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        <p class="text-gray-400 text-xs mt-1">{{ translate_inc('leave_blank_auto_generate') }}</p>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('description') }}</label>
                        <textarea wire:model="description" rows="3"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_description') }}"></textarea>
                        @error('description') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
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

    <!-- Permissions Modal -->
    @if($showPermissionsModal && $currentRoleForPermissions)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-6xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-3xl font-bold text-white">{{ translate_inc('manage_permissions') }}</h3>
                        <p class="text-gray-400 mt-1">{{ localize($currentRoleForPermissions->name_info) }}</p>
                    </div>
                    <button wire:click="closePermissionsModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="mb-6">
                    <div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-4">
                        <p class="text-blue-300 text-sm">
                            <strong>{{ count($selectedPermissions) }}</strong> {{ translate_inc('permissions_selected') }}
                        </p>
                    </div>
                </div>

                <div class="space-y-6">
                    @foreach($permissionGroups as $groupName => $permissions)
                        <div class="bg-slate-700/30 rounded-2xl p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-xl font-bold text-white capitalize">
                                    📦 {{ ucfirst(str_replace('_', ' ', $groupName)) }}
                                </h4>
                                <div class="flex gap-2">
                                    <button wire:click="selectAllInGroup('{{ $groupName }}')" type="button"
                                        class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-3 py-1 rounded-lg text-sm transition">
                                        {{ translate_inc('select_all') }}
                                    </button>
                                    <button wire:click="deselectAllInGroup('{{ $groupName }}')" type="button"
                                        class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-1 rounded-lg text-sm transition">
                                        {{ translate_inc('deselect_all') }}
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach($permissions as $permission)
                                    <label class="flex items-center gap-2 bg-slate-800/50 hover:bg-slate-800/70 p-3 rounded-xl cursor-pointer transition">
                                        <input type="checkbox" 
                                            wire:click="togglePermission({{ $permission['id'] }})"
                                            @if(in_array($permission['id'], $selectedPermissions)) checked @endif
                                            class="w-5 h-5 rounded border-gray-600 text-purple-500 focus:ring-purple-500 focus:ring-offset-slate-800">
                                        <span class="text-sm text-gray-300">{{ str_replace($groupName . '_', '', $permission['name']) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Save Permissions Button -->
                <div class="flex gap-4 mt-6">
                    <button wire:click="updatePermissions" type="button"
                        class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                        {{ translate_inc('save_permissions') }}
                    </button>
                    <button wire:click="closePermissionsModal" type="button"
                        class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                        {{ translate_inc('cancel') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>