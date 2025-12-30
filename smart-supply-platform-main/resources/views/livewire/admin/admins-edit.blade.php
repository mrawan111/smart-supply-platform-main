<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-orange-600 via-red-600 to-pink-600 p-4 sm:p-8 shadow-2xl mb-6">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-orange-400/20 via-red-400/20 to-pink-400/20 animate-pulse"></div>
                <div class="relative z-10">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 sm:gap-6">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-4xl sm:text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
                                ✏️
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-1 tracking-tight">
                                    {{ translate_inc('Edit Admin') }}
                                </h1>
                                <p class="text-white/80 text-sm sm:text-base">
                                    {{ translate_inc('Update administrator information') }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ url('/admin/admins') }}" 
                            class="group px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition-all flex items-center gap-2 backdrop-blur-xl shadow-lg hover:shadow-xl transform hover:scale-105 duration-300">
                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ translate_inc('Back to List') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 shadow-xl overflow-hidden">
                <form wire:submit.prevent="updateAdmin" class="p-4 sm:p-6 lg:p-8">
                    <div class="space-y-8">
                        
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-orange-500 rounded"></span>
                                {{ translate_inc('Basic Information') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('name') }} *</label>
                                    <input type="text" wire:model="name" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('number') }} *</label>
                                    <input type="text" wire:model="number" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('number') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Email') }} *</label>
                                    <input type="email" wire:model="email" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('email') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Phone') }}</label>
                                    <input type="text" wire:model="phone" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('phone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Password') }} <span class="text-white/50 text-xs">({{ translate_inc('Leave empty to keep current') }})</span></label>
                                    <input type="password" wire:model="password" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('password') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Confirm Password') }}</label>
                                    <input type="password" wire:model="password_confirmation" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }} *</label>
                                    <select wire:model="status" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                        <option value="active">{{ translate_inc('Active') }}</option>
                                        <option value="inactive">{{ translate_inc('Inactive') }}</option>
                                        <option value="suspended">{{ translate_inc('Suspended') }}</option>
                                    </select>
                                    @error('status') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Avatar URL') }}</label>
                                    <input type="url" wire:model="avatar_url" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('avatar_url') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Multiple Organizations Assignment -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                    <span class="w-1 h-6 bg-purple-500 rounded"></span>
                                    {{ translate_inc('Organization Assignments') }}
                                </h4>
                                <button type="button" wire:click="addOrganization"
                                    class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-bold text-sm transition-all flex items-center gap-2 shadow-lg hover:scale-105">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    {{ translate_inc('Add Organization') }}
                                </button>
                            </div>

                            @if(count($selectedOrganizations) > 0)
                                <div class="space-y-4">
                                    @foreach($selectedOrganizations as $index => $selectedOrg)
                                        <div class="p-4 bg-white/5 border border-white/10 rounded-xl space-y-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-white/70 text-sm font-bold">
                                                    {{ translate_inc('Organization') }} #{{ $index + 1 }}
                                                    @if(isset($selectedOrg['id']))
                                                        <span class="ml-2 px-2 py-1 bg-blue-600/30 text-xs rounded">{{ translate_inc('Existing') }}</span>
                                                    @else
                                                        <span class="ml-2 px-2 py-1 bg-green-600/30 text-xs rounded">{{ translate_inc('New') }}</span>
                                                    @endif
                                                </span>
                                                <button type="button" wire:click="removeOrganization({{ $index }})"
                                                    class="text-red-400 hover:text-red-300 transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                                <div>
                                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Organization') }} *</label>
                                                    <select wire:model.live="selectedOrganizations.{{ $index }}.organization_id" 
                                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                                        <option value="">{{ translate_inc('Select Organization') }}</option>
                                                        @foreach($organizations as $org)
                                                            <option value="{{ $org['id'] }}">{{ $org['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedOrganizations.' . $index . '.organization_id') 
                                                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Branch') }}</label>
                                                    <select wire:model="selectedOrganizations.{{ $index }}.branch_id" 
                                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer"
                                                        @if(!isset($selectedOrg['organization_id']) || !$selectedOrg['organization_id']) disabled @endif>
                                                        <option value="">{{ translate_inc('Select Branch') }}</option>
                                                        @if(isset($selectedOrg['organization_id']) && $selectedOrg['organization_id'])
                                                            @php
                                                                $orgData = collect($organizations)->firstWhere('id', $selectedOrg['organization_id']);
                                                            @endphp
                                                            @if($orgData && isset($orgData['branches']) && count($orgData['branches']) > 0)
                                                                @foreach($orgData['branches'] as $branch)
                                                                    <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </select>
                                                    @error('selectedOrganizations.' . $index . '.branch_id') 
                                                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Role') }} *</label>
                                                    <select wire:model="selectedOrganizations.{{ $index }}.supplier_role_id" 
                                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer"
                                                        @if(!isset($selectedOrg['organization_id']) || !$selectedOrg['organization_id']) disabled @endif>
                                                        <option value="">{{ translate_inc('Select Role') }}</option>
                                                        @if(isset($selectedOrg['organization_id']) && $selectedOrg['organization_id'])
                                                            @php
                                                                $orgData = collect($organizations)->firstWhere('id', $selectedOrg['organization_id']);
                                                            @endphp
                                                            @if($orgData && isset($orgData['roles']) && count($orgData['roles']) > 0)
                                                                @foreach($orgData['roles'] as $role)
                                                                    <option value="{{ $role->id }}">{{ localize($role->name_info ?? $role->name) }}</option>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </select>
                                                    @error('selectedOrganizations.' . $index . '.supplier_role_id') 
                                                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }} *</label>
                                                    <select wire:model="selectedOrganizations.{{ $index }}.status" 
                                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                                        <option value="active">{{ translate_inc('Active') }}</option>
                                                        <option value="inactive">{{ translate_inc('Inactive') }}</option>
                                                        <option value="pending">{{ translate_inc('Pending') }}</option>
                                                    </select>
                                                    @error('selectedOrganizations.' . $index . '.status') 
                                                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-8 bg-white/5 border border-white/10 rounded-xl text-center">
                                    <svg class="w-16 h-16 mx-auto text-white/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <p class="text-white/60 text-sm">
                                        {{ translate_inc('No organizations assigned. Click "Add Organization" to assign this admin to organizations.') }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- Add other sections: Personal Information, Contact, Address, Settings here (same as create form) -->

                    </div>

                    <!-- Form Footer -->
                    <div class="pt-8 mt-8 border-t border-white/10">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <a href="{{ url('/admin/admins') }}" 
                                class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg w-full sm:w-auto text-center">
                                {{ translate_inc('Cancel') }}
                            </a>
                            <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg transform hover:shadow-orange-500/50 w-full sm:w-auto">
                                {{ translate_inc('Update Admin') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Loading Indicator -->
    <div wire:loading wire:target="updateAdmin" 
         class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl p-8 border border-white/20 shadow-2xl">
            <div class="flex flex-col items-center gap-4">
                <div class="h-12 w-12 border-4 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-white font-bold">{{ translate_inc('Updating Admin...') }}</p>
            </div>
        </div>
    </div>
</div>