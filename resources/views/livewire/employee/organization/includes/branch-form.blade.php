{{-- Branch Form Partial --}}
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
        @include('livewire.employee.organization.includes.location-picker')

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