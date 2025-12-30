<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('available_products') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('select_products_to_add') }}</p>
            </div>
            <div class="text-6xl">🛒</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-4">
            <!-- Search -->
            <div>
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_product') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Category Filter -->
            <div>
                <select wire:model.live="selectedCategory" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Brand Filter -->
            <div>
                <select wire:model.live="selectedBrand" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_brands') }}</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ localize($brand->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Show Available Only -->
            <div class="flex items-center">
                <label class="flex items-center gap-2 text-white cursor-pointer">
                    <input wire:model.live="showAvailableOnly" type="checkbox" 
                        class="w-5 h-5 rounded bg-slate-700 border-slate-600 text-purple-500 focus:ring-purple-500">
                    <span>{{ translate_inc('show_available_only') }}</span>
                </label>
            </div>
        </div>

        <!-- Bulk Actions -->
        @if(count($selectedProducts) > 0)
            <div class="flex items-center justify-between bg-purple-500/20 border border-purple-500 rounded-xl p-4">
                <div class="flex items-center gap-4">
                    <span class="text-purple-300 font-bold">
                        {{ count($selectedProducts) }} {{ translate_inc('products_selected') }}
                    </span>
                    <button wire:click="deselectAll" 
                        class="text-purple-300 hover:text-white transition">
                        {{ translate_inc('deselect_all') }}
                    </button>
                </div>
                <button wire:click="openBulkAddModal" 
                    class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white px-6 py-2 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_selected_products') }}
                </button>
            </div>
        @else
            <div class="text-center">
                <button wire:click="selectAll" 
                    class="text-purple-300 hover:text-white transition">
                    {{ translate_inc('select_all_on_page') }}
                </button>
            </div>
        @endif
    </div>

    <!-- Messages -->
    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-6">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Products List -->
    <div class="space-y-4">
        @forelse($availableProducts as $product)
            @php
                $name = is_string($product->name) ? json_decode($product->name, true) : $product->name;
                $inInventory = $this->isProductInInventory($product->id);
                $isSelected = in_array($product->id, $selectedProducts);
            @endphp
            
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-300 {{ $inInventory ? 'opacity-50' : '' }} {{ $isSelected ? 'ring-2 ring-purple-500' : '' }}">
                <div class="flex flex-col md:flex-row items-stretch">
                    <!-- Product Image -->
                    <div class="relative w-full md:w-48 h-48 bg-slate-700 flex-shrink-0">
                        @if($product->image)
                            <img src="{{ url_storage($product->image) }}" alt="{{ localize($name) }}" 
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl">
                                📦
                            </div>
                        @endif
                        
                        <!-- Selection Checkbox -->
                        @if(!$inInventory)
                            <div class="absolute top-3 left-3">
                                <input type="checkbox" 
                                    wire:click="toggleProduct({{ $product->id }})"
                                    {{ $isSelected ? 'checked' : '' }}
                                    class="w-6 h-6 rounded bg-slate-800/80 border-slate-600 text-purple-500 focus:ring-purple-500 cursor-pointer">
                            </div>
                        @endif

                        <!-- Status Badge -->
                        @if($inInventory)
                            <div class="absolute top-3 right-3 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                {{ translate_inc('in_inventory') }}
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="flex-1 p-6 flex flex-col md:flex-row items-start justify-between gap-4">
                        <!-- Left Section: Product Details -->
                        <div class="flex-1 min-w-0">
                            <h3 class="text-2xl font-bold text-white mb-2">
                                {{ localize($name) ?? translate_inc('not_specified') }}
                            </h3>
                            
                            @if($product->sku)
                                <p class="text-slate-400 text-sm mb-3">
                                    <span class="font-semibold">SKU:</span> {{ $product->sku }}
                                </p>
                            @endif

                            <!-- Category & Brand -->
                            <div class="flex flex-wrap gap-2 mb-3">
                                @if($product->category)
                                    <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-lg text-sm">
                                        📁 {{ localize($product->category->name) }}
                                    </span>
                                @endif
                                @if($product->brand)
                                    <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-lg text-sm">
                                        🏷️ {{ localize($product->brand->name) }}
                                    </span>
                                @endif
                            </div>

                            <!-- Description (if available) -->
                            @if(isset($product->description))
                                <p class="text-slate-300 text-sm line-clamp-2">
                                    {{ localize($product->description) }}
                                </p>
                            @endif
                        </div>

                        <!-- Right Section: Price and Action -->
                        <div class="flex flex-col items-end justify-between gap-4 min-w-[200px]">
                            <!-- Price -->
                            <div class="text-right">
                                <div class="text-3xl font-bold text-purple-400">
                                    {{ number_format($product->price, 2) }}
                                </div>
                                <div class="text-slate-400 text-sm">
                                    {{ translate_inc('currency') }}
                                    @if($product->unit)
                                        / {{ $product->unit }}
                                    @endif
                                </div>
                            </div>

                            <!-- Action Button -->
                            @if(!$inInventory)
                                <button wire:click="openAddModal({{ $product->id }})" 
                                    class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center gap-2 shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    {{ translate_inc('add_to_inventory') }}
                                </button>
                            @else
                                <div class="w-full bg-green-500/20 text-green-300 font-bold py-3 px-6 rounded-xl text-center border border-green-500">
                                    ✓ {{ translate_inc('already_added') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📦</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_products_found') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $availableProducts->links() }}
    </div>

    <!-- Add Single Product Modal - MULTI-WAREHOUSE -->
    @if($showAddModal && $selectedProduct)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ translate_inc('add_product_to_inventory') }}
                    </h3>
                    <button wire:click="closeAddModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Original Product Info -->
                <div class="bg-slate-700/50 rounded-xl p-4 mb-6">
                    <h4 class="text-white font-bold mb-2">{{ translate_inc('original_product') }}</h4>
                    <div class="flex gap-4">
                        @if($selectedProduct->image)
                            <img src="{{ url_storage($selectedProduct->image) }}" alt="{{ localize($selectedProduct->name) }}" 
                                class="w-20 h-20 object-cover rounded-lg">
                        @endif
                        <div>
                            <p class="text-white">{{ localize($selectedProduct->name) }}</p>
                            <p class="text-purple-400 font-bold">{{ number_format($selectedProduct->price, 2) }} {{ translate_inc('currency') }}</p>
                            <p class="text-slate-400 text-sm">SKU: {{ $selectedProduct->sku }}</p>
                        </div>
                    </div>
                </div>

                <form wire:submit.prevent="addProductToInventory">
                    <!-- Custom Names -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('custom_name_ar') }}</label>
                            <input wire:model="customName_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('leave_empty_for_original') }}">
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('custom_name_en') }}</label>
                            <input wire:model="customName_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('leave_empty_for_original') }}">
                        </div>
                    </div>

                    <!-- Price & Discount -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('your_price') }} *</label>
                            <input wire:model="customPrice" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('customPrice') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('discount') }}</label>
                            <input wire:model="discount" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- SKU & Unit -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('custom_sku') }}</label>
                            <input wire:model="customSku" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('leave_empty_for_original') }}">
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('unit') }}</label>
                            <input wire:model="customUnit" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('leave_empty_for_original') }}">
                        </div>
                    </div>

                    <!-- Warehouse Selection - MULTIPLE SELECTION -->
                    <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/10 border border-blue-500/30 rounded-xl p-6 mb-6">
                        <h4 class="text-white font-bold mb-4 text-xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                            </svg>
                            {{ translate_inc('select_warehouses') }} *
                        </h4>
                        
                        @error('selectedWarehouses') 
                            <div class="text-red-400 text-sm mb-3">{{ $message }}</div>
                        @enderror

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($warehouses as $warehouse)
                                @php
                                    $isSelected = in_array($warehouse->id, $selectedWarehouses);
                                @endphp
                                
                                <div class="bg-slate-700/50 rounded-xl p-4 border-2 {{ $isSelected ? 'border-purple-500' : 'border-slate-600' }} transition cursor-pointer"
                                     wire:click="toggleWarehouse({{ $warehouse->id }})">
                                    <div class="flex items-start gap-3">
                                        <input type="checkbox" 
                                            {{ $isSelected ? 'checked' : '' }}
                                            class="w-5 h-5 rounded mt-1 bg-slate-800 border-slate-600 text-purple-500 focus:ring-purple-500 cursor-pointer">
                                        
                                        <div class="flex-1">
                                            <h5 class="text-white font-bold mb-1">{{ localize($warehouse->name) }}</h5>
                                            
                                            @if($isSelected)
                                                <div class="mt-3 space-y-2" onclick="event.stopPropagation()">
                                                    <div>
                                                        <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('quantity') }}</label>
                                                        <input wire:model="warehouseStocks.{{ $warehouse->id }}.quantity" 
                                                            type="number" min="0"
                                                            class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('min_threshold') }}</label>
                                                            <input wire:model="warehouseStocks.{{ $warehouse->id }}.min_threshold" 
                                                                type="number" min="0"
                                                                class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('negotiation') }} ({{ translate_inc('1_yes') .' / '. translate_inc('0_no')}})</label>
                                                            <input wire:model="warehouseStocks.{{ $warehouse->id }}.negotiation" 
                                                                type="number" min="0" max="1"
                                                                class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(count($selectedWarehouses) > 0)
                            <div class="mt-4 text-center text-green-300">
                                ✓ {{ count($selectedWarehouses) }} مخزن محدد
                            </div>
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                        <select wire:model="status" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="active">{{ translate_inc('active') }}</option>
                            <option value="inactive">{{ translate_inc('inactive') }}</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('add_to_inventory') }}
                        </button>
                        <button type="button" wire:click="closeAddModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Bulk Add Modal - MULTI-WAREHOUSE -->
    @if($showBulkAddModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ translate_inc('bulk_add_products') }}
                    </h3>
                    <button wire:click="closeBulkAddModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-blue-500/20 border border-blue-500 rounded-xl p-4 mb-6">
                    <p class="text-blue-200">
                        سيتم إضافة {{ count($selectedProducts) }} منتج إلى المخازن المحددة
                    </p>
                </div>

                <form wire:submit.prevent="bulkAddProducts">
                    <!-- Adjustment Type -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('adjustment_type') }}</label>
                        <select wire:model="adjustmentType" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="percentage">{{ translate_inc('percentage') }}</option>
                            <option value="fixed">{{ translate_inc('fixed_amount') }}</option>
                        </select>
                    </div>

                    <!-- Price & Discount Adjustment -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-white mb-2 font-semibold">
                                {{ translate_inc('price_adjustment') }}
                                <span class="text-slate-400 text-sm">({{ $adjustmentType === 'percentage' ? '%' : translate_inc('currency') }})</span>
                            </label>
                            <input wire:model="bulkPriceAdjustment" type="number" step="0.01"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('positive_or_negative') }}">
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">
                                {{ translate_inc('discount_adjustment') }}
                                <span class="text-slate-400 text-sm">({{ $adjustmentType === 'percentage' ? '%' : translate_inc('currency') }})</span>
                            </label>
                            <input wire:model="bulkDiscountAdjustment" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Warehouse Selection - MULTIPLE -->
                    <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/10 border border-blue-500/30 rounded-xl p-6 mb-6">
                        <h4 class="text-white font-bold mb-4 text-xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                            </svg>
                            {{ translate_inc('select_warehouses') }} *
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($warehouses as $warehouse)
                                @php
                                    $isSelected = in_array($warehouse->id, $bulkWarehouses);
                                @endphp
                                
                                <div class="bg-slate-700/50 rounded-xl p-4 border-2 {{ $isSelected ? 'border-purple-500' : 'border-slate-600' }} transition cursor-pointer"
                                     wire:click="toggleBulkWarehouse({{ $warehouse->id }})">
                                    <div class="flex items-start gap-3">
                                        <input type="checkbox" 
                                            {{ $isSelected ? 'checked' : '' }}
                                            class="w-5 h-5 rounded mt-1 bg-slate-800 border-slate-600 text-purple-500 focus:ring-purple-500 cursor-pointer">
                                        
                                        <div class="flex-1">
                                            <h5 class="text-white font-bold mb-1">{{ localize($warehouse->name) }}</h5>
                                            
                                            @if($isSelected)
                                                <div class="mt-3 space-y-2" onclick="event.stopPropagation()">
                                                    <div>
                                                        <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('quantity') }}</label>
                                                        <input wire:model="bulkWarehouseStocks.{{ $warehouse->id }}.quantity" 
                                                            type="number" min="0"
                                                            class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('min_threshold') }}</label>
                                                            <input wire:model="bulkWarehouseStocks.{{ $warehouse->id }}.min_threshold" 
                                                                type="number" min="0"
                                                                class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-slate-300 text-sm mb-1">{{ translate_inc('negotiation') }}</label>
                                                            <input wire:model="bulkWarehouseStocks.{{ $warehouse->id }}.negotiation" 
                                                                type="number" min="0"
                                                                class="w-full bg-slate-800 text-white text-sm border border-slate-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(count($bulkWarehouses) > 0)
                            <div class="mt-4 text-center text-green-300">
                                ✓ {{ count($bulkWarehouses) }} مخزن محدد
                            </div>
                        @endif
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('add_all_products') }}
                        </button>
                        <button type="button" wire:click="closeBulkAddModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>