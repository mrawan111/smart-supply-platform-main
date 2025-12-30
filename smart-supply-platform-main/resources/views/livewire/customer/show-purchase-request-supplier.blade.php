<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
        <div class="max-w-7xl mx-auto">
            
            {{-- Flash Messages --}}
            @if (session()->has('message'))
            <div class="mb-6">
                <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100">
                    {{ session('message') }}
                </div>
            </div>
            @endif
            
            @if (session()->has('error'))
            <div class="mb-6">
                <div class="bg-red-500/20 border border-red-500 rounded-lg p-4 text-red-100">
                    {{ session('error') }}
                </div>
            </div>
            @endif

            @if (session()->has('success'))
            <div class="mb-6">
                <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100">
                    {{ session('success') }}
                </div>
            </div>
            @endif

            {{-- Navigation Links --}}
            <nav class="mb-6 bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20">
                <div class="flex flex-wrap gap-3">
                    <a wire:navigate href="{{ route('customer.purchase-request') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📋 {{ translate_inc('purchase-request') }}
                    </a>
                    <a wire:navigate href="{{ route('customer.purchase-request.supplier') }}" 
                       class="px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        🏢 {{ translate_inc('suppliers') }}
                    </a>
                    <a wire:navigate href="{{ route('customer.purchase-request.products') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📦 {{ translate_inc('products') }}
                    </a>
                    <a wire:navigate href="{{ route('customer.purchase-request.previous') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📜 {{ translate_inc('previous_orders') }}
                    </a>
                </div>
            </nav>

            {{-- Back Button --}}
            <div class="mb-6">
                <a wire:navigate href="{{ route('customer.purchase-request.supplier') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    {{ translate_inc('back_to_suppliers') }}
                </a>
            </div>

            {{-- Supplier Header --}}
            <header class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">
                            {{ localize($organization->name) }} ({{ $organization->organization_number }})
                        </h1>
                        @if($organization->description)
                            <p class="text-blue-200">{{ localize($organization->description) }}</p>
                        @endif
                    </div>
                    @if($organization->logo)
                        <img src="{{ asset($organization->logo) }}" 
                             alt="{{ localize($organization->name) }}" 
                             class="w-20 h-20 rounded-lg object-cover border-2 border-white/20">
                    @endif
                </div>

                {{-- Stats Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                    <div class="bg-blue-500/20 rounded-lg p-4 border border-blue-400/30">
                        <div class="text-2xl font-bold text-white">{{ $totalBranches }}</div>
                        <div class="text-blue-200 text-sm">{{ translate_inc('branches') }}</div>
                    </div>
                    <div class="bg-green-500/20 rounded-lg p-4 border border-green-400/30">
                        <div class="text-2xl font-bold text-white">{{ $inStockProducts }}</div>
                        <div class="text-green-200 text-sm">{{ translate_inc('products_in_stock') }}</div>
                    </div>
                    <div class="bg-purple-500/20 rounded-lg p-4 border border-purple-400/30">
                        <div class="text-2xl font-bold text-white">{{ $totalProducts }}</div>
                        <div class="text-purple-200 text-sm">{{ translate_inc('total_products') }}</div>
                    </div>
                </div>
            </header>

            {{-- Enhanced Search and Filters Section --}}
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
                {{-- Search Bar --}}
                <div class="mb-6">
                    <input type="text" 
                           wire:model.live.debounce.500ms="searchTerm"
                           placeholder="{{ translate_inc('search_products') }}..." 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                {{-- Main Filters Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
                    {{-- Branch Filter --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('branch') }}</label>
                        <select wire:model.live="selectedBranchId"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_branches') }}</option>
                            @foreach($organization_branches as $branch)
                                <option value="{{ $branch->id }}">
                                    {{ localize($branch->name) }} ({{ $branch->branche_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category Filter --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('category') }}</label>
                        <select wire:model.live="selectedCategory"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_categories') }}</option>
                            {{-- Categories will be populated dynamically --}}
                        </select>
                    </div>

                    {{-- Brand Filter --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('brand') }}</label>
                        <select wire:model.live="selectedBrand"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_brands') }}</option>
                            {{-- Brands will be populated dynamically --}}
                        </select>
                    </div>

                    {{-- Price Range Filter --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('price_range') }}</label>
                        <select wire:model.live="priceRange"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_prices') }}</option>
                            <option value="0-100">0 - 100</option>
                            <option value="100-500">100 - 500</option>
                            <option value="500-1000">500 - 1,000</option>
                            <option value="1000-5000">1,000 - 5,000</option>
                            <option value="5000+">5,000+</option>
                        </select>
                    </div>

                    {{-- Sort By --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('sort_by') }}</label>
                        <select wire:model.live="sortBy"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="best_discount">{{ translate_inc('best_discount') }}</option>
                            <option value="price_low">{{ translate_inc('price_low_to_high') }}</option>
                            <option value="price_high">{{ translate_inc('price_high_to_low') }}</option>
                            <option value="name">{{ translate_inc('name') }}</option>
                            @if($useLocation)
                                <option value="distance">{{ translate_inc('distance') }}</option>
                            @endif
                        </select>
                    </div>

                    {{-- Day of Week Filter --}}
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('delivery_day') }}</label>
                        <select wire:model.live="selectedDayOfWeek"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_days') }}</option>
                            <option value="1">{{ translate_inc('saturday') }}</option>
                            <option value="2">{{ translate_inc('sunday') }}</option>
                            <option value="3">{{ translate_inc('monday') }}</option>
                            <option value="4">{{ translate_inc('tuesday') }}</option>
                            <option value="5">{{ translate_inc('wednesday') }}</option>
                            <option value="6">{{ translate_inc('thursday') }}</option>
                            <option value="7">{{ translate_inc('friday') }}</option>
                        </select>
                    </div>

                    {{-- Institutional Work Filter --}}
                    @if($userInstitutionalWorks->isNotEmpty())
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">{{ translate_inc('institutional_work') }}</label>
                        <select wire:model.live="selectedInstitutionalWork"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">{{ translate_inc('all_works') }}</option>
                            @foreach($userInstitutionalWorks as $work)
                                <option value="{{ $work->institutional_work_id }}">
                                    {{ localize($work->institutionalWork->title ?? '') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Distance Filter (when location enabled) --}}
                    @if($useLocation)
                    <div>
                        <label class="text-sm text-blue-200 block mb-2">
                            {{ translate_inc('max_distance') }} ({{ $maxDistance }} km)
                        </label>
                        <input type="range" 
                               wire:model.live.debounce.500ms="maxDistance"
                               min="1" 
                               max="200" 
                               step="5"
                               class="w-full h-2 bg-white/20 rounded-lg appearance-none cursor-pointer">
                        <div class="flex justify-between text-xs text-blue-200 mt-1">
                            <span>1km</span>
                            <span>200km</span>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Toggle Filters --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    {{-- In Stock Only --}}
                    <label class="flex items-center space-x-3 bg-white/5 rounded-lg px-4 py-3 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" 
                               wire:model.live="inStockOnly"
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <span class="text-white">{{ translate_inc('in_stock_only') }}</span>
                    </label>

                    {{-- On Sale Only --}}
                    <label class="flex items-center space-x-3 bg-white/5 rounded-lg px-4 py-3 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" 
                               wire:model.live="onSaleOnly"
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <span class="text-white">{{ translate_inc('on_sale_only') }}</span>
                    </label>

                    {{-- New Arrivals Only --}}
                    <label class="flex items-center space-x-3 bg-white/5 rounded-lg px-4 py-3 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" 
                               wire:model.live="newArrivalsOnly"
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <span class="text-white">{{ translate_inc('new_arrivals') }}</span>
                    </label>

                    {{-- Use Location --}}
                    <label class="flex items-center space-x-3 bg-white/5 rounded-lg px-4 py-3 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" 
                               wire:model.live="useLocation"
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <span class="text-white">📍 {{ translate_inc('use_my_location') }}</span>
                    </label>

                    {{-- Filter by Institutional Works --}}
                    @if($userInstitutionalWorks->isNotEmpty())
                    <label class="flex items-center space-x-3 bg-white/5 rounded-lg px-4 py-3 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" 
                               wire:model.live="filterByInstitutionalWorks"
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <span class="text-white">{{ translate_inc('filter_by_my_works') }}</span>
                    </label>
                    @endif
                </div>

                {{-- Active Filters Display & Reset Button --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        @if($searchTerm)
                            <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm flex items-center">
                                {{ translate_inc('search') }}: "{{ $searchTerm }}"
                                <button wire:click="$set('searchTerm', '')" class="ml-2 hover:text-blue-100">✕</button>
                            </span>
                        @endif

                        @if($selectedBranchId)
                            <span class="px-3 py-1 bg-purple-500/20 text-purple-300 rounded-full text-sm flex items-center">
                                {{ translate_inc('branch') }}: {{ $organization_branches->firstWhere('id', $selectedBranchId)?->name }}
                                <button wire:click="$set('selectedBranchId', null)" class="ml-2 hover:text-purple-100">✕</button>
                            </span>
                        @endif

                        @if($priceRange)
                            <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm flex items-center">
                                {{ translate_inc('price') }}: {{ $priceRange }}
                                <button wire:click="$set('priceRange', '')" class="ml-2 hover:text-green-100">✕</button>
                            </span>
                        @endif

                        @if($selectedDayOfWeek)
                            <span class="px-3 py-1 bg-yellow-500/20 text-yellow-300 rounded-full text-sm flex items-center">
                                {{ translate_inc('day') }}: {{ ['', 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'][$selectedDayOfWeek] }}
                                <button wire:click="$set('selectedDayOfWeek', null)" class="ml-2 hover:text-yellow-100">✕</button>
                            </span>
                        @endif

                        @if($onSaleOnly)
                            <span class="px-3 py-1 bg-pink-500/20 text-pink-300 rounded-full text-sm">
                                {{ translate_inc('on_sale') }}
                            </span>
                        @endif

                        @if($newArrivalsOnly)
                            <span class="px-3 py-1 bg-indigo-500/20 text-indigo-300 rounded-full text-sm">
                                {{ translate_inc('new_arrivals') }}
                            </span>
                        @endif

                        @if($useLocation)
                            <span class="px-3 py-1 bg-teal-500/20 text-teal-300 rounded-full text-sm">
                                📍 {{ translate_inc('location_enabled') }} ({{ $maxDistance }}km)
                            </span>
                        @endif
                    </div>

                    <button wire:click="resetFilters"
                            class="px-4 py-2 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-lg transition-colors text-sm font-semibold border border-red-500/30">
                        🔄 {{ translate_inc('reset_filters') }}
                    </button>
                </div>

                {{-- Results Summary --}}
                <div class="mt-4 pt-4 border-t border-white/10">
                    <p class="text-blue-200 text-sm">
                        {{ translate_inc('showing') }} <span class="font-bold text-white">{{ $productsCount }}</span> 
                        {{ translate_inc('products') }}
                        @if($productsCount >= 100)
                            <span class="text-yellow-300">({{ translate_inc('max_limit_reached') }})</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Products List --}}
                <div class="lg:col-span-2">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                        <h2 class="text-2xl font-bold text-white mb-6">
                            {{ translate_inc('products') }}
                            @if($productsCount > 0)
                                <span class="text-lg text-blue-300">({{ $productsCount }})</span>
                            @endif
                        </h2>
                        
                        @forelse($products as $product)
                            @php
                                $uniqueKey = $product->product_id . '_' . $product->branch_id;
                                $finalPrice = $product->has_discount && $product->discount > 0 
                                    ? $product->product_price - $product->discount 
                                    : $product->product_price;
                            @endphp
                            
                            <article wire:key="product-{{ $uniqueKey }}" 
                                     class="bg-white/5 rounded-xl p-4 border border-white/10 hover:border-pink-400 transition-all mb-4">
                                <div class="flex items-start gap-4">
                                    {{-- Product Image --}}
                                    @if($product->product_image)
                                        <img src="{{ asset($product->product_image) }}" 
                                             alt="{{ localize($product->parent_product_name) }}" 
                                             class="w-20 h-20 rounded-lg object-cover flex-shrink-0"
                                             loading="lazy">
                                    @endif
                                    
                                    <div class="flex-1 min-w-0">
                                        {{-- Product Name --}}
                                        <h3 class="text-lg font-bold text-white mb-1 truncate">
                                            {{ localize($product->parent_product_name) }}
                                        </h3>
                                        
                                        {{-- Product Description --}}
                                        @if($product->parent_product_description)
                                            <p class="text-blue-200 text-sm mb-2 line-clamp-2">
                                                {{ localize($product->parent_product_description) }}
                                            </p>
                                        @endif
                                        
                                        {{-- Price and Details --}}
                                        <div class="flex flex-wrap items-center gap-3 text-sm mb-3">
                                            <span class="text-green-400 font-bold">
                                                {{ translate_inc('price') }}: {{ number_format($product->product_price, 2) }}
                                            </span>

                                            @if($product->has_discount && $product->discount > 0)
                                                <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs font-bold">
                                                    -{{ $product->discount_percentage }}%
                                                </span>
                                                <span class="text-blue-400 font-bold">
                                                    {{ translate_inc('realprice') }}: {{ number_format($finalPrice, 2) }}
                                                </span>
                                            @endif
                                            
                                            <span class="text-blue-300">
                                                {{ translate_inc('stock') }}: {{ $product->stock_quantity }}
                                            </span>
                                            
                                            @if(isset($product->distance))
                                                <span class="text-purple-300">
                                                    📍 {{ number_format($product->distance, 1) }} {{ translate_inc('km') }}
                                                </span>
                                            @endif
                                            
                                            @if($product->negotiation == 1)
                                                <span class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded text-xs">
                                                    💬 {{ translate_inc('negotiable') }}
                                                </span>
                                            @endif

                                            @if($product->product_children_created_at >= now()->subDays(30))
                                                <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded text-xs">
                                                    ✨ {{ translate_inc('new') }}
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Branch Info --}}
                                        <div class="text-xs text-blue-200 mb-3">
                                            <span>{{ translate_inc('branch') }}: {{ localize($product->branch_name) }} ({{ $product->branche_number }})</span>
                                        </div>

                                        {{-- Offer Inputs --}}
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ translate_inc('your_price_offer') }}
                                                </label>
                                                <input type="number" 
                                                       wire:model.defer="offerPrices.{{ $uniqueKey }}"
                                                       placeholder="{{ number_format($product->product_price, 2) }}"
                                                       @disabled($product->negotiation == 0)
                                                       step="0.01"
                                                       min="0"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 disabled:opacity-50 disabled:cursor-not-allowed">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ translate_inc('discount_request') }} (%)
                                                </label>
                                                <input type="number" 
                                                       wire:model.defer="offerDiscounts.{{ $uniqueKey }}"
                                                       placeholder="{{ $product->discount_percentage ?? 0 }}"
                                                       @disabled($product->negotiation == 0)
                                                       min="0"
                                                       max="100"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 disabled:opacity-50 disabled:cursor-not-allowed">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ translate_inc('quantity') }}
                                                </label>
                                                <input type="number" 
                                                       wire:model.defer="offerQuantities.{{ $uniqueKey }}"
                                                       placeholder="1"
                                                       min="1"
                                                       max="{{ $product->stock_quantity }}"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Add to Cart Button --}}
                                    <button wire:click="addProductToCart('{{ $uniqueKey }}')" 
                                            wire:loading.attr="disabled"
                                            wire:target="addProductToCart('{{ $uniqueKey }}')"
                                            class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors whitespace-nowrap flex-shrink-0 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span wire:loading.remove wire:target="addProductToCart('{{ $uniqueKey }}')">
                                            {{ translate_inc('add') }}
                                        </span>
                                        <span wire:loading wire:target="addProductToCart('{{ $uniqueKey }}')">
                                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </article>
                        @empty
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 mx-auto text-blue-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <p class="text-blue-200 text-lg mb-2">{{ translate_inc('no_products_found') }}</p>
                                <p class="text-blue-300 text-sm">{{ translate_inc('try_adjusting_filters') }}</p>
                                <button wire:click="resetFilters" 
                                        class="mt-4 px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                                    {{ translate_inc('reset_filters') }}
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Cart Sidebar --}}
                <aside class="lg:col-span-1">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 sticky top-6">
                        <h2 class="text-2xl font-bold text-white mb-6">
                            {{ translate_inc('your_order') }}
                            @if(count($selectedProducts) > 0)
                                <span class="text-lg text-blue-300">({{ count($selectedProducts) }})</span>
                            @endif
                        </h2>
                        
                        @if(count($selectedProducts) > 0)
                            <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                                @foreach($selectedProducts as $productKey => $product)
                                    <article wire:key="cart-{{ $productKey }}" 
                                             class="bg-white/5 rounded-lg p-4 border border-white/10">
                                        <div class="flex items-start justify-between mb-3">
                                            <h3 class="text-white font-bold text-sm flex-1">{{ $product['name'] }}</h3>
                                            <button wire:click="removeProduct('{{ $productKey }}')" 
                                                    wire:loading.attr="disabled"
                                                    wire:target="removeProduct('{{ $productKey }}')"
                                                    class="text-red-400 hover:text-red-300 transition-colors disabled:opacity-50"
                                                    aria-label="{{ translate_inc('remove_product') }}">
                                                ✕
                                            </button>
                                        </div>
                                        
                                        <div class="space-y-2 text-xs mb-3">
                                            {{-- Original Price --}}
                                            <div class="flex justify-between">
                                                <span class="text-blue-200">{{ translate_inc('original_price') }}</span>
                                                <span class="text-white">{{ number_format($product['original_price'], 2) }}</span>
                                            </div>
                                            
                                            {{-- Original Discount --}}
                                            @if($product['original_discount'] > 0)
                                                <div class="flex justify-between">
                                                    <span class="text-green-300">{{ translate_inc('discount') }}</span>
                                                    <span class="text-green-400 font-bold">{{ $product['original_discount'] }}%</span>
                                                </div>
                                            @endif
                                            
                                            {{-- Customer's Offer Price --}}
                                            @if($product['offer_price'])
                                                <div class="flex justify-between bg-yellow-500/10 p-2 rounded">
                                                    <span class="text-yellow-300 font-semibold">{{ translate_inc('your_price_offer') }}</span>
                                                    <span class="text-yellow-400 font-bold">{{ number_format($product['offer_price'], 2) }}</span>
                                                </div>
                                            @endif
                                            
                                            {{-- Customer's Discount Request --}}
                                            @if($product['offer_discount'] > 0)
                                                <div class="flex justify-between bg-purple-500/10 p-2 rounded">
                                                    <span class="text-purple-300 font-semibold">{{ translate_inc('discount_request') }}</span>
                                                    <span class="text-purple-400 font-bold">{{ $product['offer_discount'] }}%</span>
                                                </div>
                                            @endif
                                            
                                            {{-- Quantity --}}
                                            <div class="flex justify-between">
                                                <span class="text-green-200">{{ translate_inc('quantity') }}</span>
                                                <span class="text-green-400 font-bold">{{ $product['quantity'] }}</span>
                                            </div>
                                        </div>
                                        
                                        {{-- Subtotal --}}
                                        <div class="mt-3 pt-3 border-t border-white/10">
                                            @php
                                                $displayPrice = $product['offer_price'] ?? $product['original_price'];
                                                $subtotal = $displayPrice * $product['quantity'];
                                            @endphp
                                            
                                            <div class="flex justify-between text-sm">
                                                <span class="text-blue-200">{{ translate_inc('subtotal') }}</span>
                                                <span class="text-white font-bold">{{ number_format($subtotal, 2) }}</span>
                                            </div>
                                            
                                            @if($product['offer_price'])
                                                <div class="text-xs text-yellow-300 mt-1 text-right">
                                                    ({{ translate_inc('using_your_offer') }})
                                                </div>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            
                            {{-- Total --}}
                            <div class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-lg p-4 mb-6 border border-blue-400/30">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-white text-lg font-bold">{{ translate_inc('total') }}</span>
                                    <span class="text-2xl font-bold text-white">
                                        {{ number_format($this->cartTotal, 2) }}
                                    </span>
                                </div>
                                
                                @if($totalSavings > 0)
                                    <div class="flex justify-between items-center text-sm pt-2 border-t border-white/10">
                                        <span class="text-green-300">{{ translate_inc('total_savings') }}</span>
                                        <span class="text-green-400 font-bold">{{ number_format($totalSavings, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- Submit Button --}}
                            <button wire:click="submitOrder" 
                                    wire:loading.attr="disabled"
                                    wire:target="submitOrder"
                                    class="w-full py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold rounded-lg transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                                <span wire:loading.remove wire:target="submitOrder">
                                    {{ translate_inc('submit_order') }}
                                </span>
                                <span wire:loading wire:target="submitOrder" class="flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ translate_inc('processing') }}...
                                </span>
                            </button>
                        @else
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 mx-auto text-blue-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <p class="text-blue-200">{{ translate_inc('cart_is_empty') }}</p>
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('requestLocation', () => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            @this.setUserLocation(
                                position.coords.latitude,
                                position.coords.longitude
                            );
                        },
                        (error) => {
                            console.error('Error getting location:', error);
                            alert('{{ translate_inc("unable_to_get_location") }}');
                            @this.set('useLocation', false);
                        }
                    );
                } else {
                    alert('{{ translate_inc("geolocation_not_supported") }}');
                    @this.set('useLocation', false);
                }
            });
        });
    </script>
    @endpush
</div>