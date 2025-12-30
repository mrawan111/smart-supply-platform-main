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