<div>
    <div class="min-h-screen bg-gray-50" x-data="{ showLocationModal: false }">
    <main class="px-4 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Welcome Banner -->
            <div class="mb-8 bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 rounded-2xl shadow-xl p-8 text-white">
                <h2 class="text-3xl font-black mb-2">{{ translate_inc('welcome_user') }} {{ $user->name }}! 👋</h2>
                <p class="text-lg opacity-90">{{ translate_inc('search_products') }}</p>
                
                <!-- Location Status -->
                @if($userLatitude && $userLongitude)
                <div class="mt-4 flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>📍 {{ translate_inc('location_enabled') }}</span>
                </div>
                @endif
            </div>

            <!-- Order Cart Summary (Fixed Top Right) -->
             @if(count($selectedProducts) > 0)
            <div class="fixed top-20 right-4 z-50 w-80 bg-white rounded-2xl shadow-2xl border-2 border-purple-500">
                <div class="p-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-t-2xl">
                    <div class="flex items-center justify-between">
                        <h3 class="font-black text-lg">🛒 {{ translate_inc('order_cart') }}</h3>
                        <span class="bg-white text-purple-600 px-3 py-1 rounded-full font-bold text-sm">
                            {{ count($selectedProducts) }}
                        </span>
                    </div>
                </div>

                <div class="max-h-96 overflow-y-auto p-4 space-y-3">
                    @foreach($selectedProducts as $productId => $item)
                    <div class="border-2 border-gray-200 rounded-xl p-3 hover:border-purple-400 transition-all">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-sm text-gray-900 truncate">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-500">SKU: {{ $item['sku'] }}</p>
                            </div>
                            <button wire:click="removeFromOrder({{ $productId }})" 
                                    class="text-red-500 hover:bg-red-50 p-1 rounded">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs mb-2">
                            <div>
                                <span class="text-gray-500">{{ translate_inc('price') }}:</span>
                                <span class="font-bold text-purple-600">{{ number_format($item['offer_price'], 0) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ translate_inc('qty') }}:</span>
                                <input type="number" 
                                       wire:change="updateOffer({{ $productId }}, 'quantity', $event.target.value)"
                                       value="{{ $item['quantity'] }}"
                                       min="1" 
                                       max="{{ $item['stock_available'] }}"
                                       class="w-16 px-1 py-0.5 border rounded text-center font-bold">
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="text-xs text-gray-500">{{ translate_inc('total') }}:</span>
                            <span class="font-black text-purple-600">
                                {{ number_format($item['offer_price'] * $item['quantity'], 0) }} {{ translate_inc('currency') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 rounded-b-2xl border-t-2 border-gray-200">
                    <div class="mb-3 space-y-1">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ translate_inc('subtotal') }}:</span>
                            <span class="font-bold">{{ number_format($totalOrderValue, 0) }} {{ translate_inc('currency') }}</span>
                        </div>
                        @if($totalSavings > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>{{ translate_inc('savings') }}:</span>
                            <span class="font-bold">-{{ number_format($totalSavings, 0) }} {{ translate_inc('currency') }}</span>
                        </div>
                        @endif
                    </div>

                    <button wire:click="submitOrder" 
                            class="w-full py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-black hover:shadow-xl transition-all">
                        💳 {{ translate_inc('submit_order') }}
                    </button>
                </div>
            </div>
            @endif

            <!-- Search Section with Advanced Filters -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <div class="flex items-center justify-between gap-4 mb-6">
                    <div class="flex items-center gap-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-2xl font-black text-gray-900">{{ translate_inc('search_products') }}</h3>
                    </div>
                    
                    <button wire:click="toggleAdvancedFilters" 
                            class="px-4 py-2 {{ $showAdvancedFilters ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg font-bold transition-all">
                        🔧 {{ translate_inc('filters') }}
                    </button>
                </div>

                <!-- Advanced Filters Panel -->
                @if($showAdvancedFilters)
                <div class="mb-6 p-6 bg-gray-50 rounded-xl border-2 border-purple-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        <!-- Institutional Work Filter -->
                        @if(count($userInstitutionalWorks) > 0)
                        <div class="col-span-full">
                            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg border-2 border-blue-200">
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ translate_inc('my_institutional_works') }}</p>
                                        <p class="text-sm text-gray-600">{{ count($userInstitutionalWorks) }} {{ translate_inc('works_available') }}</p>
                                    </div>
                                </div>
                                {{-- <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model.live="filterByInstitutionalWorks" class="sr-only peer">
                                    <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                                </label> --}}
                            </div>
                        </div>

                        <!-- Select Specific Institutional Work -->
                        @if($filterByInstitutionalWorks)
                        {{-- <div class="col-span-full">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                {{ translate_inc('select_institutional_work') }}
                            </label>
                            <select wire:model.live="selectedInstitutionalWork" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-600">
                                <option value="">{{ translate_inc('all_works') }}</option>
                                @foreach($userInstitutionalWorks as $work)
                                <option value="{{ $work->id }}">{{ $work->title }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        @endif
                        @endif

                        <!-- Location-Based Search -->
                        <div class="col-span-full">
                            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border-2 border-green-200">
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ translate_inc('search_by_location') }}</p>
                                        <p class="text-sm text-gray-600">{{ translate_inc('find_nearest_suppliers') }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model.live="searchByLocation" class="sr-only peer">
                                    <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>

                        @if($searchByLocation)
                        <!-- Set Location Button -->
                        @if(!$userLatitude || !$userLongitude)
                        <div class="col-span-full">
                            <button @click="getLocation()" class="w-full py-3 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700">
                                📍 {{ translate_inc('enable_location') }}
                            </button>
                        </div>
                        @endif

                        <!-- Max Distance Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                🚗 {{ translate_inc('max_distance') }}
                            </label>
                            <select wire:model.live="maxDistance" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="">{{ translate_inc('any_distance') }}</option>
                                <option value="5">5 km</option>
                                <option value="10">10 km</option>
                                <option value="20">20 km</option>
                                <option value="50">50 km</option>
                                <option value="100">100 km</option>
                            </select>
                        </div>
                        @endif

                        <!-- Day of Week Filter (for coverage) -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                📅 
                            </label>
                            <select wire:model.live="selectedDayOfWeek" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="">{{ translate_inc('any_day') }}</option>
                                <option value="1">{{ translate_inc('saturday') }}</option>
                                <option value="2">{{ translate_inc('sunday') }}</option>
                                <option value="3">{{ translate_inc('monday') }}</option>
                                <option value="4">{{ translate_inc('tuesday') }}</option>
                                <option value="5">{{ translate_inc('wednesday') }}</option>
                                <option value="6">{{ translate_inc('thursday') }}</option>
                                <option value="7">{{ translate_inc('friday') }}</option>
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                📦 {{ translate_inc('category') }}
                            </label>
                            <select wire:model.live="selectedCategory" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="">{{ translate_inc('all_categories') }}</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                🏷️ {{ translate_inc('brand') }}
                            </label>
                            <select wire:model.live="selectedBrand" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="">{{ translate_inc('all_brands') }}</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ localize($brand->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                💰 {{ translate_inc('price_range') }}
                            </label>
                            <select wire:model.live="priceRange" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="">{{ translate_inc('all_prices') }}</option>
                                <option value="0-100">0 - 100</option>
                                <option value="100-500">100 - 500</option>
                                <option value="500-1000">500 - 1,000</option>
                                <option value="1000-5000">1,000 - 5,000</option>
                                <option value="5000+">5,000+</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                ⚡ {{ translate_inc('sort_by') }}
                            </label>
                            <select wire:model.live="sortBy" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-600">
                                <option value="best_discount">{{ translate_inc('best_discount') }}</option>
                                <option value="price_low">{{ translate_inc('price_low_to_high') }}</option>
                                <option value="price_high">{{ translate_inc('price_high_to_low') }}</option>
                                @if($searchByLocation)
                                <option value="distance">{{ translate_inc('nearest_first') }}</option>
                                @endif
                            </select>
                        </div>

                        <!-- Quick Filters -->
                        <div class="col-span-full flex flex-wrap gap-3">
                            <label class="flex items-center gap-2 px-4 py-2 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-purple-600 transition-all">
                                <input type="checkbox" wire:model.live="inStockOnly" class="w-5 h-5 text-purple-600">
                                <span class="font-bold text-gray-700">✅ {{ translate_inc('in_stock_only') }}</span>
                            </label>
                            
                            <label class="flex items-center gap-2 px-4 py-2 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-purple-600 transition-all">
                                <input type="checkbox" wire:model.live="onSaleOnly" class="w-5 h-5 text-purple-600">
                                <span class="font-bold text-gray-700">🔥 {{ translate_inc('on_sale_only') }}</span>
                            </label>
                            
                            <label class="flex items-center gap-2 px-4 py-2 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-purple-600 transition-all">
                                <input type="checkbox" wire:model.live="newArrivalsOnly" class="w-5 h-5 text-purple-600">
                                <span class="font-bold text-gray-700">✨ {{ translate_inc('new_arrivals') }}</span>
                            </label>
                        </div>

                        <!-- Reset Filters -->
                        <div class="col-span-full">
                            <button wire:click="resetFilters" class="w-full py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300">
                                🔄 {{ translate_inc('reset_filters') }}
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Search Input -->
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="searchQuery"
                        placeholder="{{ translate_inc('search_by_name') }}"
                        class="w-full pl-14 pr-32 py-4 text-lg border-2 border-gray-200 rounded-xl focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all"
                    >
                    <div class="absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    
                    @if($searchQuery)
                    <button 
                        wire:click="clearSearch"
                        class="absolute right-4 top-1/2 -translate-y-1/2 p-2 hover:bg-gray-100 rounded-lg transition-all">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    @endif
                </div>

                <!-- Live Suggestions with Distance -->
                @if($searchQuery && count($suggestions) > 0)
                <div class="mt-4 bg-gray-50 rounded-xl p-4 max-h-96 overflow-y-auto">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-3">{{ translate_inc('suggestions') }} ({{ count($suggestions) }})</p>
                    <div class="space-y-2">
                        @foreach($suggestions as $suggestion)
                        <div class="w-full flex items-center gap-4 p-3 bg-white hover:bg-purple-50 rounded-xl transition-all border border-gray-100 relative">
                            
                            @if($suggestion->has_discount && $suggestion->discount_percentage > 50)
                            <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-black px-3 py-1 rounded-full shadow-lg animate-pulse">
                                🔥 {{ translate_inc('best_deal') }}!
                            </div>
                            @endif

                            <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                @if($suggestion->product_image)
                                <img src="{{ url_storage($suggestion->product_image) }}" alt="{{ localize($suggestion->product_name) }}" class="w-12 h-12 object-contain">
                                @else
                                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="/customer/products/{{ $suggestion->unique_row_id }}" wire:navigate class="font-bold text-gray-900 truncate block">
                                    {{ localize($suggestion->product_name) }}
                                </a>
                                <p class="text-sm text-gray-500">
                                    {{ localize($suggestion->organization_name ?? '') }} ({{ $suggestion->organization_number ?? ''}})
                                </p>
                                @if(isset($suggestion->distance_km))
                                <p class="text-xs text-green-600 font-bold">
                                    📍 {{ number_format($suggestion->distance_km, 1) }} km {{ translate_inc('away') }}
                                </p>
                                @endif
                            </div>

                            <div class="text-right flex-shrink-0">
                                @if($suggestion->has_discount && $suggestion->discount > 0)
                                <div class="text-sm text-gray-400 line-through">{{ number_format($suggestion->product_price, 0) }}</div>
                                <div class="text-lg font-black text-red-600">{{ number_format($suggestion->product_price - $suggestion->discount, 0) }}</div>
                                <span class="inline-block px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-full">-{{ number_format($suggestion->discount_percentage, 0) }}%</span>
                                @else
                                <div class="text-lg font-black text-purple-600">{{ number_format($suggestion->product_price, 0) }}</div>
                                @endif
                            </div>

                            <button wire:click="addToOrder({{ $suggestion->product_id }}, 1)"
                                    class="flex-shrink-0 px-4 py-2 bg-green-500 text-white rounded-lg font-bold hover:bg-green-600 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Search Button -->
                <div class="mt-4">
                    <button wire:click="performSearch" 
                            class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-black hover:shadow-xl transition-all">
                        🔍 {{ translate_inc('search') }}
                    </button>
                </div>
            </div>

            <!-- Search Results with Distance & Coverage Info -->
            @if($searchPerformed && $searchQuery)
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-black text-gray-900">
                        {{ translate_inc('search_results') }} 
                        <span class="text-purple-600">({{ $resultsCount }})</span>
                    </h3>

                    <button wire:click="toggleComparison" 
                            class="px-4 py-2 {{ $showComparison ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg font-bold transition-all">
                        {{ $showComparison ? '📊 ' . translate_inc('hide_comparison') : '📊 ' . translate_inc('show_comparison') }}
                    </button>
                </div>

                @if(count($searchResults) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="px-4 py-3 text-left text-sm font-black text-gray-700 uppercase">{{ translate_inc('product') }}</th>
                                <th class="px-4 py-3 text-left text-sm font-black text-gray-700 uppercase">{{ translate_inc('supplier') }}</th>
                                @if($searchByLocation)
                                <th class="px-4 py-3 text-center text-sm font-black text-gray-700 uppercase">📍 {{ translate_inc('distance') }}</th>
                                @endif
                                <th class="px-4 py-3 text-right text-sm font-black text-gray-700 uppercase">{{ translate_inc('price') }}</th>
                                <th class="px-4 py-3 text-right text-sm font-black text-gray-700 uppercase">{{ translate_inc('discount') }}</th>
                                <th class="px-4 py-3 text-right text-sm font-black text-gray-700 uppercase">{{ translate_inc('final_price') }}</th>
                                <th class="px-4 py-3 text-center text-sm font-black text-gray-700 uppercase">{{ translate_inc('action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($searchResults as $result)
                            @php
                                $product = $result['product'];
                                $isBestDiscount = $result['is_best_discount'];
                                $isBestPrice = $result['is_best_price'];
                                $isClosest = $result['is_closest'] ?? false;
                            @endphp
                            <tr class="hover:bg-purple-50 transition-all {{ $isBestDiscount || $isClosest ? 'bg-green-50' : '' }}">
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            @if($product->product_image)
                                            <img src="{{ url_storage($product->product_image) }}" alt="{{ localize($product->product_name) }}" class="w-12 h-12 object-contain">
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ localize($product->product_name) }}</div>
                                            <div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
                                            @if($isBestDiscount || $isBestPrice || $isClosest)
                                            <div class="flex gap-1 mt-1">
                                                @if($isBestDiscount)
                                                <span class="inline-block px-2 py-0.5 bg-yellow-400 text-yellow-900 text-xs font-black rounded-full">
                                                    ⭐ {{ translate_inc('best_discount') }}
                                                </span>
                                                @endif
                                                @if($isClosest)
                                                <span class="inline-block px-2 py-0.5 bg-green-400 text-green-900 text-xs font-black rounded-full">
                                                    📍 {{ translate_inc('closest') }}
                                                </span>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <div class="font-bold text-gray-900">{{ localize($product->organization_name) }}</div>
                                    @if($product->branch_name)
                                    <div class="text-xs text-gray-500">{{ localize($product->branch_name )}}</div>
                                    @endif
                                </td>

                                @if($searchByLocation)
                                <td class="px-4 py-4 text-center">
                                    @if(isset($result['distance_km']))
                                    <div class="font-black text-green-600">
                                        {{ number_format($result['distance_km'], 1) }} km
                                    </div>
                                    @else
                                    <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                @endif

                                <td class="px-4 py-4 text-right">
                                    <div class="text-lg font-black {{ $product->has_discount ? 'text-gray-400 line-through' : 'text-purple-600' }}">
                                        {{ number_format($product->product_price, 0) }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-right">
                                    @if($product->has_discount && $product->discount > 0)
                                    <span class="inline-block px-3 py-1 {{ $isBestDiscount ? 'bg-green-500' : 'bg-red-500' }} text-white text-sm font-bold rounded-full">
                                        -{{ number_format($product->discount_percentage, 0) }}%
                                    </span>
                                    @else
                                    <span class="text-gray-400 text-sm">0%</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-right">
                                    <div class="text-2xl font-black {{ $isBestPrice ? 'text-green-600' : 'text-purple-600' }}">
                                        {{ number_format($result['final_price'], 0) }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="addToOrder({{ $product->product_id }}, 1)"
                                                class="px-4 py-2 bg-green-500 text-white rounded-lg font-bold hover:bg-green-600 transition-all">
                                            🛒
                                        </button>
                                        <a wire:navigate href="{{ route('customer.products.show', $product->unique_row_id) }}" 
                                           class="px-4 py-2 bg-purple-600 text-white rounded-lg font-bold hover:bg-purple-700 transition-all">
                                            👁️
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @else
                <!-- No Results -->
                <div class="text-center py-12">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h4 class="text-xl font-bold text-gray-600 mb-2">{{ translate_inc('no_results_found') }}</h4>
                    <p class="text-gray-500">{{ translate_inc('try_different_search') }}</p>
                </div>
                @endif
            </div>
            @endif

        </div>
    </main>
</div>

<!-- Alpine.js Location Script -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('locationHandler', () => ({
        init() {
            this.checkStoredLocation();
        },

        checkStoredLocation() {
            const lat = localStorage.getItem('user_latitude');
            const lng = localStorage.getItem('user_longitude');
            
            if (lat && lng) {
                @this.call('setUserLocation', parseFloat(lat), parseFloat(lng));
            }
        },

        getLocation() {
            if (!navigator.geolocation) {
                alert('{{ translate_inc("geolocation_not_supported") }}');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    localStorage.setItem('user_latitude', lat);
                    localStorage.setItem('user_longitude', lng);
                    
                    @this.call('setUserLocation', lat, lng);
                    
                    window.location.reload();
                },
                (error) => {
                    let message = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = '{{ translate_inc("location_permission_denied") }}';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = '{{ translate_inc("location_unavailable") }}';
                            break;
                        case error.TIMEOUT:
                            message = '{{ translate_inc("location_timeout") }}';
                            break;
                        default:
                            message = '{{ translate_inc("location_error") }}';
                    }
                    alert(message);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }
    }));
});
</script>
</div>