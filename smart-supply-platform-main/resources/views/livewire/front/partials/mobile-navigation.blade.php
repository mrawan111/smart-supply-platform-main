<!-- Mobile Bottom Navigation - iPhone Style -->
<nav class="fixed bottom-0 left-0 right-0 bg-white/98 backdrop-blur-xl border-t border-gray-200 z-50 lg:hidden shadow-2xl">
    <div class="grid grid-cols-5 gap-0 px-1">
        <!-- Home -->
        <a   wire:navigate  href="/#home"      class="flex flex-col items-center justify-center py-2 transition-all active:scale-95  text-gray-500">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="text-[10px] font-bold">{{ translate_inc('home') }}</span>
        </a>

        <!-- Features -->
        <a wire:navigate  href="/#features" class="flex flex-col items-center justify-center py-2 transition-all active:scale-95  text-gray-500">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            <span class="text-[10px] font-bold">{{ translate_inc('features') }}</span>
        </a>

        <!-- Jobs - Center with special design -->
        <a wire:navigate    href="/job-offers"   class="flex flex-col items-center justify-center -mt-8 active:scale-95 transition-transform">
            <div class="relative">
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-3.5 shadow-2xl border-4 border-white">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="absolute -top-1 -right-1 h-3 w-3 bg-red-500 rounded-full border-2 border-white"></div>
            </div>
            <span class="text-[10px] font-bold text-indigo-600 mt-1">{{ translate_inc('opportunities') }}</span>
        </a>

        <!-- Pricing -->
        <a wire:navigate  href="/#pricing"   class="flex flex-col items-center justify-center py-2 transition-all active:scale-95  text-gray-500">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-[10px] font-bold">{{ translate_inc('pricing') }}</span>
        </a>

        <!-- Account -->
        <a  wire:navigate  href="/customer/dashboard"  class="flex flex-col items-center justify-center py-2 transition-all active:scale-95  text-gray-500">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="text-[10px] font-bold">{{ translate_inc('my_account') }}</span>
        </a>
    </div>
    <!-- Safe area for iPhone home indicator -->
    <div class="h-[env(safe-area-inset-bottom)] bg-white"></div>
</nav>