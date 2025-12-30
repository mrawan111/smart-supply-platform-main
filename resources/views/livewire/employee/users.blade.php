<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('users_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_organization_users') }}</p>
            </div>
            <div class="text-6xl">👥</div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex gap-4 mb-8">
        <button class="flex items-center gap-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-2xl shadow-lg transition duration-300">
            <span class="text-2xl">👥</span>
            <span class="text-lg font-semibold">{{ translate_inc('employees') }}</span>
            <span class="bg-white/20 text-white text-sm px-3 py-1 rounded-full">{{ $users->total() }}</span>
        </button>
           <a href="/employee/roles" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm">
            <span class="text-2xl">🎭</span>
            <span class="text-lg font-semibold">{{ translate_inc('roles') }}</span>
        </a>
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
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_user') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_users') }}" 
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
                            <p class="text-gray-400 text-sm">{{ translate_inc('total_users') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $users->total() }}</p>
                        </div>
                        <div class="text-4xl">👤</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Users List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($users as $user)
                @php
                    $orgUser = $user->organizationUsers->first();
                @endphp
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-xl font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-white">({{ $user->number }}) {{ $user->name }} </h3>
                                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-sm">
                                @if($user->phone)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>📱</span>
                                        <span>{{ $user->phone }}</span>
                                    </div>
                                @endif

                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>👔</span>
                                    <span>{{ ucfirst($user->role) }}</span>
                                </div>

                                @if($orgUser && $orgUser->role)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>🎭</span>
                                        <span>{{ localize($orgUser->role->name_info) }}</span>
                                    </div>
                                @endif

                                @if($orgUser && $orgUser->branch)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>📍</span>
                                        <span>{{ localize($orgUser->branch->name) }}  ({{ $orgUser->branch?->branche_number??'' }})</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <!-- Status Badge -->
                            <div class="text-center">
                                @if($user->status === 'active')
                                    <button wire:click="toggleStatus({{ $user->id }})" 
                                        class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-3 py-1 rounded-full text-sm font-medium transition">
                                        {{ translate_inc('active') }}
                                    </button>
                                @elseif($user->status === 'inactive')
                                    <button wire:click="toggleStatus({{ $user->id }})" 
                                        class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-1 rounded-full text-sm font-medium transition">
                                        {{ translate_inc('inactive') }}
                                    </button>
                                @else
                                    <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-sm font-medium">
                                        {{ translate_inc('pending') }}
                                    </span>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $user->id }})" 
                                    class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button wire:click="delete({{ $user->id }})" 
                                    wire:confirm="{{ translate_inc('confirm_delete_user') }}"
                                    class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">👥</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_users_found') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_user') : translate_inc('add_new_user') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Name and Email -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('name') }} *</label>
                            <input wire:model="name" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('enter_name') }}">
                            @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('email') }} *</label>
                            <input wire:model="email" type="email" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('enter_email') }}">
                            @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('phone') }}</label>
                        <input wire:model="phone" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_phone') }}">
                        @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                      <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('number') }}</label>
                        <input wire:model="number" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('number') }}">
                        @error('number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    {{-- number --}}
                    </div>
                    <!-- Password Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">
                                {{ translate_inc('password') }} {{ $isEdit ? '' : '*' }}
                            </label>
                            <input wire:model="password" type="password" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ $isEdit ? translate_inc('leave_blank_to_keep') : translate_inc('enter_password') }}">
                            @error('password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('confirm_password') }}</label>
                            <input wire:model="password_confirmation" type="password" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('confirm_password') }}">
                        </div>
                    </div>

                    <!-- Role, Status, Supplier Role -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('role') }} *</label>
                            <select wire:model="role" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="seller">{{ translate_inc('seller') }}</option>
                                {{-- <option value="manager">{{ translate_inc('manager') }}</option> --}}
                                <option value="employee">{{ translate_inc('employee') }}</option>
                            </select>
                            @error('role') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }} *</label>
                            <select wire:model="status" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="active">{{ translate_inc('active') }}</option>
                                <option value="inactive">{{ translate_inc('inactive') }}</option>
                                <option value="pending">{{ translate_inc('pending') }}</option>
                            </select>
                            @error('status') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('supplier_role') }}</label>
                            <select wire:model="supplier_role_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ localize($role->name_info) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Branch -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                        <select wire:model="branch_id" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select_branch') }}</option>
                            @foreach($branches as $bra)
                                <option value="{{ $bra->id }}">{{ localize($bra->name) }}</option>
                            @endforeach
                        </select>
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