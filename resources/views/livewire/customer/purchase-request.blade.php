<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <div class="px-4 lg:px-8 py-6 max-w-7xl mx-auto">
        <!-- Flash Messages -->
        @if (session()->has('message'))
        <div class="mb-6 max-w-3xl mx-auto">
            <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100">
                {{ session('message') }}
            </div>
        </div>
        @endif
        
        @if (session()->has('error'))
        <div class="mb-6 max-w-3xl mx-auto">
            <div class="bg-red-500/20 border border-red-500 rounded-lg p-4 text-red-100">
                {{ session('error') }}
            </div>
        </div>
        @endif

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                {{ translate_inc('create_purchase_request') }}
            </h1>
            <p class="text-blue-200 text-lg">
                {{ translate_inc('choose_how_to_start_purchase') }}
            </p>
        </div>

        <!-- Step Indicator -->
        @if($stap > 1)
        <div class="mb-8">
            <div class="flex items-center justify-center space-x-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white font-bold">
                        ✓
                    </div>
                    <span class="ml-2 text-white font-medium">{{ translate_inc('option_selected') }}</span>
                </div>
                <div class="w-16 h-1 bg-blue-400"></div>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                        2
                    </div>
                    <span class="ml-2 text-white font-medium">
                        @if($option === 'supplier')
                            {{ translate_inc('select_products') }}
                        @else
                            {{ translate_inc('review_and_submit') }}
                        @endif
                    </span>
                </div>
            </div>
        </div>
        @endif

        <!-- Option Selection (Step 1) -->
        @if($stap === 1)
        
        <div class="grid md:grid-cols-4 gap-8  mx-auto">
            <!-- Option 1: Select Supplier First wire:click="selectOption('supplier')"-->
            <a    wire:navigate  href="/customer/purchase-request/supplier"
                 class="group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border-2 border-white/20 hover:border-blue-400 hover:bg-white/20 h-full">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center transform group-hover:rotate-12 transition-transform">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">
                            {{ translate_inc('select_supplier_first') }}
                        </h3>
                        <p class="text-blue-200 mb-6">
                            {{ translate_inc('choose_preferred_supplier_then_browse') }}
                        </p>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm">
                            <span class="w-2 h-2 bg-blue-400 rounded-full"></span>
                            <span>{{ translate_inc('step') }} 1: {{ translate_inc('choose_supplier') }}</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm mt-2">
                            <span class="w-2 h-2 bg-blue-400 rounded-full"></span>
                            <span>{{ translate_inc('step') }} 2: {{ translate_inc('select_products') }}</span>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Option 2: Select Products Directly wire:click="selectOption('products')" -->
            <a   wire:navigate  href="/customer/purchase-request/products"
                 class="group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border-2 border-white/20 hover:border-pink-400 hover:bg-white/20 h-full">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-pink-400 to-purple-600 rounded-full flex items-center justify-center transform group-hover:rotate-12 transition-transform">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">
                            {{ translate_inc('select_products_directly') }}
                        </h3>
                        <p class="text-blue-200 mb-6">
                            {{ translate_inc('browse_all_available_products') }}
                        </p>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span>
                            <span>{{ translate_inc('direct_product_selection') }}</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm mt-2">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span>
                            <span>{{ translate_inc('faster_checkout') }}</span>
                        </div>
                    </div>
                </div>
            </a>
               <!-- Option 3: Previous Requests -->
            <a  wire:navigate  href="/customer/purchase-request/previous"
                 class="group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border-2 border-white/20 hover:border-green-400 hover:bg-white/20 h-full">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full flex items-center justify-center transform group-hover:rotate-12 transition-transform">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">
                            {{ translate_inc('previous_requests') }}
                        </h3>
                        <p class="text-blue-200 mb-6">
                            {{ translate_inc('reorder_from_previous_requests') }}
                        </p>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm">
                            <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                            <span>{{ translate_inc('quick_reorder') }}</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-blue-300 text-sm mt-2">
                            <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                            <span>{{ translate_inc('save_time') }}</span>
                        </div>
                    </div>
                </div>
            </a>
            {{-- 4 --}}
        <a wire:navigate href="/customer/automation-request"
   class="group cursor-pointer transform transition-all duration-300 hover:scale-105">
    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border-2 border-white/20 hover:border-black-400 hover:bg-white/20 h-full transition-all duration-300">
        <div class="text-center">
            <!-- Icon Container -->
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-black-400 to-emerald-600 rounded-full flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </div>

            <!-- Title -->
            <h3 class="text-2xl font-bold text-white mb-4">
                {{ translate_inc('automation_requests') }}
            </h3>

            <!-- Description -->
            <p class="text-blue-200 mb-6 leading-relaxed">
                {{ translate_inc('reorder_from_automation_requests') }}
            </p>

            <!-- Status Badge -->
            <div class="inline-flex items-center space-x-2 px-4 py-2 bg-white/10 rounded-full">
                <span class="w-2 h-2 bg-black-400 rounded-full animate-pulse"></span>
                <span class="text-blue-300 text-sm font-medium">
                    {{ translate_inc('make_online_product_tosellonline') }}
                </span>
            </div>
        </div>
    </div>
</a>
            
        </div>

        <!-- Info Box -->
        <div class="mt-12 max-w-3xl mx-auto">
            <div class="bg-white/5 backdrop-blur-lg rounded-xl p-6 border border-white/10">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-2">{{ translate_inc('need_help_choosing') }}</h4>
                        <p class="text-blue-200 text-sm leading-relaxed">
                            <strong>{{ translate_inc('select_supplier_first') }}:</strong> {{ translate_inc('best_when_preferred_supplier') }}<br>
                            <strong>{{ translate_inc('select_products_directly') }}:</strong> {{ translate_inc('best_when_know_what_need') }} <br>
                            <strong>{{ translate_inc('previous_requests') }}:</strong> {{ translate_inc('best_when_reorder_same_items') }} <br>
                            <strong>{{ translate_inc('automation_requests') }}:</strong> {{ translate_inc('make_online_product_tosellonline') }}

                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
 
    </div>
</div>