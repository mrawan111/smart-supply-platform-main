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