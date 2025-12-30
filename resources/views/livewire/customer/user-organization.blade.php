<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('my_organizations') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_organization_memberships') }}</p>
            </div>
            <button wire:click="openAddModal" 
                class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-bold py-4 px-8 rounded-2xl shadow-lg transition duration-300 transform hover:scale-105 flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                {{ translate_inc('add_organization') }}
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

    <!-- Organizations Grid -->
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

            <!-- Organizations Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($userOrganizations as $userOrg)
                    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl overflow-hidden shadow-xl border-2 transition-all duration-300 hover:shadow-2xl hover:scale-105
                        @if($userOrg['status'] === 'approval') border-green-500/50 hover:border-green-500
                        @elseif($userOrg['status'] === 'rejected') border-red-500/50 hover:border-red-500
                        @else border-yellow-500/50 hover:border-yellow-500 @endif">
                        
                        <!-- Card Header -->
                        <div class="p-6 
                            @if($userOrg['status'] === 'approval') bg-gradient-to-r from-green-600/20 to-emerald-600/20
                            @elseif($userOrg['status'] === 'rejected') bg-gradient-to-r from-red-600/20 to-pink-600/20
                            @else bg-gradient-to-r from-yellow-600/20 to-orange-600/20 @endif">
                            
                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-2xl font-bold text-white leading-tight flex-1">{{ $userOrg['organization_name'] }}</h3>
                                <div class="text-3xl">
                                    @if($userOrg['organization_type'] === 'supplier') 🏭
                                    @elseif($userOrg['organization_type'] === 'company') 🏢
                                    @else 🏛️ @endif
                                </div>
                            </div>

                            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-bold
                                @if($userOrg['organization_type'] === 'supplier') bg-blue-500/30 text-blue-200 border border-blue-500/50
                                @elseif($userOrg['organization_type'] === 'company') bg-purple-500/30 text-purple-200 border border-purple-500/50
                                @else bg-pink-500/30 text-pink-200 border border-pink-500/50 @endif">
                                {{ translate_inc($userOrg['organization_type']) }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 space-y-4">
                            <!-- Organization Number -->
                            <div class="bg-slate-700/50 rounded-xl p-4 border border-slate-600">
                                <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ translate_inc('organization_number') }}</p>
                                <p class="text-white font-mono text-xl font-bold">{{ $userOrg['number'] }}</p>
                            </div>

                            <!-- Status Badge -->
                            <div class="flex items-center gap-3">
                                <span class="text-gray-400 text-sm">{{ translate_inc('status') }}:</span>
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-bold text-sm
                                    @if($userOrg['status'] === 'approval') bg-green-500/20 text-green-300 border border-green-500/50
                                    @elseif($userOrg['status'] === 'rejected') bg-red-500/20 text-red-300 border border-red-500/50
                                    @else bg-yellow-500/20 text-yellow-300 border border-yellow-500/50 @endif">
                                    @if($userOrg['status'] === 'approval') ✓
                                    @elseif($userOrg['status'] === 'rejected') ✗
                                    @else ⏱ @endif
                                    {{ translate_inc($userOrg['status']) }}
                                </span>
                            </div>

                            <!-- Rejection Reason -->
                            @if($userOrg['status'] === 'rejected' && $userOrg['reason_for_rejected'])
                                <div class="bg-red-500/10 border-l-4 border-red-500 rounded-lg p-4">
                                    <p class="text-red-300 text-sm font-semibold mb-1">{{ translate_inc('rejection_reason') }}</p>
                                    <p class="text-red-200/80 text-sm">{{ $userOrg['reason_for_rejected'] }}</p>
                                </div>
                            @endif

                            <!-- Timestamp -->
                            <div class="flex items-center gap-2 text-gray-500 text-xs pt-2 border-t border-slate-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ translate_inc('requested_at') }}: {{ $userOrg['created_at'] }}
                            </div>
                        </div>

                        <!-- Card Actions -->
                        @if($userOrg['status'] === 'pending')        @endif
                            <div class="p-6 pt-0 flex gap-3">
                                <button wire:click="openEditModal({{ $userOrg['id'] }})" 
                                    class="flex-1 bg-blue-500/20 hover:bg-blue-500/40 border-2 border-blue-500/50 hover:border-blue-500 text-blue-300 font-bold py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    {{ translate_inc('edit') }}
                                </button>
                                <button wire:click="deleteRequest({{ $userOrg['id'] }})" 
                                    wire:confirm="{{ translate_inc('confirm_delete') }}"
                                    class="flex-1 bg-red-500/20 hover:bg-red-500/40 border-2 border-red-500/50 hover:border-red-500 text-red-300 font-bold py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    {{ translate_inc('delete') }}
                                </button>
                

                            </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-16 text-center shadow-xl">
                <div class="max-w-md mx-auto">
                    <div class="text-8xl mb-6 animate-bounce">🏢</div>
                    <h3 class="text-3xl font-bold text-white mb-3">{{ translate_inc('no_organizations_yet') }}</h3>
                    <p class="text-gray-400 text-lg mb-8">{{ translate_inc('click_add_to_request_organization') }}</p>
                    <button wire:click="openAddModal" 
                        class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-4 px-10 rounded-2xl shadow-lg transition duration-300 transform hover:scale-105 inline-flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{ translate_inc('add_organization') }}
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Add Organization Modal -->
    @if($showAddModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fadeIn">
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden border-2 border-purple-500/30">
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="bg-white/20 p-3 rounded-2xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-white">{{ translate_inc('add_organization') }}</h3>
                                <p class="text-white/80 text-sm">{{ translate_inc('fill_form_to_request_access') }}</p>
                            </div>
                        </div>
                        <button wire:click="closeAddModal" 
                            class="bg-white/10 hover:bg-white/20 p-2 rounded-xl transition duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-8 overflow-y-auto max-h-[calc(90vh-180px)]">
                    <form wire:submit.prevent="addOrganization" class="space-y-6">
                        <!-- Select Organization -->
                        <div>
                            <label class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                {{ translate_inc('select_organization') }}
                                <span class="text-red-400">*</span>
                            </label>
                            <select wire:model="selectedOrganizationId" 
                                class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-5 py-4 text-white text-lg focus:outline-none focus:ring-4 focus:ring-purple-500/20 transition duration-300">
                                <option value="">{{ translate_inc('choose_organization') }}</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org['id'] }}">
                                        {{ $org['name'] }}
                                        @if($org['organization_number'])
                                            • {{ $org['organization_number'] }}
                                        @endif
                                        • {{ translate_inc($org['type']) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('selectedOrganizationId')
                                <div class="flex items-center gap-2 mt-2 text-red-400 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Organization Number -->
                        <div>
                            <label class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                {{ translate_inc('your_organization_number') }}
                                <span class="text-red-400">*</span>
                            </label>
                            <input type="text" wire:model="requestedNumber" 
                                class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-purple-500 rounded-xl px-5 py-4 text-white text-lg font-mono focus:outline-none focus:ring-4 focus:ring-purple-500/20 transition duration-300"
                                placeholder="e.g., EMP-2024-001">
                            @error('requestedNumber')
                                <div class="flex items-center gap-2 mt-2 text-red-400 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="mt-3 bg-blue-500/10 border border-blue-500/30 rounded-xl p-4 flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-blue-300 text-sm">{{ translate_inc('enter_number_provided_by_organization') }}</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-4">
                            <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ translate_inc('submit_request') }}
                            </button>
                            <button type="button" wire:click="closeAddModal" 
                                class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                {{ translate_inc('cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Number Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-md flex items-center justify-center z-50 p-4 animate-fadeIn">
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl shadow-2xl max-w-lg w-full border-2 border-blue-500/30">
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="bg-white/20 p-2 rounded-xl">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white">{{ translate_inc('edit_number') }}</h3>
                        </div>
                        <button wire:click="closeEditModal" 
                            class="bg-white/10 hover:bg-white/20 p-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-8">
                    <form wire:submit.prevent="updateNumber" class="space-y-6">
                        <div>
                            <label class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                {{ translate_inc('organization_number') }}
                                <span class="text-red-400">*</span>
                            </label>
                            <input type="text" wire:model="editingNumber" 
                                class="w-full bg-slate-700/50 border-2 border-slate-600 focus:border-blue-500 rounded-xl px-5 py-4 text-white text-lg font-mono focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition duration-300"
                                placeholder="{{ translate_inc('enter_your_number') }}">
                            @error('editingNumber')
                                <div class="flex items-center gap-2 mt-2 text-red-400 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ translate_inc('update') }}
                            </button>
                            <button type="button" wire:click="closeEditModal" 
                                class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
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
</div>