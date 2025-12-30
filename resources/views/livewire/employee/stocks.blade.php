<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header with Statistics -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('stock_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_inventory_stock') }}</p>
            </div>
            <div class="text-6xl">📊</div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('total_products') }}</p>
                        <p class="text-3xl font-bold text-white">{{ $statistics['total_products'] }}</p>
                    </div>
                    <div class="text-4xl">📦</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('low_stock') }}</p>
                        <p class="text-3xl font-bold text-yellow-300">{{ $statistics['low_stock_count'] }}</p>
                    </div>
                    <div class="text-4xl">⚠️</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('out_of_stock') }}</p>
                        <p class="text-3xl font-bold text-red-300">{{ $statistics['out_of_stock_count'] }}</p>
                    </div>
                    <div class="text-4xl">🚫</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('total_value') }}</p>
                        <p class="text-3xl font-bold text-green-300">{{ number_format($statistics['total_value'], 2) }}</p>
                    </div>
                    <div class="text-4xl">💰</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-6 gap-4 mb-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_product') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Warehouse Filter -->
            <div>
                <select wire:model.live="filter_warehouse" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_warehouses') }}</option>
                    @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}">{{ localize($warehouse->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Product Filter -->
            <div>
                <select wire:model.live="filter_product" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_products') }}</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ localize($product->product_name ?? '') }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Export Button -->
            <div>
                <button wire:click="exportStocks" 
                    class="w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ translate_inc('export') }}
                </button>
            </div>

            <!-- Add Button -->
            <div>
                <button wire:click="openStockModal" 
                    class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_stock') }}
                </button>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="flex flex-wrap gap-3">
            <label class="flex items-center bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2 cursor-pointer hover:bg-slate-700/70 transition">
                <input type="checkbox" wire:model.live="filter_low_stock" class="mr-2">
                <span class="text-sm">⚠️ {{ translate_inc('low_stock_only') }}</span>
            </label>
            <label class="flex items-center bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2 cursor-pointer hover:bg-slate-700/70 transition">
                <input type="checkbox" wire:model.live="filter_out_of_stock" class="mr-2">
                <span class="text-sm">🚫 {{ translate_inc('out_of_stock_only') }}</span>
            </label>
            <label class="flex items-center bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-2 cursor-pointer hover:bg-slate-700/70 transition">
                <input type="checkbox" wire:model.live="filter_negotiable" class="mr-2">
                <span class="text-sm">💰 {{ translate_inc('negotiable_only') }}</span>
            </label>
            <button wire:click="resetFilters" 
                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 border border-red-500/50 rounded-xl px-4 py-2 text-sm transition">
                🔄 {{ translate_inc('reset_filters') }}
            </button>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4">
                {{ session('message') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mt-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Bulk Actions Bar -->
    @if(count($selectedStocks) > 0)
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl p-4 mb-6 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-white font-bold text-lg">
                    ✓ {{ count($selectedStocks) }} {{ translate_inc('items_selected') }}
                </div>
                <div class="flex flex-wrap gap-3">
                    <button wire:click="toggleNegotiationForSelected(1)" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ translate_inc('enable_negotiation') }}
                    </button>
                    <button wire:click="toggleNegotiationForSelected(0)" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ translate_inc('disable_negotiation') }}
                    </button>
                    <button wire:click="openBulkMovementModal" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                        </svg>
                        {{ translate_inc('bulk_movement') }}
                    </button>
                    <button wire:click="openBulkTransferModal" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        {{ translate_inc('bulk_transfer') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Select All Bar -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-4 mb-4 shadow-xl">
        <label class="flex items-center text-white cursor-pointer">
            <input type="checkbox" wire:model.live="selectAll" class="w-5 h-5 mr-3 rounded text-purple-500 focus:ring-purple-500">
            <span class="font-semibold">{{ translate_inc('select_all') }} ({{ $stocks->total() }} {{ translate_inc('items') }})</span>
        </label>
    </div>

    <!-- Stock List -->
    <div class="space-y-4">
        @forelse($stocks as $stock)
            @php
                $isLowStock = $stock->quantity <= $stock->min_threshold && $stock->quantity > 0;
                $isOutOfStock = $stock->quantity == 0;
                $productName = $stock->product ? (is_string($stock->product->product_name) ? json_decode($stock->product->product_name, true) : $stock->product->product_name) : null;
                $warehouseName = $stock->warehouse ? $stock->warehouse->name : '';
                $childName = $stock->productChildern ? (is_string($stock->productChildern->name) ? json_decode($stock->productChildern->name, true) : $stock->productChildern->name) : null;
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 
                {{ $isOutOfStock ? 'border-2 border-red-500' : ($isLowStock ? 'border-2 border-yellow-500' : '') }}">
                <div class="flex items-center gap-4">
                    <!-- Checkbox -->
                    <div class="flex-shrink-0">
                        <input type="checkbox" wire:model.live="selectedStocks" value="{{ $stock->id }}" 
                            class="w-6 h-6 rounded text-purple-500 focus:ring-purple-500">
                    </div>

                    <!-- Product Image -->
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 bg-slate-700 rounded-xl flex items-center justify-center text-4xl">
                            📦
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="text-2xl font-bold text-white">{{ $productName ? localize($productName) : '-' }}</h3>
                                @if($childName)
                                    <p class="text-purple-400 font-medium">↳ {{ localize($childName) }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <p class="text-slate-400 text-sm mb-3">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                {{ localize($warehouseName) }}
                            </span>
                            @if($stock->product)
                                <span class="ml-4 inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    SKU: {{ $stock->product->parent_sku ?? '' }}
                                </span>
                            @endif
                            @if($stock->productChildern && $stock->productChildern->sku)
                                <span class="ml-4 inline-flex items-center gap-1 text-purple-400">
                                    Variant SKU: {{ $stock->productChildern->sku }}
                                </span>
                            @endif
                        </p>
                        
                        <!-- Stock Status -->
                        <div class="flex items-center gap-4 flex-wrap">
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400 text-sm">{{ translate_inc('quantity') }}:</span>
                                <span class="text-3xl font-bold {{ $isOutOfStock ? 'text-red-400' : ($isLowStock ? 'text-yellow-400' : 'text-green-400') }}">
                                    {{ $stock->quantity }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400 text-sm">{{ translate_inc('min_threshold') }}:</span>
                                <span class="text-lg text-blue-400">{{ $stock->min_threshold }}</span>
                            </div>
                            
                            @if($isOutOfStock)
                                <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium animate-pulse">
                                    🚫 {{ translate_inc('out_of_stock') }}
                                </span>
                            @elseif($isLowStock)
                                <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-sm font-medium animate-pulse">
                                    ⚠️ {{ translate_inc('low_stock') }}
                                </span>
                            @else
                                <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">
                                    ✓ {{ translate_inc('in_stock') }}
                                </span>
                            @endif
                            
                            @if($stock->negotiation)
                                <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm font-medium">
                                    💰 {{ translate_inc('negotiable') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-2 flex-shrink-0">
                        <!-- Transfer Button -->
                        <button wire:click="openTransferModal({{ $stock->id }})" 
                            class="bg-orange-500/20 hover:bg-orange-500/30 text-orange-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            {{ translate_inc('transfer') }}
                        </button>

                        <!-- Negotiation Toggle -->
                        <button wire:click="toggleNegotiation({{ $stock->id }})" 
                            class="px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap {{ $stock->negotiation ? 'bg-green-500/20 hover:bg-green-500/30 text-green-300' : 'bg-slate-700/50 hover:bg-slate-600/50 text-slate-300' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $stock->negotiation ? translate_inc('negotiable') : translate_inc('not_negotiable') }}
                        </button>

                        <div class="flex gap-2">
                            <button wire:click="openMovementModal({{ $stock->id }})" 
                                class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                                </svg>
                                {{ translate_inc('movement') }}
                            </button>
                            <button wire:click="editStock({{ $stock->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ translate_inc('edit') }}
                            </button>
                            <button wire:click="deleteStock({{ $stock->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_stock') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                {{ translate_inc('delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📊</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_stock_records') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $stocks->links() }}
        </div>
    </div>

    <!-- Stock Modal -->
    @if($showStockModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_stock') : translate_inc('add_new_stock') }}
                    </h3>
                    <button wire:click="closeStockModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'updateStock' : 'storeStock' }}">
                    <!-- Product Variant -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_variant') }} *</label>
                        <select wire:model="product_childern_id" {{ $isEdit ? 'disabled' : '' }}
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($products as $product)
                                 
                                        <option value="{{ $product->id }}">
                                            {{ localize($product->name ?? '') }} 
                                        </option>
                                  
                            @endforeach
                        </select>
                        @error('product_childern_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Warehouse -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('warehouse') }} *</label>
                        <select wire:model="warehouse_id" {{ $isEdit ? 'disabled' : '' }}
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ localize($warehouse->name) }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- Quantity -->
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('quantity') }} *</label>
                            <input wire:model="quantity" type="number" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('quantity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Min Threshold -->
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('min_threshold') }} *</label>
                            <input wire:model="min_threshold" type="number" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('min_threshold') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Negotiation Toggle -->
                    <div class="mb-6">
                        <label class="flex items-center text-white cursor-pointer bg-slate-700/50 border border-slate-600 rounded-xl px-4 py-3">
                            <input type="checkbox" wire:model="negotiation" value="1" 
                                class="w-5 h-5 mr-3 rounded text-green-500 focus:ring-green-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-semibold">{{ translate_inc('allow_negotiation') }}</span>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeStockModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Movement Modal -->
    @if($showMovementModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('stock_movement') }}</h3>
                    <button wire:click="closeMovementModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeMovement">
                    <!-- Movement Type -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('movement_type') }} *</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $movement_type === 'in' ? 'border-green-500 bg-green-500/20' : '' }}">
                                <input type="radio" wire:model="movement_type" value="in" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">📥</div>
                                    <span class="text-white font-semibold">{{ translate_inc('in') }}</span>
                                </div>
                            </label>
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $movement_type === 'out' ? 'border-red-500 bg-red-500/20' : '' }}">
                                <input type="radio" wire:model="movement_type" value="out" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">📤</div>
                                    <span class="text-white font-semibold">{{ translate_inc('out') }}</span>
                                </div>
                            </label>
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $movement_type === 'adjustment' ? 'border-blue-500 bg-blue-500/20' : '' }}">
                                <input type="radio" wire:model="movement_type" value="adjustment" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">⚖️</div>
                                    <span class="text-white font-semibold">{{ translate_inc('adjustment') }}</span>
                                </div>
                            </label>
                        </div>
                        @error('movement_type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('quantity') }} *</label>
                        <input wire:model="movement_quantity" type="number" min="1"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('movement_quantity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Reference -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('reference') }}</label>
                        <input wire:model="movement_reference" type="text" maxlength="100"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('movement_reference') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('notes') }}</label>
                        <textarea wire:model="movement_notes" rows="3" maxlength="500"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('movement_notes') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('save_movement') }}
                        </button>
                        <button type="button" wire:click="closeMovementModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Transfer Modal -->
    @if($showTransferModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('transfer_stock') }}</h3>
                    <button wire:click="closeTransferModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeTransfer">
                    <!-- From Warehouse (Read-only) -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('from_warehouse') }}</label>
                        <select disabled
                            class="w-full bg-slate-700/30 text-gray-400 border border-slate-600 rounded-xl px-4 py-3 cursor-not-allowed">
                            @foreach($warehouses as $warehouse)
                                @if($warehouse->id == $transfer_from_warehouse_id)
                                    <option selected>{{ localize($warehouse->name) }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <!-- To Warehouse -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('to_warehouse') }} *</label>
                        <select wire:model="transfer_to_warehouse_id"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($warehouses as $warehouse)
                                @if($warehouse->id != $transfer_from_warehouse_id)
                                    <option value="{{ $warehouse->id }}">{{ localize($warehouse->name) }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('transfer_to_warehouse_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('quantity') }} *</label>
                        <input wire:model="transfer_quantity" type="number" min="1"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('transfer_quantity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Reference -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('reference') }}</label>
                        <input wire:model="transfer_reference" type="text" maxlength="100"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('transfer_reference') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('notes') }}</label>
                        <textarea wire:model="transfer_notes" rows="3" maxlength="500"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('transfer_notes') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('transfer') }}
                        </button>
                        <button type="button" wire:click="closeTransferModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Bulk Movement Modal -->
    @if($showBulkMovementModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('bulk_stock_movement') }}</h3>
                    <button wire:click="closeBulkMovementModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="processBulkMovement">
                    <div class="bg-blue-500/10 border border-blue-500/50 rounded-xl p-4 mb-4">
                        <p class="text-blue-300">
                            ℹ️ {{ translate_inc('bulk_movement_info', ['count' => count($selectedStocks)]) }}
                        </p>
                    </div>

                    <!-- Movement Type -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('movement_type') }} *</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $bulkMovementType === 'in' ? 'border-green-500 bg-green-500/20' : '' }}">
                                <input type="radio" wire:model="bulkMovementType" value="in" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">📥</div>
                                    <span class="text-white font-semibold">{{ translate_inc('in') }}</span>
                                </div>
                            </label>
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $bulkMovementType === 'out' ? 'border-red-500 bg-red-500/20' : '' }}">
                                <input type="radio" wire:model="bulkMovementType" value="out" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">📤</div>
                                    <span class="text-white font-semibold">{{ translate_inc('out') }}</span>
                                </div>
                            </label>
                            <label class="flex items-center justify-center bg-slate-700/50 border-2 border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition {{ $bulkMovementType === 'adjustment' ? 'border-blue-500 bg-blue-500/20' : '' }}">
                                <input type="radio" wire:model="bulkMovementType" value="adjustment" class="sr-only">
                                <div class="text-center">
                                    <div class="text-2xl mb-1">⚖️</div>
                                    <span class="text-white font-semibold">{{ translate_inc('adjustment') }}</span>
                                </div>
                            </label>
                        </div>
                        @error('bulkMovementType') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('quantity_per_item') }} *</label>
                        <input wire:model="bulkMovementQuantity" type="number" min="1"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('bulkMovementQuantity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('process_movement') }}
                        </button>
                        <button type="button" wire:click="closeBulkMovementModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Bulk Transfer Modal -->
    @if($showBulkTransferModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('bulk_stock_transfer') }}</h3>
                    <button wire:click="closeBulkTransferModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="processBulkTransfer">
                    <div class="bg-orange-500/10 border border-orange-500/50 rounded-xl p-4 mb-4">
                        <p class="text-orange-300">
                            ℹ️ {{ translate_inc('bulk_transfer_info', ['count' => count($selectedStocks)]) }}
                        </p>
                    </div>

                    <!-- Destination Warehouse -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('destination_warehouse') }} *</label>
                        <select wire:model="bulkTransferWarehouseId"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ localize($warehouse->name) }}</option>
                            @endforeach
                        </select>
                        @error('bulkTransferWarehouseId') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('quantity_per_item') }} *</label>
                        <input wire:model="bulkTransferQuantity" type="number" min="1"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('bulkTransferQuantity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('process_transfer') }}
                        </button>
                        <button type="button" wire:click="closeBulkTransferModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>