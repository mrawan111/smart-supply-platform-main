<div>
    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200 shadow-lg">
        <!-- TopBar -->
        @livewire('customer.partials.top-bar')
        
        <!-- Navigation -->
        <div class="px-4 lg:px-8 py-4">
            <nav class="flex items-center gap-2 overflow-x-auto custom-scrollbar">
                <!-- Home -->
                <a href="/customer/dashboard" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/dashboard') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    {{ translate_inc('home') }}
                </a>
                <a href="/customer/c-panel" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/c-panel') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    {{ translate_inc('c-panel') }}
                </a>
                {{-- purchase-request --}}
                   <a href="/customer/purchase-request" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/purchase-request')  || request()->is('customer/automation-request')  || request()->is('customer/purchase-request/supplier')  || request()->is('customer/purchase-request/products')  || request()->is('customer/purchase-request/previous') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 11v6m3-3H9m9-7V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2h6m4-2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4z" />
                    </svg>

                    {{ translate_inc('purchase-request') }}
                </a>
                {{-- add-order --}}
                {{-- <a href="/customer/add-order" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/add-order') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 11v6m3-3H9m9-7V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2h6m4-2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4z" />
                    </svg>

                    {{ translate_inc('add-order') }}
                </a> --}}
{{-- user-organization --}}
<a href="/customer/user-organization" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/user-organization ') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round"
        d="M3 7h4M3 11h4m-4 4h4M9 7h4M9 11h4m-4 4h4M15 7h6M15 11h6m-6 4h6" />
</svg>

                    {{ translate_inc('user-organization ') }}
                </a>
                <!-- Suppliers -->
                <a href="/customer/suppliers" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/suppliers') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-4H7a4 4 0 00-5 4v2h5m10 0H7m10 0a3 3 0 11-6 0m6 0a3 3 0 11-6 0"/>
                        <circle cx="9" cy="7" r="3"/>
                        <circle cx="17" cy="7" r="3"/>
                    </svg>
                    {{ translate_inc('suppliers') }}
                </a>

                <!-- Offers -->
                <a href="/customer/offers" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/offers') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3l9.5 9.5m-.5-5.5h5v5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                    </svg>
                    {{ translate_inc('offers') }}
                </a>

                <!-- Categories -->
                <a href="/customer/products" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/products') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h4v4H4V6zm6 0h4v4h-4V6zm6 0h4v4h-4V6zM4 14h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/>
                    </svg>
                    {{ translate_inc('products') }}
                </a>

                <!-- Job Opportunities -->
                <a href="/customer/job-opportunities" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/job-opportunities') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ translate_inc('job_opportunities') }}
                </a>

                <!-- My Orders -->
                <a href="/customer/orders" wire:navigate
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold whitespace-nowrap
                    {{ request()->is('customer/orders') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100 transition-all' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    {{ translate_inc('my_orders') }}
                </a>
            </nav>
        </div>
    </header>
</div>