<!-- View Branch Modal -->
@if($showViewModal && $selectedBranch)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-4xl border-2 border-white/20 max-h-[90vh] flex flex-col">
<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-8 py-4 sm:py-6 flex-shrink-0">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4">
    <div class="h-16 w-16 rounded-2xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-white text-3xl">
        🏢
    </div>
    <div>
        <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-white">
            {{ localize($selectedBranch->name) ?? '' }}
        </h3>
        <p class="text-blue-100 text-sm sm:text-base">{{ translate_inc('branch_details') }}</p>
    </div>
</div>
<button wire:click="closeModals" class="text-white/80 hover:text-white transition-colors">
    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
</button>
</div>
</div>

<!-- Branch Details - Scrollable -->
<div class="overflow-y-auto flex-1 px-4 sm:px-8 py-4 sm:py-6 space-y-4">

<!-- Status Card -->
<div class="bg-white/5 rounded-xl p-4">
<div class="text-white/60 text-xs uppercase tracking-wider mb-2">{{ translate_inc('status') }}</div>
<div class="flex items-center gap-2">
    <span class="px-3 py-1 rounded-lg text-sm font-bold
        @if($selectedBranch->status === 'active') bg-green-500/20 text-green-300
        @else bg-gray-500/20 text-gray-300 @endif">
        {{ translate_inc($selectedBranch->status) }}
    </span>
</div>
</div>

<!-- Basic Information -->
@if($selectedBranch->description)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    {{ translate_inc('description') }}
</h4>
<div class="text-white/80 text-sm leading-relaxed">
    {{ $selectedBranch->description['ar'] ?? $selectedBranch->description['en'] }}
</div>
</div>
@endif

<!-- Location Information -->
@if($selectedBranch->address || $selectedBranch->city || $selectedBranch->country)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    {{ translate_inc('location_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($selectedBranch->address)
    <div class="sm:col-span-2">
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('address') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->address }}</div>
    </div>
    @endif
    @if($selectedBranch->city)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('city') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->city }}</div>
    </div>
    @endif
    @if($selectedBranch->state)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('state') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->state }}</div>
    </div>
    @endif
    @if($selectedBranch->country)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('country') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->country }}</div>
    </div>
    @endif
    @if($selectedBranch->postal_code)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('postal_code') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->postal_code }}</div>
    </div>
    @endif
    @if($selectedBranch->latitude && $selectedBranch->longitude)
    <div class="sm:col-span-2">
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('coordinates') }}</div>
        <div class="text-white font-medium">
            {{ translate_inc('latitude') }}: {{ $selectedBranch->latitude }} / 
            {{ translate_inc('longitude') }}: {{ $selectedBranch->longitude }}
        </div>
    </div>
    @endif
    @if($selectedBranch->city)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('city_from_database') }}</div>
        <div class="text-white font-medium">
            {{ $selectedBranch->city->name['ar'] ?? $selectedBranch->city->name['en'] ?? '-' }}
        </div>
    </div>
    @endif
</div>
</div>
@endif

<!-- Contact Information -->
@if($selectedBranch->phone || $selectedBranch->email || $selectedBranch->contact_info)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('contact_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($selectedBranch->phone)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('phone') }}</div>
        <div class="flex items-center gap-2 text-white font-medium">
            <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            {{ $selectedBranch->phone }}
        </div>
    </div>
    @endif
    @if($selectedBranch->email)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('email') }}</div>
        <div class="flex items-center gap-2 text-white font-medium break-all">
            <svg class="w-4 h-4 text-white/60 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            {{ $selectedBranch->email }}
        </div>
    </div>
    @endif
    @if($selectedBranch->contact_info)
    <div class="sm:col-span-2">
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('additional_contact_info') }}</div>
        <div class="bg-white/5 rounded-lg p-3 text-white/80 text-sm font-mono">
            {{ json_encode(json_decode($selectedBranch->contact_info), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
        </div>
    </div>
    @endif
</div>
</div>
@endif

<!-- Management Information -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    {{ translate_inc('management_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('organization') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->organization->name['ar'] ?? $selectedBranch->organization->name['en'] }}</div>
    </div>
    @if($selectedBranch->manager)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('manager') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->manager->name  ?? '' }}</div>
    </div>
    @endif
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('branch_id') }}</div>
        <div class="text-white font-medium">#{{ $selectedBranch->id }}</div>
    </div>
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('created_at') }}</div>
        <div class="text-white font-medium">{{ $selectedBranch->created_at->format('Y-m-d H:i') }}</div>
    </div>
</div>
</div>

</div>

<!-- Footer Actions -->
<div class="flex items-center justify-end gap-3 px-4 sm:px-8 py-4 border-t border-white/20 bg-slate-900/50 flex-shrink-0">
<button wire:click="closeModals" 
class="px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all">
{{ translate_inc('close') }}
</button>
</div>
</div>
</div>
</div>
@endif
