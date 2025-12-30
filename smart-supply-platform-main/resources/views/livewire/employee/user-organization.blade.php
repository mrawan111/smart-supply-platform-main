<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 p-4 rounded-2xl">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('organization_users') }}</h1>
                    <p class="text-xl text-white/90">{{ translate_inc('manage_organization_members') }}</p>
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

    <!-- Users List -->
    <div class="space-y-6">
        @if ($userOrganizations && count($userOrganizations) > 0)
            <!-- Status Filter Pills -->
            <div class="flex flex-wrap gap-3 bg-slate-800/40 backdrop-blur-lg rounded-2xl p-4">
                <button class="px-6 py-2 rounded-xl font-semibold bg-purple-500/30 text-white border-2 border-purple-500 transition duration-300 hover:bg-purple-500/50">
                    {{ translate_inc('all') }} ({{ count($userOrganizations) }})
                </button>
                <button class="px-6 py-2 rounded-xl font-semibold bg-yellow-500/20 text-yellow-300 border-2 border-yellow-500/50 transition duration-300 hover:bg-yellow-500/30">
                    {{ translate_inc('pending') }} ({{ collect($userOrganizations)->where('status', 'pending')->count() }})
                </button>
                <button class="px-6 py-2 rounded-xl font-semibold bg-green-500/20 text-green-300 border-2 border-green-500/50 transition duration-300 hover:bg-green-500/30">
                    {{ translate_inc('approval') }} ({{ collect($userOrganizations)->where('status', 'approval')->count() }})
                </button>
                <button class="px-6 py-2 rounded-xl font-semibold bg-red-500/20 text-red-300 border-2 border-red-500/50 transition duration-300 hover:bg-red-500/30">
                    {{ translate_inc('rejected') }} ({{ collect($userOrganizations)->where('status', 'rejected')->count() }})
                </button>
            </div>

            <!-- Users Table -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl overflow-hidden shadow-xl border-2 border-slate-700">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-purple-600/30 to-pink-600/30">
                            <tr>
                                <th class="px-6 py-4 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('user') }}</th>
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
                    <div class="text-8xl mb-6 animate-bounce">👥</div>
                    <h3 class="text-3xl font-bold text-white mb-3">{{ translate_inc('no_users_yet') }}</h3>
                    <p class="text-gray-400 text-lg mb-8">{{ translate_inc('click_add_to_add_user') }}</p>
                    <button wire:click="openAddModal" 
                        class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-4 px-10 rounded-2xl shadow-lg transition duration-300 transform hover:scale-105 inline-flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{ translate_inc('add_user') }}
                    </button>
                </div>
            </div>
        @endif
    </div>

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
                                @foreach($availableUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                                @endforeach
                            </select>
                            @error('selectedUserId') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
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
                        <h3 class="text-2xl font-bold text-white">{{ translate_inc('edit_number') }}</h3>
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
                            <p class="text-white">{{ translate_inc('confirm_approve_user') }}</p>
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
    
    // Debug function for buttons
    window.testLivewireAction = function(action, ...params) {
        console.log('Testing action:', action, 'with params:', params);
        return true;
    };
</script>
</div>