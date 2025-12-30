<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
        <!-- Header with Statistics -->
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
            <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 p-4 rounded-2xl">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('all_organization_users') }}</h1>
                        <p class="text-xl text-white/90">{{ translate_inc('manage_all_organization_members') }}</p>
                    </div>
                </div>
                <button wire:click="openAddModal" 
                    class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-bold py-4 px-8 rounded-2xl shadow-lg transition duration-300 transform hover:scale-105 flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    {{ translate_inc('add_user') }}
                </button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-500/30 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm">{{ translate_inc('total') }}</p>
                            <p class="text-white text-2xl font-bold">{{ $statistics['total'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-yellow-500/30 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm">{{ translate_inc('pending') }}</p>
                            <p class="text-white text-2xl font-bold">{{ $statistics['pending'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-green-500/30 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm">{{ translate_inc('approval') }}</p>
                            <p class="text-white text-2xl font-bold">{{ $statistics['approved'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-red-500/30 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm">{{ translate_inc('rejected') }}</p>
                            <p class="text-white text-2xl font-bold">{{ $statistics['rejected'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages -->
        @if (session()->has('message'))
            <div class="bg-green-500/20 border-2 border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4 animate-pulse">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">{{ session('message') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-500/20 border-2 border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4 animate-pulse">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Filters Section -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl border-2 border-slate-700">
            <h3 class="text-white font-bold text-xl mb-4 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                {{ translate_inc('filters') }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="text-white/70 text-sm mb-2 block">{{ translate_inc('search') }}</label>
                    <input type="text" wire:model.live="searchTerm" 
                        class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/20 transition duration-300"
                        placeholder="{{ translate_inc('search_user_or_number') }}">
                </div>

                <!-- Organization Filter -->
                <div>
                    <label class="text-white/70 text-sm mb-2 block">{{ translate_inc('organization') }}</label>
                    <select wire:model.live="selectedOrganizationFilter" 
                        class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/20 transition duration-300">
                        <option value="">{{ translate_inc('all_organizations') }}</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="text-white/70 text-sm mb-2 block">{{ translate_inc('status') }}</label>
                    <select wire:model.live="selectedStatusFilter" 
                        class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/20 transition duration-300">
                        <option value="">{{ translate_inc('all_statuses') }}</option>
                        <option value="pending">{{ translate_inc('pending') }}</option>
                        <option value="approval">{{ translate_inc('approval') }}</option>
                        <option value="rejected">{{ translate_inc('rejected') }}</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <div class="flex items-end">
                    <button wire:click="resetFilters" 
                        class="w-full bg-slate-700 hover:bg-slate-600 text-white font-bold py-2 px-4 rounded-xl transition duration-300 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        {{ translate_inc('reset') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        @if ($userOrganizations && count($userOrganizations) > 0)
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl overflow-hidden shadow-xl border-2 border-slate-700">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-purple-600/30 to-pink-600/30">
                            <tr>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('user') }}</th>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('organization') }}</th>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('number') }}</th>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('status') }}</th>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('date') }}</th>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            @foreach ($userOrganizations as $userOrg)
                                <tr class="hover:bg-slate-700/30 transition duration-200">
                                    <!-- User Info -->
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="text-white font-semibold">{{ $userOrg['user_name'] }}</p>
                                            <p class="text-gray-400 text-sm">{{ $userOrg['user_email'] }}</p>
                                        </div>
                                    </td>

                                    <!-- Organization -->
                                    <td class="px-6 py-4">
                                        <span class="text-purple-300 font-semibold bg-purple-500/20 px-3 py-1 rounded-lg border border-purple-500/50">
                                            {{ localize($userOrg['organization_name']) }}
                                        </span>
                                    </td>

                                    <!-- Number -->
                                    <td class="px-6 py-4">
                                        <span class="text-white font-mono bg-slate-700/50 px-3 py-1 rounded-lg">{{ $userOrg['number'] }}</span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-xl font-bold text-xs
                                            @if($userOrg['status'] === 'approval') bg-green-500/20 text-green-300 border border-green-500/50
                                            @elseif($userOrg['status'] === 'rejected') bg-red-500/20 text-red-300 border border-red-500/50
                                            @else bg-yellow-500/20 text-yellow-300 border border-yellow-500/50 @endif">
                                            @if($userOrg['status'] === 'approval') ✓
                                            @elseif($userOrg['status'] === 'rejected') ✗
                                            @else ⏱ @endif
                                            {{ translate_inc($userOrg['status']) }}
                                        </span>
                                        @if($userOrg['status'] === 'rejected' && $userOrg['reason_for_rejected'])
                                            <p class="text-red-300 text-xs mt-1">{{ $userOrg['reason_for_rejected'] }}</p>
                                        @endif
                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-4">
                                        <p class="text-gray-400 text-sm">{{ $userOrg['created_at'] }}</p>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- Edit Button -->
                                            <button type="button" wire:click="openEditModal({{ $userOrg['id'] }})" 
                                                class="bg-blue-500/20 hover:bg-blue-500/40 border border-blue-500/50 text-blue-300 p-2 rounded-lg transition duration-300"
                                                title="{{ translate_inc('edit') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>

                                            <!-- Approve Button -->
                                            @if($userOrg['status'] !== 'approval')
                                                <button type="button" wire:click="openStatusModal({{ $userOrg['id'] }}, 'approval')" 
                                                    class="bg-green-500/20 hover:bg-green-500/40 border border-green-500/50 text-green-300 p-2 rounded-lg transition duration-300"
                                                    title="{{ translate_inc('approve') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>
                                            @endif

                                            <!-- Reject Button -->
                                            @if($userOrg['status'] !== 'rejected')
                                                <button type="button" wire:click="openStatusModal({{ $userOrg['id'] }}, 'rejected')" 
                                                    class="bg-red-500/20 hover:bg-red-500/40 border border-red-500/50 text-red-300 p-2 rounded-lg transition duration-300"
                                                    title="{{ translate_inc('reject') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            @endif

                                            <!-- Delete Button -->
                                            <button type="button" 
                                                wire:click="deleteUserOrganization({{ $userOrg['id'] }})" 
                                                onclick="return confirm('{{ translate_inc('confirm_delete') }}')"
                                                class="bg-red-500/20 hover:bg-red-500/40 border border-red-500/50 text-red-300 p-2 rounded-lg transition duration-300"
                                                title="{{ translate_inc('delete') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-16 text-center shadow-xl">
                <div class="max-w-md mx-auto">
                    <div class="text-8xl mb-6 animate-bounce">📋</div>
                    <h3 class="text-3xl font-bold text-white mb-3">{{ translate_inc('no_records_found') }}</h3>
                    <p class="text-gray-400 text-lg mb-8">{{ translate_inc('try_adjusting_filters') }}</p>
                </div>
            </div>
        @endif

        <!-- Add User Modal -->
        @if($showAddModal)
            <div class="fixed inset-0 bg-black/70 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fadeIn">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl shadow-2xl max-w-2xl w-full border-2 border-purple-500/30">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-white">{{ translate_inc('add_user') }}</h3>
                            <button wire:click="closeAddModal" class="bg-white/10 hover:bg-white/20 p-2 rounded-xl transition duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form wire:submit.prevent="addUserOrganization" class="space-y-4">
                            <div>
                                <label class="text-white font-bold mb-2 block">{{ translate_inc('select_user') }} <span class="text-red-400">*</span></label>
                                <select wire:model="selectedUserId" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-4 focus:ring-purple-500/20 transition duration-300">
                                    <option value="">{{ translate_inc('choose_user') }}</option>
                                    @foreach($allUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                                    @endforeach
                                </select>
                                @error('selectedUserId') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="text-white font-bold mb-2 block">{{ translate_inc('select_organization') }} <span class="text-red-400">*</span></label>
                                <select wire:model="selectedOrganizationId" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-4 focus:ring-purple-500/20 transition duration-300">
                                    <option value="">{{ translate_inc('choose_organization') }}</option>
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                                    @endforeach
                                </select>
                                @error('selectedOrganizationId') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="text-white font-bold mb-2 block">{{ translate_inc('organization_number') }} <span class="text-red-400">*</span></label>
                                <input type="text" wire:model="requestedNumber" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-4 py-3 text-white font-mono focus:outline-none focus:ring-4 focus:ring-purple-500/20 transition duration-300" placeholder="e.g., EMP-2024-001">
                                @error('requestedNumber') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="flex gap-3 pt-4">
                                <button type="submit" class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105">
                                    {{ translate_inc('add') }}
                                </button>
                                <button type="button" wire:click="closeAddModal" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                    {{ translate_inc('cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- Edit Modal -->
        @if($showEditModal)
            <div class="fixed inset-0 bg-black/70 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fadeIn">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl shadow-2xl max-w-lg w-full border-2 border-blue-500/30">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-white">{{ translate_inc('edit_record') }}</h3>
                            <button wire:click="closeEditModal" class="bg-white/10 hover:bg-white/20 p-2 rounded-xl transition duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form wire:submit.prevent="updateUserOrganization" class="space-y-4">
                            <div>
                                <label class="text-white font-bold mb-2 block">{{ translate_inc('organization') }} <span class="text-red-400">*</span></label>
                                <select wire:model="editingOrganizationId" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-blue-500 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition duration-300">
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                                    @endforeach
                                </select>
                                @error('editingOrganizationId') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="text-white font-bold mb-2 block">{{ translate_inc('organization_number') }} <span class="text-red-400">*</span></label>
                                <input type="text" wire:model="editingNumber" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-blue-500 rounded-xl px-4 py-3 text-white font-mono focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition duration-300">
                                @error('editingNumber') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="flex gap-3 pt-4">
                                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105">
                                    {{ translate_inc('update') }}
                                </button>
                                <button type="button" wire:click="closeEditModal" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                    {{ translate_inc('cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- Status Modal (Approve/Reject) -->
        @if($showStatusModal)
            <div class="fixed inset-0 bg-black/70 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fadeIn">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl shadow-2xl max-w-lg w-full border-2 
                    @if($newStatus === 'approval') border-green-500/30 @else border-red-500/30 @endif">
                    <div class="p-6 @if($newStatus === 'approval') bg-gradient-to-r from-green-600 to-emerald-600 @else bg-gradient-to-r from-red-600 to-pink-600 @endif">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-white">
                                @if($newStatus === 'approval') {{ translate_inc('approve_user') }}
                                @else {{ translate_inc('reject_user') }} @endif
                            </h3>
                            <button wire:click="closeStatusModal" class="bg-white/10 hover:bg-white/20 p-2 rounded-xl transition duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form wire:submit.prevent="updateStatus" class="space-y-4">
                            @if($newStatus === 'rejected')
                                <div>
                                    <label class="text-white font-bold mb-2 block">{{ translate_inc('rejection_reason') }} <span class="text-red-400">*</span></label>
                                    <textarea wire:model="rejectionReason" rows="4" class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-red-500 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-4 focus:ring-red-500/20 transition duration-300" placeholder="{{ translate_inc('enter_rejection_reason') }}"></textarea>
                                </div>
                            @else
                                <p class="text-white text-lg">{{ translate_inc('confirm_approve_user') }}</p>
                            @endif

                            <div class="flex gap-3 pt-4">
                                <button type="submit" class="flex-1 font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105 text-white
                                    @if($newStatus === 'approval') bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600
                                    @else bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 @endif">
                                    {{ translate_inc('confirm') }}
                                </button>
                                <button type="button" wire:click="closeStatusModal" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                    {{ translate_inc('cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-fadeIn {
        animation: fadeIn 0.2s ease-out;
    }
    </style>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('dataLoaded', () => {
                console.log('Data loaded successfully');
            });
        });
    </script>
</div>