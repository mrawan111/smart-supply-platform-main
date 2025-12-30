<div class="min-h-screen bg-gray-50">
    <main class="px-4 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Welcome Banner -->
            <div class="mb-8 bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 rounded-2xl shadow-xl p-8 text-white">
                <h2 class="text-3xl font-black mb-2">{{ translate_inc('welcome_user') }} {{ $user->name }}! 👋</h2>
                <p class="text-lg opacity-90">{{ translate_inc('search_products') }}</p>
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

            <!-- Search Section -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <div class="flex items-center gap-4 mb-6">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-2xl font-black text-gray-900">{{ translate_inc('search_products') }}</h3>
                </div>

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

                <!-- Live Suggestions with Best Discount Indicator -->
                @if($searchQuery && count($suggestions) > 0)
                <div class="mt-4 bg-gray-50 rounded-xl p-4 max-h-96 overflow-y-auto">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-3">{{ translate_inc('suggestions') }} ({{ count($suggestions) }})</p>
                    <div class="space-y-2">
                        @foreach($suggestions as $suggestion)
                        <div class="w-full flex items-center gap-4 p-3 bg-white hover:bg-purple-50 rounded-xl transition-all border border-gray-100 relative">
                            
                            <!-- Best Discount Badge -->
                            @if($suggestion->has_discount && $suggestion->discount_percentage > 50)
                            <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-black px-3 py-1 rounded-full shadow-lg animate-pulse">
                                🔥 {{ translate_inc('best_deal') }}!
                            </div>
                            @endif

                            <!-- Product Image -->
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                @if($suggestion->product_image)
                                <img src="{{ url_storage($suggestion->product_image) }}" alt="{{ localize($suggestion->product_name) }}" class="w-12 h-12 object-contain">
                                @else
                                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                @endif
                            </div>

                            <!-- Product Info -->
                            <div class="flex-1 min-w-0">
                                <a href="/customer/products/{{ $suggestion->unique_row_id }}" wire:navigate class="font-bold text-gray-900 truncate block">
                                    {{ localize($suggestion->product_name) }}
                                </a>
                                <p class="text-sm text-gray-500">
 {{ localize($suggestion->organization_name ?? '') }} ( {{ $suggestion->organization_number ?? ''}})
    ({{ localize($suggestion->branch_name ?? '') }})                                    </p>
                                <p class="text-sm text-gray-500"></p>
                            </div>

                            <!-- Price & Discount -->
                            <div class="text-right flex-shrink-0">
                                @if($suggestion->has_discount && $suggestion->discount > 0)
                                <div class="text-sm text-gray-400 line-through">{{ number_format($suggestion->product_price, 0) }} {{ translate_inc('currency') }}</div>
                                <div class="text-lg font-black text-red-600">{{ number_format($suggestion->product_price - $suggestion->discount, 0) }} {{ translate_inc('currency') }}</div>
                                <span class="inline-block px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-full">-{{ number_format($suggestion->discount_percentage, 0) }}%</span>
                                @else
                                <div class="text-lg font-black text-purple-600">{{ number_format($suggestion->product_price, 0) }} {{ translate_inc('currency') }}</div>
                                @endif
                            </div>

                            <!-- Add to Order Button -->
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

            <!-- Search Results with Comparison -->
            @if($searchPerformed && $searchQuery)
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-black text-gray-900">
                        {{ translate_inc('search_results') }} 
                        <span class="text-purple-600">({{ $resultsCount }})</span>
                    </h3>

                    <!-- Toggle Comparison View -->
                    <button wire:click="toggleComparison" 
                            class="px-4 py-2 {{ $showComparison ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg font-bold transition-all">
                        {{ $showComparison ? '📊 ' . translate_inc('hide_comparison') : '📊 ' . translate_inc('show_comparison') }}
                    </button>
                </div>

                @if(count($searchResults) > 0)
                <!-- Results Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="px-4 py-3 text-left text-sm font-black text-gray-700 uppercase">{{ translate_inc('product') }}</th>
                                <th class="px-4 py-3 text-left text-sm font-black text-gray-700 uppercase">{{ translate_inc('supplier') }}</th>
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
                            @endphp
                            <tr class="hover:bg-purple-50 transition-all {{ $isBestDiscount ? 'bg-green-50' : '' }}">
                                <!-- Product Image & Name -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            @if($product->product_image)
                                            <img src="{{ url_storage($product->product_image) }}" alt="{{ localize($product->product_name) }}" class="w-12 h-12 object-contain">
                                            @else
                                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ localize($product->product_name) }}</div>
                                            <div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
                                            @if($isBestDiscount || $isBestPrice)
                                            <span class="inline-block mt-1 px-2 py-0.5 bg-yellow-400 text-yellow-900 text-xs font-black rounded-full">
                                                ⭐ {{ translate_inc('best_offer') }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Supplier -->
                                <td class="px-4 py-4">
                                    <div class="font-bold text-gray-900">{{ localize($product->organization_name) }} ({{ $product->organization_number }})</div>
                                    @if($product->branch_name)
                                    <div class="text-xs text-gray-500">{{ localize($product->branch_name )}}</div>
                                    @endif
                                </td>

                                <!-- Original Price -->
                                <td class="px-4 py-4 text-right">
                                    <div class="text-lg font-black {{ $product->has_discount ? 'text-gray-400 line-through' : 'text-purple-600' }}">
                                        {{ number_format($product->product_price, 0) }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ translate_inc('currency') }}</div>
                                </td>

                                <!-- Discount -->
                                <td class="px-4 py-4 text-right">
                                    @if($product->has_discount && $product->discount > 0)
                                    <span class="inline-block px-3 py-1 {{ $isBestDiscount ? 'bg-green-500' : 'bg-red-500' }} text-white text-sm font-bold rounded-full">
                                        -{{ number_format($product->discount_percentage, 0) }}%
                                    </span>
                                    <div class="text-sm text-red-600 font-bold mt-1">
                                        {{ number_format($product->discount, 0) }} {{ translate_inc('currency') }}
                                    </div>
                                    @else
                                    <span class="text-gray-400 text-sm">0%</span>
                                    {{-- {{ translate_inc('no_discount') }} --}}
                                    @endif
                                </td>

                                <!-- Final Price -->
                                <td class="px-4 py-4 text-right">
                                    <div class="text-2xl font-black {{ $isBestPrice ? 'text-green-600' : 'text-purple-600' }}">
                                        {{ number_format($result['final_price'], 0) }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ translate_inc('currency') }}</div>
                                </td>

                                <!-- Actions -->
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="addToOrder({{ $product->product_id }}, 1)"
                                                class="px-4 py-2 bg-green-500 text-white rounded-lg font-bold hover:bg-green-600 transition-all">
                                            🛒 {{ translate_inc('add') }}
                                        </button>
                                        <a wire:navigate href="{{ route('customer.products.show', $product->unique_row_id) }}" 
                                           class="px-4 py-2 bg-purple-600 text-white rounded-lg font-bold hover:bg-purple-700 transition-all">
                                            👁️ {{ translate_inc('view') }}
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