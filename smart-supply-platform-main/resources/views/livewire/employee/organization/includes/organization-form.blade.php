{{-- Organization Form Tab --}}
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

            <!-- Organization Number -->
            <div class="space-y-3">
                <label class="flex items-center gap-2 text-sm font-bold text-white">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    {{ translate_inc('organization_number') }} *
                </label>
                <input type="text" wire:model="form.organization_number" 
                    class="w-full px-6 py-4 bg-white/10 border-2 border-white/20 rounded-2xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
                    placeholder="Organization Number">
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