{{-- livewire/front/partials/header.blade.php --}}
<div>
    <!-- ========================= DESKTOP HEADER ========================= -->
    <header dir="{{ app()->getLocale() == 'ar'?'rtl':'ltr' }}" class="fixed top-0 w-full bg-gradient-to-r from-slate-900 via-indigo-900 to-purple-900 z-50 shadow-2xl hidden lg:block">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo Section -->
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="h-14 w-14 rounded-full bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600 p-0.5">
                            <div class="h-full w-full rounded-full bg-slate-900 flex items-center justify-center">
                                <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute -top-1 -right-1 h-4 w-4 bg-green-400 rounded-full border-2 border-slate-900 animate-pulse"></div>
                    </div>
                    <div>
                        <h1 class="font-black text-white text-xl tracking-tight">   
                            {{ full_setting('site_name')?localize(full_setting('site_name')):translate_inc('smart_supply_market')  }}
                        </h1>
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-pulse"></div>
                            <p class="text-xs text-cyan-300 font-semibold">{{ full_setting('sub_site_name')?localize(full_setting('sub_site_name')):translate_inc('shop_from_best_suppliers')  }}</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex items-center gap-2 bg-white/10 backdrop-blur-lg rounded-full px-6 py-2 border border-white/20">
                    <a   wire:navigate  href="/#home"  class="px-4 py-2 text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm">{{ translate_inc('home') }}</a>
                    <a wire:navigate  href="/#features" class="px-4 py-2 text-white/80 hover:text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm">{{ translate_inc('features') }}</a>
                    <a wire:navigate  href="/#pricing" class="px-4 py-2 text-white/80 hover:text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm">{{ translate_inc('pricing') }}</a>
                    <a wire:navigate  href="/#faq" class="px-4 py-2 text-white/80 hover:text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm">{{ translate_inc('faq') }}</a>
                    <a wire:navigate  href="/#testimonials" class="px-4 py-2 text-white/80 hover:text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm">{{ translate_inc('testimonials') }}</a>
                    
                    <!-- Language Switcher -->
                    <div class="relative group">
                        <button class="px-4 py-2 text-white/80 hover:text-white hover:bg-white/20 rounded-full font-bold transition-all text-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                            <span>{{ translate_inc('language') }}</span>
                        </button>
                        <div class="absolute top-full right-0 mt-2 w-48 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 overflow-hidden">
                            <a wire:navigate href="/my-lang/ar" class="flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-all">
                                <span class="text-2xl">🇸🇦</span>
                                <span class="font-semibold text-gray-700">{{ translate_inc('arabic') }}</span>
                            </a>
                            <a wire:navigate href="/my-lang/en" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition-all">
                                <span class="text-2xl">🇺🇸</span>
                                <span class="font-semibold text-gray-700">{{ translate_inc('english') }}</span>
                            </a>
                        </div>
                    </div>
                </nav>

                <!-- Auth Buttons / User Info -->
                <div class="flex items-center gap-3">
                    @auth
                        <!-- Authenticated User -->
                        <div class="flex items-center gap-3 px-4 py-2 bg-white/10 backdrop-blur-lg border border-white/30 rounded-full">
                            <a href="/customer/dashboard" wire:navigate>
                                <div class="flex items-center gap-2">
                                    <div class="h-8 w-8 rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white font-bold text-sm">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <span class="text-white font-bold text-sm">{{ auth()->user()->name }}</span>
                                </div>
                            </a>

                            <button wire:click="logout" class="px-4 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-red-300 hover:text-red-200 rounded-full font-bold text-xs transition-all">
                                {{ translate_inc('logout') }}
                            </button>
                        </div>
                    @else
                        <!-- Guest User -->
                        <div class="flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-lg border border-white/20 rounded-full">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-white/60 font-medium text-sm">{{ translate_inc('guest') }}</span>
                        </div>
                        <button wire:click="openLoginModal" class="flex items-center gap-2 px-6 py-2.5 bg-white/10 backdrop-blur-lg border border-white/30 text-white font-bold rounded-full hover:bg-white/20 transition-all group">
                            <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>{{ translate_inc('login') }}</span>
                        </button>
                        <button wire:click="openRegisterModal" class="relative px-6 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold rounded-full shadow-lg shadow-cyan-500/50 hover:shadow-xl hover:shadow-cyan-500/70 transition-all group overflow-hidden">
                            <span class="relative z-10 flex items-center gap-2">
                                <svg class="w-4 h-4 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>{{ translate_inc('join_now') }}</span>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- ========================= MOBILE HEADER ========================= -->
    <header class="fixed top-0 w-full bg-white z-50 shadow-sm lg:hidden border-b border-gray-100">
        <div class="px-3 py-2">
            <div class="flex items-center justify-between">
                
                <!-- Compact Logo -->
                <div class="flex items-center gap-1.5">
                    <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="font-black text-gray-900 text-sm">{{ translate_inc('smart_supply') }}</span>
                </div>

                <!-- Compact Auth Buttons / User Info -->
                <div class="flex items-center gap-1.5">
                    <!-- Language Switcher (Mobile) -->
                    <div class="relative group">
                        <button class="p-1.5 bg-gray-50 rounded-md border border-gray-200">
                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                        </button>
                        <div class="absolute top-full right-0 mt-1 w-40 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 overflow-hidden z-50">
                            <a wire:navigate href="/my-lang/ar" class="flex items-center gap-2 px-3 py-2 hover:bg-indigo-50 transition-all">
                                <span class="text-xl">🇸🇦</span>
                                <span class="font-semibold text-gray-700 text-xs">{{ translate_inc('arabic') }}</span>
                            </a>
                            <a wire:navigate href="/my-lang/en" class="flex items-center gap-2 px-3 py-2 hover:bg-blue-50 transition-all">
                                <span class="text-xl">🇺🇸</span>
                                <span class="font-semibold text-gray-700 text-xs">{{ translate_inc('english') }}</span>
                            </a>
                        </div>
                    </div>

                    @auth
                        <!-- Authenticated User (Mobile) -->
                        <a  href="/customer/dashboard" wire:navigate class="flex items-center gap-1.5 px-2 py-1 bg-gray-50 rounded-md border border-gray-200">
                            <div class="h-6 w-6 rounded-full bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xs">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="text-gray-700 font-bold text-xs max-w-[80px] truncate">{{ auth()->user()->name }}</span>
                        </a>
                        <button wire:click="logout" class="px-2 py-1 bg-red-50 text-red-600 font-bold rounded-md text-[11px] border border-red-200">
                            {{ translate_inc('logout') }}
                        </button>
                    @else
                        <!-- Guest User (Mobile) -->
                        <button wire:click="openLoginModal" class="px-2.5 py-1 bg-gray-50 text-gray-700 font-bold rounded-md text-[11px] border border-gray-200">
                            {{ translate_inc('login') }}
                        </button>
                        <button wire:click="openRegisterModal" class="px-2.5 py-1 bg-indigo-600 text-white font-bold rounded-md text-[11px]">
                            {{ translate_inc('register') }}
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- ========================= LOGIN MODAL ========================= -->
    @if($showLoginModal)
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-0 sm:p-4 animate-fadeIn" wire:click="closeModals">
        <div wire:click.stop class="bg-white rounded-t-3xl sm:rounded-3xl w-full sm:max-w-md shadow-2xl relative overflow-hidden animate-slideUp sm:animate-scaleIn">
            
            <!-- Close Button -->
            <button wire:click="closeModals" type="button" class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Scrollable Content -->
            <div class="max-h-[90vh] sm:max-h-[85vh] overflow-y-auto custom-scrollbar">
                <div class="p-6 sm:p-8 lg:p-10">
                    
                    <!-- Mobile Drag Indicator -->
                    <div class="sm:hidden w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

                    <!-- Modal Header -->
                    <div class="text-center mb-8">
                        <div class="relative inline-block mb-4">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl sm:rounded-3xl flex items-center justify-center shadow-xl transform hover:scale-105 transition-transform">
                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-4 border-white"></div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ translate_inc('login_title') }}</h3>
                        <p class="text-gray-500 text-sm sm:text-base">{{ translate_inc('welcome_back') }}</p>
                    </div>

                    <!-- Login Form -->
                    <form wire:submit.prevent="login" class="space-y-5">
                        
                        <!-- Email Input -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">{{ translate_inc('email') }}</label>
                            <div class="relative">
                                <input type="email" 
                                       wire:model="email"
                                       class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                       placeholder="example@email.com"
                                       required>
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Password Input -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">{{ translate_inc('password') }}</label>
                            <div class="relative">
                                <input type="password" 
                                       wire:model="password"
                                       class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                       placeholder="••••••••"
                                       required>
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Remember & Forgot Password -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" wire:model="remember" class="w-4 h-4 sm:w-5 sm:h-5 rounded-lg border-2 border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-200 transition-all">
                                <span class="text-gray-600 group-hover:text-gray-900 transition-colors">{{ translate_inc('remember_me') }}</span>
                            </label>
                            <a href="#" class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">{{ translate_inc('forgot_password') }}</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full px-6 py-3.5 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:scale-[1.02] active:scale-[0.98] text-base sm:text-lg relative overflow-hidden group">
                            <span class="relative z-10">{{ translate_inc('login_submit') }}</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-6 sm:my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t-2 border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500 font-medium">{{ translate_inc('or') }}</span>
                        </div>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm sm:text-base">
                            {{ translate_inc('no_account') }}
                            <button wire:click="openRegisterModal" 
                                    type="button"
                                    class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">
                                {{ translate_inc('create_new_account') }}
                            </button>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ========================= REGISTER MODAL ========================= -->
    @if($showRegisterModal)
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-0 sm:p-4 animate-fadeIn" wire:click="closeModals">
        <div wire:click.stop class="bg-white rounded-t-3xl sm:rounded-3xl w-full sm:max-w-lg shadow-2xl relative overflow-hidden animate-slideUp sm:animate-scaleIn">
            
            <!-- Close Button -->
            <button wire:click="closeModals" type="button" class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Scrollable Content -->
            <div class="max-h-[92vh] sm:max-h-[85vh] overflow-y-auto custom-scrollbar">
                <div class="p-6 sm:p-8 lg:p-10">
                    
                    <!-- Mobile Drag Indicator -->
                    <div class="sm:hidden w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

                    <!-- Modal Header -->
                    <div class="text-center mb-6 sm:mb-8">
                        <div class="relative inline-block mb-4">
                            <div class="h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl sm:rounded-3xl flex items-center justify-center shadow-xl transform hover:scale-105 transition-transform">
                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-blue-500 rounded-full border-4 border-white flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ translate_inc('create_account') }}</h3>
                        <p class="text-gray-500 text-sm sm:text-base">{{ translate_inc('join_platform') }}</p>
                    </div>

                    <!-- Account Type Tabs -->
                    <div class="flex gap-2 mb-6 sm:mb-8 p-1 bg-gray-100 rounded-xl sm:rounded-2xl">
                        <button wire:click="setAccountType('client')" 
                                type="button"
                                class="flex-1 py-3 sm:py-3.5 font-bold text-sm sm:text-base rounded-lg sm:rounded-xl transition-all {{ $accountType === 'client' ? 'bg-white text-indigo-600 shadow-md' : 'text-gray-600 hover:text-gray-900' }}">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ translate_inc('client') }}
                            </span>
                        </button>
                        <button wire:click="setAccountType('seller')" 
                                type="button"
                                class="flex-1 py-3 sm:py-3.5 font-bold text-sm sm:text-base rounded-lg sm:rounded-xl transition-all {{ $accountType === 'seller' ? 'bg-white text-indigo-600 shadow-md' : 'text-gray-600 hover:text-gray-900' }}">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                {{ translate_inc('supplier') }}
                            </span>
                        </button>
                    </div>

                    <!-- Register Form -->
                    <form wire:submit.prevent="register" class="space-y-4 sm:space-y-5">
                        
                        <!-- Full Name -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('full_name') }}</label>
                            <input type="text" 
                                   wire:model="name"
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="{{ translate_inc('enter_full_name') }}"
                                   required>
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('email') }}</label>
                            <input type="email" 
                                   wire:model="registerEmail"
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="example@email.com"
                                   required>
                            @error('registerEmail') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('phone_number') }}</label>
                            <input type="tel" 
                                   wire:model="phone"
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="+20 123 456 7890"
                                   required>
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('password') }}</label>
                            <input type="password" 
                                   wire:model="registerPassword"
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="••••••••"
                                   required>
                            @error('registerPassword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Seller-Specific Fields -->
                        @if($accountType === 'seller')
                        <div class="space-y-4 sm:space-y-5 p-4 sm:p-5 bg-indigo-50 rounded-xl sm:rounded-2xl border-2 border-indigo-100">
                            
                            <!-- Seller Badge -->
                            <div class="flex items-center gap-2 text-indigo-700 mb-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                </svg>
                                <span class="font-bold text-sm">{{ translate_inc('supplier_information') }}</span>
                            </div>
                            
                            <!-- Company Name -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('company_store_name') }}</label>
                                <input type="text" 
                                       wire:model="companyName"
                                       class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-white" 
                                       placeholder="{{ translate_inc('company_name') }}"
                                       required>
                                @error('companyName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- Documents Upload -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('required_documents') }}</label>
                                <div class="relative">
                                    <input type="file" 
                                           wire:model="documents"
                                           class="w-full px-4 py-3 sm:py-3.5 border-2 border-dashed border-gray-300 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-xs sm:text-sm bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200"
                                           accept=".pdf,.jpg,.jpeg,.png"
                                           required>
                                </div>
                                <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ translate_inc('id_or_commercial_register') }}
                                </p>
                                @error('documents') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif

                        <!-- Terms & Conditions -->
                        <label class="flex items-start gap-3 cursor-pointer group p-3 sm:p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <input type="checkbox" 
                                   wire:model="agreeTerms"
                                   class="w-4 h-4 sm:w-5 sm:h-5 mt-0.5 rounded-lg border-2 border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-200 transition-all"
                                   required>
                            <span class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                {{ translate_inc('agree_to') }} 
                                <a href="#" class="text-indigo-600 font-bold hover:underline">{{ translate_inc('terms_of_service') }}</a> 
                                {{ translate_inc('and') }}
                                <a href="#" class="text-indigo-600 font-bold hover:underline">{{ translate_inc('privacy_policy') }}</a>
                            </span>
                        </label>
                        @error('agreeTerms') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full px-6 py-3.5 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:scale-[1.02] active:scale-[0.98] text-base sm:text-lg relative overflow-hidden group">
                            <span class="relative z-10">{{ translate_inc('create_account_submit') }}</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-6 sm:my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t-2 border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500 font-medium">{{ translate_inc('or') }}</span>
                        </div>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm sm:text-base">
                            {{ translate_inc('already_have_account') }}
                            <button wire:click="openLoginModal" 
                                    type="button"
                                    class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">
                                {{ translate_inc('login_submit') }}
                            </button>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ========================= STYLES ========================= -->
    <style>
        /* Fade In Animation */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Slide Up Animation (Mobile) */
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }

        /* Scale In Animation (Desktop) */
        @keyframes scaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Apply Animations */
        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out;
        }

        .animate-slideUp {
            animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .animate-scaleIn {
            animation: scaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c7d2fe;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a5b4fc;
        }

        /* Firefox Scrollbar */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #c7d2fe #f1f1f1;
        }
    </style>
</div>