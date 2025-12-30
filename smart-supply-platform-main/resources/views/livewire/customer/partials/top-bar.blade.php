<div>
     <div class="bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 gradient-animate">
            <div class="px-4 lg:px-8 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-white/95 shadow-lg flex items-center justify-center animate-float">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-bold text-white text-base">
                                
                                {{ full_setting('site_name')?localize(full_setting('site_name')):translate_inc('smart_supply_market')  }}
                                
                               </h1>
                            <p class="text-xs text-white/90">
                                                                {{ full_setting('sub_site_name')?localize(full_setting('sub_site_name')):translate_inc('shop_from_best_suppliers')  }}
 

                        </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Quick Search -->
                        <div class="relative">
                            <button onclick="toggleDropdown('search-dropdown')" data-dropdown-toggle class="flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition-all">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="text-white font-semibold text-sm hidden md:inline">{{ translate_inc('search_products') }}</span>
                            </button>

                            <div id="search-dropdown" class="hidden absolute left-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50">
                                <div class="p-4">
                                    <div class="relative">
                                        <input type="text" placeholder="{{ translate_inc('search_placeholder') }}" class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                        <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                </div>

                                <div class="p-2 border-t border-gray-100">
                                    <p class="px-3 py-2 text-xs font-bold text-gray-400 uppercase">{{ translate_inc('popular_categories') }}</p>
                                    
                                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-purple-50 transition-all">
                                        <div class="p-2 bg-blue-50 rounded-lg">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-sm text-gray-900">{{ translate_inc('electronics') }}</p>
                                            <p class="text-xs text-gray-500">{{ translate_inc('electronics_desc') }}</p>
                                        </div>
                                    </a>

                                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-purple-50 transition-all">
                                        <div class="p-2 bg-green-50 rounded-lg">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-sm text-gray-900">{{ translate_inc('groceries') }}</p>
                                            <p class="text-xs text-gray-500">{{ translate_inc('groceries_desc') }}</p>
                                        </div>
                                    </a>

                                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-purple-50 transition-all">
                                        <div class="p-2 bg-orange-50 rounded-lg">
                                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-sm text-gray-900">{{ translate_inc('furniture') }}</p>
                                            <p class="text-xs text-gray-500">{{ translate_inc('furniture_desc') }}</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                     
                <div class="h-8 w-px bg-white/30"></div>

                <div class="relative">
                    <button 
                        onclick="toggleDropdown('role-dropdown')" 
                        data-dropdown-toggle
                        class="flex items-center gap-2 px-3 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition-all"
                    >
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span class="text-white font-semibold text-sm hidden md:inline"> {{ Auth::user()->role??'' }}</span>
                    </button>

                    <div id="role-dropdown"
                        class="hidden absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 overflow-hidden z-50">
                        
                        @auth
                        {{-- ✅ Admin / Manager --}}
                        @if (in_array(Auth::user()->role, ['admin', 'manager']))
                        <a href="/admin/dashboard" wire:navigate class="flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-all">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span class="font-semibold text-gray-700">{{ translate_inc('admin') }}</span>
                        </a>
                        @endif

                        {{-- ✅ Vendor / Owner / Employee --}}
                        @if (in_array(Auth::user()->role, ['admin', 'manager','vendor', 'owner', 'employee']))
                        <a href="/employee/dashboard" wire:navigate class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition-all">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="font-semibold text-gray-700">{{ translate_inc('vendor') }}</span>
                        </a>
                        @endif

                        {{-- ✅ Customer --}}
                        @if (Auth::user()->role === 'customer')
                        @endif

                        <a href="/customer/dashboard" wire:navigate class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition-all">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="font-semibold text-gray-700">{{ translate_inc('customer') }}</span>
                        </a>
                        @endauth
                    </div>
                </div>
 


                  
                        <div class="h-8 w-px bg-white/30"></div>

                        <!-- Shopping Cart -->
                        <a  href="/customer/cart" wire:navigate class="relative p-2 hover:bg-white/20 rounded-lg transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold">{{ $cart_count  }}</span>
                        </a>

                        <!-- Favorites -->
                        <a  href="/customer/favorite" wire:navigate class="relative p-2 hover:bg-white/20 rounded-lg transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold">{{ $wishlist_count }}</span>
                        </a>
                 

        @livewire('customer.partials.notifications')



                               <!-- Language -->
                        <div class="relative">
                            <button onclick="toggleDropdown('language-dropdown')" data-dropdown-toggle class="flex items-center gap-2 px-3 py-2   hover:bg-white/30 rounded-lg transition-all">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                </svg>
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="language-dropdown" class="hidden absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 overflow-hidden z-50">
                                <a wire:navigate  href="/my-lang/ar" class="flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-all">
                                    <span class="text-2xl">🇸🇦</span>
                                    <span class="font-semibold text-gray-700">{{ translate_inc('arabic') }}</span>
                                </a>
                                <a wire:navigate  href="/my-lang/en" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition-all">
                                    <span class="text-2xl">🇺🇸</span>
                                    <span class="font-semibold text-gray-700">{{ translate_inc('english') }}</span>
                                </a>
                               
                            </div>
                        </div>

                        <div class="h-8 w-px bg-white/30"></div>

                        <!-- User Profile -->
                        <div class="relative">
                            <button onclick="toggleDropdown('profile-dropdown')" data-dropdown-toggle class="flex items-center gap-2 hover:bg-white/20 rounded-lg px-2 py-1 transition-all">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=667eea&color=fff" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full ring-2 ring-white/50">
                                <div class="hidden md:block text-right">
                                    <p class="text-white text-sm font-bold">{{ auth()->user()->name }}</p>
                                </div>
                            </button>

                            <div id="profile-dropdown" class="hidden absolute left-0 mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50">
                                <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                                    <div class="flex items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=667eea&color=fff" alt="{{ auth()->user()->name }}" class="w-12 h-12 rounded-full ring-2 ring-purple-200">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ auth()->user()->name }}</p>
                                            <p class="text-xs text-gray-600"> {{ auth()->user()->email  }}</p>
                                            <p class="text-xs text-gray-600"> ({{ auth()->user()->number  }})</p>
                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2">
 
                                    <a href="/customer/profile"  wire:navigate class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-all">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span class="font-semibold text-sm text-gray-700">{{ translate_inc('profile') }}</span>
                                    </a>

                                    <a  href="/customer/orders" wire:navigate class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-all">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <span class="font-semibold text-sm text-gray-700">{{ translate_inc('my_orders') }}</span>
                                    </a>

                                    <a  href="/customer/wallet" wire:navigate class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-all">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <span class="font-semibold text-sm text-gray-700">{{ translate_inc('wallet') }}</span>
                                    </a>

                                    <a href="/customer/settings"  wire:navigate  class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-all">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="font-semibold text-sm text-gray-700">{{ translate_inc('settings') }}</span>
                                    </a>

                                    <div class="border-t border-gray-100 my-2"></div>

                                    <a  wire:click="logout"  href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-50 transition-all text-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span class="font-bold text-sm">{{ translate_inc('logout') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>