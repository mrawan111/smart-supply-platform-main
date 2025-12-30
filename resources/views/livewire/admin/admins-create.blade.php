<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-red-600 via-orange-600 to-pink-600 p-4 sm:p-8 shadow-2xl mb-6">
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
                                    {{ translate_inc('Create New Admin') }}
                                </h1>
                                <p class="text-white/80 text-sm sm:text-base">
                                    {{ translate_inc('Add a new administrator to the system') }}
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
                <form wire:submit.prevent="createAdmin" class="p-4 sm:p-6 lg:p-8">
                    <div class="space-y-8">
                        
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-red-500 rounded"></span>
                                {{ translate_inc('Basic Information') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('name') }} *</label>
                                    <input type="text" wire:model="name" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('number') }} *</label>
                                    <input type="text" wire:model="number" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('number') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div> 

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Email') }} *</label>
                                    <input type="email" wire:model="email" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('email') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Phone') }}</label>
                                    <input type="text" wire:model="phone" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('phone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Password') }} *</label>
                                    <input type="password" wire:model="password" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('password') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Confirm Password') }} *</label>
                                    <input type="password" wire:model="password_confirmation" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('password_confirmation') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Status') }} *</label>
                                    <select wire:model="status" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                        <option value="active">{{ translate_inc('Active') }}</option>
                                        <option value="inactive">{{ translate_inc('Inactive') }}</option>
                                        <option value="suspended">{{ translate_inc('Suspended') }}</option>
                                    </select>
                                    @error('status') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Avatar URL') }}</label>
                                    <input type="url" wire:model="avatar_url" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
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
                        </span>
                        <button type="button" wire:click="removeOrganization({{ $index }})"
                            class="text-red-400 hover:text-red-300 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Organization Select -->
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">
                                {{ translate_inc('Organization') }} *
                            </label>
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

                        <!-- Branch Select (Dynamic) -->
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">
                                {{ translate_inc('Branch') }}
                            </label>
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
                                            <option value="{{ $branch->id }}">
                                                {{ localize($branch->name) }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option disabled>{{ translate_inc('No branches available') }}</option>
                                    @endif
                                @else
                                    <option disabled>{{ translate_inc('Select organization first') }}</option>
                                @endif
                            </select>
                            @error('selectedOrganizations.' . $index . '.branch_id') 
                                <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Role Select (Dynamic) - Single Selection -->
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">
                                {{ translate_inc('Role') }} *
                            </label>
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
                                            <option value="{{ $role->id }}">
                                                {{ localize($role->name_info ?? $role->name) }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option disabled>{{ translate_inc('No roles available') }}</option>
                                    @endif
                                @else
                                    <option disabled>{{ translate_inc('Select organization first') }}</option>
                                @endif
                            </select>
                            @error('selectedOrganizations.' . $index . '.supplier_role_id') 
                                <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Status Select -->
                        <div>
                            <label class="block text-white/80 text-sm font-bold mb-2">
                                {{ translate_inc('Status') }} *
                            </label>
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

                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-blue-500 rounded"></span>
                                {{ translate_inc('Personal Information') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('First Name') }}</label>
                                    <input type="text" wire:model="first_name" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('first_name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Last Name') }}</label>
                                    <input type="text" wire:model="last_name" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('last_name') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Date of Birth') }}</label>
                                    <input type="date" wire:model="date_of_birth" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('date_of_birth') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Gender') }}</label>
                                    <select wire:model="gender" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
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
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('nationality') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('National ID') }}</label>
                                    <input type="text" wire:model="national_id" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('national_id') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-green-500 rounded"></span>
                                {{ translate_inc('Contact Information') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Secondary Email') }}</label>
                                    <input type="email" wire:model="secondary_email" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('secondary_email') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Secondary Phone') }}</label>
                                    <input type="text" wire:model="secondary_phone" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('secondary_phone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('WhatsApp') }}</label>
                                    <input type="text" wire:model="whatsapp" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('whatsapp') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-yellow-500 rounded"></span>
                                {{ translate_inc('Address Information') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Address') }}</label>
                                    <textarea wire:model="address" rows="3"
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 resize-none"></textarea>
                                    @error('address') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('City') }}</label>
                                    <input type="text" wire:model="city" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('city') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('State/Province') }}</label>
                                    <input type="text" wire:model="state" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('state') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Country') }}</label>
                                    <input type="text" wire:model="country" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('country') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                 <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Postal Code') }}</label>
                                    <input type="text" wire:model="postal_code" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10">
                                    @error('postal_code') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-bold text-white/90 flex items-center gap-2">
                                <span class="w-1 h-6 bg-yellow-500 rounded"></span>
                                {{ translate_inc('Settings') }}
                            </h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Language') }} *</label>
                                    <select wire:model="language" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                        <option value="ar">{{ translate_inc('Arabic') }}</option>
                                        <option value="en">{{ translate_inc('English') }}</option>
                                    </select>
                                    @error('language') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Timezone') }} *</label>
                                    <select wire:model="timezone" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                        <option value="Africa/Cairo">Africa/Cairo</option>
                                        <option value="UTC">UTC</option>
                                        <option value="America/New_York">America/New_York</option>
                                        <option value="Europe/London">Europe/London</option>
                                        <option value="Asia/Dubai">Asia/Dubai</option>
                                    </select>
                                    @error('timezone') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-white/80 text-sm font-bold mb-2">{{ translate_inc('Theme') }} *</label>
                                    <select wire:model="theme" 
                                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all hover:bg-white/10 cursor-pointer">
                                        <option value="light">{{ translate_inc('Light') }}</option>
                                        <option value="dark">{{ translate_inc('Dark') }}</option>
                                        <option value="auto">{{ translate_inc('Auto') }}</option>
                                    </select>
                                    @error('theme') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="pt-8 mt-8 border-t border-white/10">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <a href="{{ url('/admin/admins') }}" 
                                class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg w-full sm:w-auto text-center">
                                {{ translate_inc('Cancel') }}
                            </a>
                            <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white rounded-xl font-bold transition-all hover:scale-105 shadow-lg transform hover:shadow-red-500/50 w-full sm:w-auto">
                                {{ translate_inc('Create Admin') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Loading Indicator -->
    <div wire:loading wire:target="createAdmin" 
         class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50">
        <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl p-8 border border-white/20 shadow-2xl">
            <div class="flex flex-col items-center gap-4">
                <div class="h-12 w-12 border-4 border-red-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-white font-bold">{{ translate_inc('Creating Admin...') }}</p>
            </div>
        </div>
    </div>
</div>