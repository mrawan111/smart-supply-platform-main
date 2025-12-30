{{-- /Users/marcel/Documents/projects/smart-supply-platform/resources/views/livewire/employee/organization.blade.php --}}
{{-- employee/organization-section --}}
<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-4 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Stunning Header with Animated Gradient -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-12 shadow-2xl">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
                            🏢
                        </div>
                        <div>
                            <h1 class="text-5xl font-black text-white mb-2 tracking-tight">{{ translate_inc('organization_management') }}</h1>
                            <p class="text-blue-100 text-xl font-medium">{{ translate_inc('manage_organizations_branches_employees') }}</p>
                        </div>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
            </div>

            <!-- Success/Error Messages -->
            @if (session()->has('message'))
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 border-l-4 border-green-300 rounded-2xl p-5 shadow-2xl animate-fade-in">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-white font-bold text-lg">{{ session('message') }}</p>
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-gradient-to-r from-red-500 to-rose-600 border-l-4 border-red-300 rounded-2xl p-5 shadow-2xl">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-white font-bold text-lg">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Premium Tabs with Glassmorphism -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-3 border border-white/20">
                <div class="grid grid-cols-3 gap-3">
                    <button wire:click="$set('currentTab', 'organization')" 
                        class="group relative px-8 py-5 rounded-2xl font-black text-lg transition-all duration-500 overflow-hidden transform hover:scale-105
                        {{ $currentTab === 'organization' ? 'bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white shadow-2xl scale-105' : 'text-white/80 hover:bg-white/10' }}">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            {{ translate_inc('organization_data') }}
                        </span>
                        @if($currentTab === 'organization')
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-400 via-indigo-500 to-purple-500 opacity-0 group-hover:opacity-20 transition-opacity"></div>
                        @endif
                    </button>
                    <button wire:click="$set('currentTab', 'branches')" 
                        class="group relative px-8 py-5 rounded-2xl font-black text-lg transition-all duration-500 transform hover:scale-105
                        {{ $currentTab === 'branches' ? 'bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white shadow-2xl scale-105' : 'text-white/80 hover:bg-white/10' }}">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ translate_inc('branches') }}
                            <span class="px-2 py-0.5 bg-white/20 rounded-lg text-sm">{{ $branches->count() }}</span>
                        </span>
                    </button>
                    <button wire:click="$set('currentTab', 'employees')" 
                        class="group relative px-8 py-5 rounded-2xl font-black text-lg transition-all duration-500 transform hover:scale-105
                        {{ $currentTab === 'employees' ? 'bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white shadow-2xl scale-105' : 'text-white/80 hover:bg-white/10' }}">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            {{ translate_inc('employees') }}
                            <span class="px-2 py-0.5 bg-white/20 rounded-lg text-sm">{{ $employees->count() }}</span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Organization Form Tab -->
            @if($currentTab === 'organization')
                <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-10 border border-white/20">
                    <div class="flex items-center gap-5 mb-10">
                        <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-3xl shadow-2xl">
                            📋
                        </div>
                        <h2 class="text-4xl font-black text-white">
                            {{ $organization ? translate_inc('edit_organization') : translate_inc('create_organization') }}
                        </h2>
                    </div>
                    
                    <form wire:submit.prevent="saveOrganization" class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Name AR -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ translate_inc('organization_name_ar') }} *
                                </label>
                                <input type="text" wire:model="form.name_ar" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="{{ translate_inc('enter_organization_name') }}">
                                @error('form.name_ar') <span class="text-red-300 text-sm flex items-center gap-2 mt-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    {{ $message }}
                                </span> @enderror
                            </div>

                            <!-- Name EN -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ translate_inc('organization_name_en') }} *
                                </label>
                                <input type="text" wire:model="form.name_en" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="Organization Name">
                                @error('form.name_en') <span class="text-red-300 text-sm flex items-center gap-2 mt-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    {{ $message }}
                                </span> @enderror
                            </div>


                                {{-- branche_number --}}

                                 <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ translate_inc('organization_number') }} *
                                </label>
                                <input type="text" wire:model="form.organization_number" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="Organization Name">
                                @error('form.organization_number') <span class="text-red-300 text-sm flex items-center gap-2 mt-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    {{ $message }}
                                </span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                            <!-- Type -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    {{ translate_inc('type') }} *
                                </label>
                                <select wire:model="form.type" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                                    <option value="" class="bg-slate-800">{{ translate_inc('select_type') }}</option>
                                    <option value="supplier" class="bg-slate-800">{{ translate_inc('supplier') }}</option>
                                    <option value="company" class="bg-slate-800">{{ translate_inc('company') }}</option>
                                    <option value="agency" class="bg-slate-800">{{ translate_inc('agency') }}</option>
                                </select>
                                @error('form.type') <span class="text-red-300 text-sm mt-2">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ translate_inc('email') }}
                                </label>
                                <input type="email" wire:model="form.email" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="info@company.com">
                            </div>

                            <!-- Phone -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ translate_inc('phone') }}
                                </label>
                                <input type="text" wire:model="form.phone" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="+966 50 123 4567">
                            </div>

                            <!-- Tax Number -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ translate_inc('tax_number') }}
                                </label>
                                <input type="text" wire:model="form.tax_number" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="123456789">
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2 space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ translate_inc('address') }}
                                </label>
                                <input type="text" wire:model="form.address" 
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                                    placeholder="{{ translate_inc('enter_address') }}">
                            </div>

                            <!-- Description AR -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                    </svg>
                                    {{ translate_inc('description_ar') }}
                                </label>
                                <textarea wire:model="form.description_ar" rows="3"
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl resize-none"
                                    placeholder="{{ translate_inc('enter_description') }}"></textarea>
                            </div>

                            <!-- Description EN -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-white">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                    </svg>
                                    {{ translate_inc('description_en') }}
                                </label>
                                <textarea wire:model="form.description_en" rows="3"
                                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl resize-none"
                                    placeholder="Enter description"></textarea>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="submit" 
                                class="group flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white rounded-2xl font-black text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ $organization ? translate_inc('update_data') : translate_inc('create_organization') }}
                            </button>
                        </div>
                    </form>
                </div>

            @elseif($currentTab === 'branches')
                <!-- Branches Section -->
                   <!-- Branches Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Branches List -->
        <div class="lg:col-span-2 space-y-6">
            @forelse($branches as $branch)
            <div class="group bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 hover:shadow-blue-500/20 transition-all duration-500 border border-white/20 hover:border-blue-400/50 hover:scale-105">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-start gap-4 mb-5">
                            <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl shadow-2xl flex-shrink-0">
                                🏢
                            </div>
                            <div>
                                <h4 class="text-2xl font-black text-white mb-2">
                                    {{ localize($branch->name) ?? translate_inc('branch') }}
                                </h4>
                                <p class="text-base text-white/70 mb-2">{{ localize($branch->name) ?? '' }} </p>
                                <p class="text-base text-white/70 mb-2">({{ $branch->branche_number ?? '' }}) </p>
                                
                                @if($branch->description)
                                <p class="text-sm text-white/60">{{ localize($branch->description) ?? '' }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-3 mb-4">
                            @if($branch->city)
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500/20 text-blue-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                                {{ $branch->city->name ?? '' }}
                            </span>
                            @endif
                            @if($branch->phone)
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-500/20 text-green-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ $branch->phone }}
                            </span>
                            @endif
                            @if($branch->latitude && $branch->longitude)
                            <a href="https://www.google.com/maps?q={{ $branch->latitude }},{{ $branch->longitude }}" target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-red-500/20 text-red-300 rounded-xl text-sm font-bold backdrop-blur-sm hover:bg-red-500/30 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                                {{ translate_inc('view_on_map') }}
                            </a>
                            @endif
                            @if($branch->manager)
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-purple-500/20 text-purple-300 rounded-xl text-sm font-bold backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ $branch->manager->name }}
                            </span>
                            @endif
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold backdrop-blur-sm
                                {{ $branch->status === 'active' ? 'bg-green-500/20 text-green-300' : 'bg-gray-500/20 text-gray-300' }}">
                                {{ $branch->status === 'active' ? '✓ ' . translate_inc('active') : '✕ ' . translate_inc('inactive') }}
                            </span>
                        </div>

                        @if($branch->institutionalWorks->count() > 0)
                            <div class="pt-4 border-t border-white/10">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-sm font-bold text-white/80">{{ translate_inc('institutional_works') }}:</span>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($branch->institutionalWorks as $branchWork)
                                        @php
                                            $workTitle = is_string($branchWork->institutionalWork->title) 
                                                ? json_decode($branchWork->institutionalWork->title, true) 
                                                : $branchWork->institutionalWork->title;
                                        @endphp
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-purple-500/20 text-purple-300 rounded-lg text-xs font-semibold backdrop-blur-sm">
                                            {{ localize($workTitle) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex gap-3 ml-4">
                        <button wire:click="editBranch({{ $branch->id }})"
                            class="p-4 bg-blue-500/20 text-blue-300 rounded-2xl hover:bg-blue-500/30 hover:scale-110 transition-all backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="deleteBranch({{ $branch->id }})" wire:confirm="{{ translate_inc('are_you_sure') }}"
                            class="p-4 bg-red-500/20 text-red-300 rounded-2xl hover:bg-red-500/30 hover:scale-110 transition-all backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-20 text-center border border-white/20">
                <div class="text-9xl mb-8 animate-bounce">🏢</div>
                <h3 class="text-4xl font-black text-white mb-4">{{ translate_inc('no_branches_yet') }}</h3>
                <p class="text-white/70 text-xl">{{ translate_inc('start_by_adding_first_branch') }}</p>
            </div>
            @endforelse
        </div>

        <!-- Add Branch Form with Map -->
        <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 sticky top-8 h-fit border border-white/20">
            <div class="flex items-center gap-4 mb-8">
                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl shadow-2xl">
                    {{ $branchForm['id'] ? '✏️' : '➕' }}
                </div>
                <h3 class="text-2xl font-black text-white">
                    {{ $branchForm['id'] ? translate_inc('edit_branch') : translate_inc('add_branch') }}
                </h3>
            </div>
            
            <form wire:submit.prevent="saveBranch" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branch_name_ar') }} *</label>
                    <input type="text" wire:model="branchForm.name_ar" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="{{ translate_inc('main_branch') }}">
                    @error('branchForm.name_ar') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branch_name_en') }} *</label>
                    <input type="text" wire:model="branchForm.name_en" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="Main Branch">
                    @error('branchForm.name_en') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branche_number') }} *</label>
                    <input type="text" wire:model="branchForm.branche_number" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="Branch Number">
                    @error('branchForm.branche_number') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Institutional Works Selection -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('institutional_works') }}</label>
                    <div class="bg-white/5 border-2 border-white/20 rounded-xl p-4 max-h-48 overflow-y-auto backdrop-blur-xl">
                        <div class="space-y-2">
                            @foreach($institutionalWorks as $work)
                                @php
                                    $workTitle = is_string($work->title) 
                                        ? json_decode($work->title, true) 
                                        : $work->title;
                                @endphp
                                <label class="flex items-start gap-3 cursor-pointer hover:bg-white/10 p-2 rounded-lg transition group">
                                    <input type="checkbox" 
                                        wire:model="branchForm.selectedInstitutionalWorks" 
                                        value="{{ $work->id }}"
                                        class="mt-1 rounded border-white/30 text-purple-500 focus:ring-purple-500 focus:ring-2">
                                    <span class="text-white text-sm group-hover:text-purple-300 transition">{{ localize($workTitle) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @error('branchForm.selectedInstitutionalWorks') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('city') }}</label>
                    <select wire:model="branchForm.city_id" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                        <option value="" class="bg-slate-800">{{ translate_inc('select_city') }}</option>
                        @foreach (get_full_cities() as $item)
                        <option value="{{ $item['id'] }}" class="bg-slate-800">{{ $item['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('phone') }}</label>
                    <input type="text" wire:model="branchForm.phone" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="+966 50 123 4567">
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('email') }}</label>
                    <input type="email" wire:model="branchForm.email" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="branch@company.com">
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('address') }}</label>
                    <textarea wire:model="branchForm.address" rows="2"
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl resize-none"
                        placeholder="{{ translate_inc('detailed_address') }}"></textarea>
                </div>

                <!-- Google Maps URL Input -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                        {{ translate_inc('google_map') }}
                    </label>
                    <input type="text" wire:model.blur="google_map" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                        placeholder="{{ translate_inc('Paste_Google_Maps_link_here') }}">
                    @error('google_map') <span class="text-red-300 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Location Picker Section -->
                <div class="bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl p-5 border-2 border-blue-400/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-black text-white">{{ translate_inc('pick_location') }}</h4>
                    </div>

                    <!-- Map Container -->
                    <div id="mapContainer" class="mb-4 rounded-xl overflow-hidden border-2 border-white/20 hidden">
                        <div id="map" style="height: 400px; width: 100%;"></div>
                    </div>

                    <!-- Toggle Map Button -->
                    <button type="button" onclick="toggleMap()" 
                        class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-bold hover:from-blue-600 hover:to-indigo-700 transition-all backdrop-blur-sm flex items-center justify-center gap-2 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        <span id="mapToggleText">{{ translate_inc('show_map') }}</span>
                    </button>

                    <!-- Current Location Button -->
                    <button type="button" onclick="getCurrentLocationMap()" 
                        class="w-full px-4 py-3 bg-green-500/20 text-green-300 rounded-xl font-bold hover:bg-green-500/30 transition-all backdrop-blur-sm flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ translate_inc('get_current_location') }}
                    </button>

                    <div id="location-status" class="mt-3 text-sm text-center hidden"></div>
                </div>

                <!-- Coordinates Display -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('latitude') }}</label>
                        <input type="text" wire:model="branchForm.latitude" id="latitude" 
                            class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                            placeholder="24.7136" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('longitude') }}</label>
                        <input type="text" wire:model="branchForm.longitude" id="longitude" 
                            class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                            placeholder="46.6753" readonly>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branch_manager') }}</label>
                    <select wire:model="branchForm.manager_id" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                        <option value="" class="bg-slate-800">{{ translate_inc('no_manager') }}</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->user_id }}" class="bg-slate-800">{{ $emp->user->name ?? '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('status') }}</label>
                    <select wire:model="branchForm.status" 
                        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                        <option value="active" class="bg-slate-800">✅ {{ translate_inc('active') }}</option>
                        <option value="pending" class="bg-slate-800">⏳ {{ translate_inc('pending') }}</option>
                        <option value="inactive" class="bg-slate-800">❌ {{ translate_inc('inactive') }}</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" 
                        class="flex-1 px-5 py-4 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white rounded-xl font-black hover:shadow-2xl hover:scale-105 transition-all">
                        {{ $branchForm['id'] ? translate_inc('update') : translate_inc('add') }}
                    </button>
                    @if($branchForm['id'])
                    <button type="button" wire:click="resetBranchForm"
                        class="px-5 py-4 bg-white/10 text-white rounded-xl font-bold hover:bg-white/20 transition-all backdrop-blur-xl">
                        {{ translate_inc('cancel') }}
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Leaflet Map Scripts -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        let map = null;
        let marker = null;
        let mapVisible = false;

        function initializeMap() {
            if (map) return;

            const lat = parseFloat(document.getElementById('latitude').value) || 24.7136;
            const lng = parseFloat(document.getElementById('longitude').value) || 46.6753;

            map = L.map('map').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            marker = L.marker([lat, lng], {
                draggable: true,
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map);

            marker.bindPopup('📍 Branch Location').openPopup();

            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateCoordinates(position.lat, position.lng);
            });

            map.on('click', function(e) {
                const { lat, lng } = e.latlng;
                marker.setLatLng([lat, lng]);
                updateCoordinates(lat, lng);
                marker.openPopup();
            });
        }

        function toggleMap() {
            const mapContainer = document.getElementById('mapContainer');
            const toggleText = document.getElementById('mapToggleText');
            
            mapVisible = !mapVisible;
            
            if (mapVisible) {
                mapContainer.classList.remove('hidden');
                toggleText.textContent = '{{ translate_inc("hide_map") }}';
                setTimeout(() => {
                    initializeMap();
                    map.invalidateSize();
                }, 100);
            } else {
                mapContainer.classList.add('hidden');
                toggleText.textContent = '{{ translate_inc("show_map") }}';
            }
        }

        function updateCoordinates(lat, lng) {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            
            latInput.value = lat.toFixed(6);
            lngInput.value = lng.toFixed(6);
            
            // Trigger Livewire update
            latInput.dispatchEvent(new Event('input'));
            lngInput.dispatchEvent(new Event('input'));
            
            @this.set('branchForm.latitude', lat.toFixed(6));
            @this.set('branchForm.longitude', lng.toFixed(6));
            
            showStatus('✅ Coordinates updated: ' + lat.toFixed(6) + ', ' + lng.toFixed(6), 'success');
        }

        function getCurrentLocationMap() {
            const statusEl = document.getElementById('location-status');

            if (!navigator.geolocation) {
                showStatus('❌ Geolocation is not supported by your browser', 'error');
                return;
            }

            showStatus('📡 Getting your location...', 'info');

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    updateCoordinates(lat, lng);

                    if (map && marker) {
                        map.setView([lat, lng], 15);
                        marker.setLatLng([lat, lng]);
                        marker.openPopup();
                    }

                    showStatus('✅ Location obtained successfully!', 'success');
                },
                function(error) {
                    let message = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = '❌ Location permission denied. Please enable location access.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = '❌ Location information is unavailable.';
                            break;
                        case error.TIMEOUT:
                            message = '❌ The request to get location timed out.';
                            break;
                        default:
                            message = '❌ An unknown error occurred.';
                            break;
                    }
                    showStatus(message, 'error');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function showStatus(message, type) {
            const statusEl = document.getElementById('location-status');
            statusEl.classList.remove('hidden');
            statusEl.classList.remove('text-green-300', 'text-red-300', 'text-blue-300');
            
            if (type === 'success') {
                statusEl.classList.add('text-green-300');
            } else if (type === 'error') {
                statusEl.classList.add('text-red-300');
            } else {
                statusEl.classList.add('text-blue-300');
            }
            
            statusEl.textContent = message;
            
            if (type === 'success') {
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 5000);
            }
        }

        // Listen for Livewire updates to sync map with form values
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', ({ el, component }) => {
                const lat = parseFloat(document.getElementById('latitude')?.value);
                const lng = parseFloat(document.getElementById('longitude')?.value);
                
                if (map && marker && !isNaN(lat) && !isNaN(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng]);
                }
            });
        });

        // Update map when editing branch
        window.addEventListener('branch-edited', event => {
            if (map && marker) {
                const lat = parseFloat(document.getElementById('latitude').value) || 24.7136;
                const lng = parseFloat(document.getElementById('longitude').value) || 46.6753;
                
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], 13);
                marker.openPopup();
            }
        });
    </script>

            @else
                <!-- Employees Section -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Employees List -->
                    <div class="lg:col-span-2 space-y-6">
                        @forelse($employees as $employee)
                        <div class="group bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 hover:shadow-purple-500/20 transition-all duration-500 border border-white/20 hover:border-purple-400/50 hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-5 flex-1">
                                    <div class="relative">
                                        <div class="h-20 w-20 rounded-3xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white font-black text-3xl shadow-2xl">
                                            {{ substr($employee->user->name ?? 'U', 0, 2) }}
                                        </div>
                                        <div class="absolute -bottom-2 -right-2 h-6 w-6 rounded-full {{ $employee->status === 'active' ? 'bg-green-400' : ($employee->status === 'pending' ? 'bg-yellow-400' : 'bg-gray-400') }} border-4 border-slate-900"></div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-2xl font-black text-white mb-2">{{ $employee->user->name ?? translate_inc('user') }}</h4>
                                        <p class="text-base text-white/70 mb-3">{{ $employee->user->email ?? '' }}</p>
                                        <div class="flex flex-wrap gap-2">
                                            @if($employee->branch)
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-500/20 text-blue-300 text-xs rounded-lg font-bold backdrop-blur-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                {{ localize($employee->branch->name) ?? translate_inc('branch') }}
                                            </span>
                                            @endif
                                            @if($employee->supplierRole)
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-purple-500/20 text-purple-300 text-xs rounded-lg font-bold backdrop-blur-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ localize($employee->supplierRole->name) ?? translate_inc('role') }}
                                            </span>
                                            @endif
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold backdrop-blur-sm
                                                {{ $employee->status === 'active' ? 'bg-green-500/20 text-green-300' : ($employee->status === 'pending' ? 'bg-yellow-500/20 text-yellow-300' : 'bg-gray-500/20 text-gray-300') }}">
                                                {{ $employee->status === 'active' ? translate_inc('active') : ($employee->status === 'pending' ? translate_inc('pending') : translate_inc('inactive')) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button wire:click="removeEmployee({{ $employee->id }})" wire:confirm="{{ translate_inc('are_you_sure') }}"
                                    class="p-4 bg-red-500/20 text-red-300 rounded-2xl hover:bg-red-500/30 hover:scale-110 transition-all ml-4 backdrop-blur-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-20 text-center border border-white/20">
                            <div class="text-9xl mb-8 animate-bounce">👥</div>
                            <h3 class="text-4xl font-black text-white mb-4">{{ translate_inc('no_employees_yet') }}</h3>
                            <p class="text-white/70 text-xl">{{ translate_inc('start_by_adding_employees') }}</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Add Employee Form -->
                    <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 sticky top-8 h-fit border border-white/20">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl shadow-2xl">
                                👤
                            </div>
                            <h3 class="text-2xl font-black text-white">{{ translate_inc('add_employee') }}</h3>
                        </div>
                        
                        <form wire:submit.prevent="addEmployee" class="space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('user') }} *</label>
                                <select wire:model="employeeForm.user_id" 
                                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                                    <option value="" class="bg-slate-800">{{ translate_inc('select_user') }}</option>
                                    {{-- @foreach($availableUsers as $user) --}}
                                     @foreach($employees as $user)

                                    <option value="{{ $user->user_id }}" class="bg-slate-800">{{ $user->user?->name??'' }} - ({{ $user->user?->number??'' }} ) - {{ $user->user?->email??'' }}</option>
                                    @endforeach
                                </select>
                                @error('employeeForm.user_id') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branch') }}</label>
                                <select wire:model="employeeForm.branch_id" 
                                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                                    <option value="" class="bg-slate-800">{{ translate_inc('no_branch') }}</option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" class="bg-slate-800">{{ localize($branch->name) ?? translate_inc('branch') }}.   ({{ $branch->branche_number??'' }}) </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('job_role') }}</label>
                                <select wire:model="employeeForm.supplier_role_id" 
                                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                                    <option value="" class="bg-slate-800">{{ translate_inc('no_role') }}</option>
                                    @foreach($roles as $role)
                                    <option value="{{ $role->id }}" class="bg-slate-800">{{ localize($role->name) ?? translate_inc('role') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('status') }}</label>
                                <select wire:model="employeeForm.status" 
                                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                                    <option value="active" class="bg-slate-800">✅ {{ translate_inc('active') }}</option>
                                    <option value="pending" class="bg-slate-800">⏳ {{ translate_inc('pending') }}</option>
                                    <option value="inactive" class="bg-slate-800">❌ {{ translate_inc('inactive') }}</option>
                                </select>
                            </div>

                            <button type="submit" 
                                class="w-full px-5 py-4 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white rounded-xl font-black hover:shadow-2xl hover:scale-105 transition-all">
                                {{ translate_inc('add_employee') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </main>

    <!-- Geolocation Script -->
    <script>
        function getLocation() {
            const statusEl = document.getElementById('location-status');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            if (!navigator.geolocation) {
                showStatus('{{ translate_inc("geolocation_not_supported") }}', 'error');
                return;
            }

            showStatus('{{ translate_inc("getting_location") }}...', 'info');

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    latitudeInput.value = lat;
                    longitudeInput.value = lng;

                    latitudeInput.dispatchEvent(new Event('input'));
                    longitudeInput.dispatchEvent(new Event('input'));

                    @this.set('branchForm.latitude', lat);
                    @this.set('branchForm.longitude', lng);

                    showStatus('{{ translate_inc("location_obtained_successfully") }}', 'success');
                },
                function(error) {
                    let message = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = '{{ translate_inc("location_permission_denied") }}';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = '{{ translate_inc("location_unavailable") }}';
                            break;
                        case error.TIMEOUT:
                            message = '{{ translate_inc("location_timeout") }}';
                            break;
                        default:
                            message = '{{ translate_inc("location_error") }}';
                            break;
                    }
                    showStatus(message, 'error');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function showStatus(message, type) {
            const statusEl = document.getElementById('location-status');
            statusEl.classList.remove('hidden');
            statusEl.classList.remove('text-green-300', 'text-red-300', 'text-blue-300');
            
            if (type === 'success') {
                statusEl.classList.add('text-green-300');
            } else if (type === 'error') {
                statusEl.classList.add('text-red-300');
            } else {
                statusEl.classList.add('text-blue-300');
            }
            
            statusEl.textContent = message;
            
            if (type === 'success') {
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 5000);
            }
        }
    </script>
</div>