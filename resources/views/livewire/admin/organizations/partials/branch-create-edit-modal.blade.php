<!-- Create/Edit Modal -->
@if($showCreateModal || $showEditModal)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 text-center sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-5xl border-2 border-white/20 max-h-[90vh] flex flex-col">
<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-8 py-4 sm:py-6 flex-shrink-0">
<div class="flex items-center justify-between">
<h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-white">
    {{ $showCreateModal ? translate_inc('add_branch') : translate_inc('edit_branch') }}
</h3>
<button wire:click="closeModals" class="text-white/80 hover:text-white transition-colors">
    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
</button>
</div>
</div>

<!-- Form - Scrollable -->
<form wire:submit.prevent="{{ $showCreateModal ? 'create' : 'update' }}" class="overflow-y-auto flex-1">
<div class="px-4 sm:px-8 py-4 sm:py-6 space-y-6">

<!-- Basic Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    {{ translate_inc('basic_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('name_arabic') }} *</label>
        <input type="text" wire:model="name_ar" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('name_ar') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('name_english') }} *</label>
        <input type="text" wire:model="name_en" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('name_en') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('description_arabic') }}</label>
        <textarea wire:model="description_ar" rows="2"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
        @error('description_ar') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('description_english') }}</label>
        <textarea wire:model="description_en" rows="2"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
        @error('description_en') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('status') }} *</label>
        <select wire:model="status" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="active">{{ translate_inc('active') }}</option>
            <option value="inactive">{{ translate_inc('inactive') }}</option>
        </select>
        @error('status') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('manager') }}</label>
        <select wire:model="manager_id" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="">{{ translate_inc('select_manager') }}</option>
            @foreach($managers as $manager)
                <option value="{{ $manager->id }}">{{ $manager->name ?? ''}}</option>
            @endforeach
        </select>
        @error('manager_id') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
</div>
</div>

<!-- Location Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    {{ translate_inc('location_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('address') }}</label>
        <textarea wire:model="address" rows="2"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
        @error('address') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('city') }}</label>
        <input type="text" wire:model="city" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('city') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('state') }}</label>
        <input type="text" wire:model="state" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('state') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('country') }}</label>
        <input type="text" wire:model="country" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('country') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('postal_code') }}</label>
        <input type="text" wire:model="postal_code" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('postal_code') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('city_from_database') }}</label>
        <select wire:model="city_id" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="">{{ translate_inc('select_city') }}</option>
            @foreach($cities as $cityItem)
                <option value="{{ $cityItem->id }}">{{ $cityItem->name['ar'] ?? $cityItem->name['en'] }}</option>
            @endforeach
        </select>
        @error('city_id') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('latitude') }}</label>
        <input type="text" wire:model="latitude" placeholder="Ex: 30.0444"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('latitude') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('longitude') }}</label>
        <input type="text" wire:model="longitude" placeholder="Ex: 31.2357"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('longitude') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
</div>
</div>

<!-- Contact Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('contact_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('phone') }}</label>
        <input type="text" wire:model="phone" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('phone') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('email') }}</label>
        <input type="email" wire:model="email" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('email') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('additional_contact_info') }} (JSON)</label>
        <textarea wire:model="contact_info" rows="3" placeholder='{"whatsapp": "+1234567890", "fax": "..."}'
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all font-mono"></textarea>
        @error('contact_info') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
</div>
</div>

</div>

<!-- Actions -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4 px-4 sm:px-8 py-4 sm:py-6 border-t border-white/20 bg-slate-900/50 flex-shrink-0">
<button type="button" wire:click="closeModals" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all order-2 sm:order-1">
{{ translate_inc('cancel') }}
</button>
<button type="submit" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 order-1 sm:order-2">
{{ $showCreateModal ? translate_inc('add_branch') : translate_inc('update_branch') }}
</button>
</div>
</form>
</div>
</div>
</div>
@endif