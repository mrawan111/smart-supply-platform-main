<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <div class="max-w-7xl mx-auto">
        
        {{-- Flash Messages --}}
        @if (session()->has('message'))
        <div class="mb-6 animate-fade-in">
            <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100 flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('message') }}</span>
            </div>
        </div>
        @endif
        
        @if (session()->has('error'))
        <div class="mb-6 animate-fade-in">
            <div class="bg-red-500/20 border border-red-500 rounded-lg p-4 text-red-100 flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
        @endif

        @if (session()->has('success'))
        <div class="mb-6 animate-fade-in">
            <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100 flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        @endif

        {{-- Navigation Links --}}
        <div class="mb-6 bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20">
            <div class="flex flex-wrap gap-3">
                <a wire:navigate href="{{ route('customer.purchase-request') }}" 
                   class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                    📋 {{ translate_inc('purchase-request') }}
                </a>
                <a wire:navigate href="{{ route('customer.purchase-request.supplier') }}" 
                   class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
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
                <a wire:navigate href="{{ route('customer.automation-request') }}" 
                   class="px-6 py-3 bg-pink-500 text-white rounded-lg transition-colors font-semibold">
                    🤖 {{ translate_inc('automation_requests') }}
                </a>
            </div>
        </div>

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-4">
                🤖 {{ translate_inc('automation_requests') }}
            </h1>
            <p class="text-blue-200">
                {{ translate_inc('setup_automation_for_products') }}
            </p>
        </div>

        {{-- Mode Toggle: Manual vs Import --}}
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold text-white mb-2">{{ translate_inc('add_automation_mode') }}</h2>
                    <p class="text-blue-200 text-sm">{{ translate_inc('choose_manual_or_bulk_import') }}</p>
                </div>
                
                <div class="flex gap-3">
                    <button wire:click="toggleImportMode" 
                            class="px-6 py-3 {{ !$importMode ? 'bg-pink-500' : 'bg-white/10' }} hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        {{ translate_inc('manual_add') }}
                    </button>
                    
                    <button wire:click="toggleImportMode" 
                            class="px-6 py-3 {{ $importMode ? 'bg-purple-500' : 'bg-white/10' }} hover:bg-purple-600 text-white rounded-lg transition-colors font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        {{ translate_inc('bulk_import') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Alert Type Selection --}}
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <label class="text-white font-bold mb-3 block">{{ translate_inc('automation_type') }}</label>
                    <div class="flex gap-6">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" wire:model.live="alertType" value="buy" 
                                   class="w-5 h-5 text-pink-500 focus:ring-pink-400">
                            <div>
                                <span class="text-white font-semibold">🛒 {{ translate_inc('buy_automation') }}</span>
                                <p class="text-blue-200 text-sm">{{ translate_inc('auto_buy_when_price_matches') }}</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        @if($importMode)
            {{-- ==================== IMPORT MODE ==================== --}}
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/20 mb-6">
                
                @if($importStep === 1)
                    {{-- Step 1: Upload File --}}
                    <div class="text-center">
                        <div class="mb-6">
                            <svg class="w-20 h-20 mx-auto text-purple-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('upload_import_file') }}</h3>
                            <p class="text-blue-200">{{ translate_inc('upload_csv_or_excel_file') }}</p>
                        </div>

                        <div class="max-w-xl mx-auto">
                            <label class="block w-full cursor-pointer">
                                <div class="border-2 border-dashed border-white/30 rounded-xl p-8 hover:border-purple-400 transition-colors bg-white/5">
                                    <input type="file" wire:model="importFile" accept=".csv,.xlsx,.xls" class="hidden">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-purple-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span class="text-white font-semibold mb-1">{{ translate_inc('click_to_upload') }}</span>
                                        <span class="text-blue-200 text-sm">CSV, Excel (XLSX, XLS)</span>
                                    </div>
                                </div>
                            </label>

                            @if($importFile)
                            <div class="mt-4 bg-green-500/20 border border-green-500/50 rounded-lg p-4 text-green-200 flex items-center justify-between">
                                <span>✓ {{ $importFile->getClientOriginalName() }}</span>
                                <button wire:click="resetImport" class="text-red-400 hover:text-red-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            @endif

                            <div wire:loading wire:target="importFile" class="mt-4 text-blue-200 flex items-center justify-center gap-2">
                                <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>{{ translate_inc('processing_file') }}...</span>
                            </div>

                            <div class="mt-6 pt-6 border-t border-white/20">
                                <button wire:click="downloadTemplate" 
                                        class="text-blue-300 hover:text-blue-200 underline flex items-center justify-center gap-2 mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    {{ translate_inc('download_sample_template') }}
                                </button>
                            </div>
                        </div>
                    </div>

                @elseif($importStep === 2)
                    {{-- Step 2: Map Columns --}}
                    <div>
                        <div class="mb-6 text-center">
                            <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('map_columns') }}</h3>
                            <p class="text-blue-200">{{ translate_inc('match_file_columns_to_fields') }}</p>
                        </div>

                        <div class="bg-white/5 rounded-xl p-6 mb-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                @foreach($importTargetColumns as $targetKey => $targetLabel)
                                <div>
                                    <label class="block text-white font-semibold mb-2">
                                        {{ $targetLabel }}
                                        @if(in_array($targetKey, ['product_name', 'sku', 'barcode']))
                                        <span class="text-yellow-300 text-sm">({{ translate_inc('at_least_one_required') }})</span>
                                        @else
                                        <span class="text-blue-300 text-sm">({{ translate_inc('optional') }})</span>
                                        @endif
                                    </label>
                                    <select wire:model="importColumnMapping.{{ $targetKey }}" 
                                            class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-400">
                                        <option value="">-- {{ translate_inc('select_column') }} --</option>
                                        @foreach($importHeaders as $index => $header)
                                        <option value="{{ $index }}">{{ $header }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-between gap-4">
                            <button wire:click="backImportStep" 
                                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors">
                                ← {{ translate_inc('back') }}
                            </button>
                            <button wire:click="previewImport" 
                                    class="px-6 py-3 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition-colors font-semibold">
                                {{ translate_inc('preview_import') }} →
                            </button>
                        </div>
                    </div>

                @elseif($importStep === 3)
                    {{-- Step 3: Preview & Confirm --}}
                    <div>
                        <div class="mb-6 text-center">
                            <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('preview_import_data') }}</h3>
                            <p class="text-blue-200">{{ translate_inc('review_before_import') }}</p>
                        </div>

                        <div class="bg-white/5 rounded-xl p-6 mb-6 max-h-96 overflow-auto custom-scrollbar">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-white/10 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-white font-semibold">#</th>
                                        @foreach($importTargetColumns as $targetKey => $targetLabel)
                                            @if(isset($importColumnMapping[$targetKey]) && $importColumnMapping[$targetKey] !== '')
                                            <th class="px-4 py-3 text-white font-semibold">{{ explode('/', $targetLabel)[0] }}</th>
                                            @endif
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($importRows, 0, 10) as $index => $row)
                                    <tr class="border-t border-white/10 hover:bg-white/5">
                                        <td class="px-4 py-3 text-blue-200">{{ $index + 1 }}</td>
                                        @foreach($importTargetColumns as $targetKey => $targetLabel)
                                            @if(isset($importColumnMapping[$targetKey]) && $importColumnMapping[$targetKey] !== '')
                                            <td class="px-4 py-3 text-white">{{ $row[$importColumnMapping[$targetKey]] ?? '-' }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(count($importRows) > 10)
                            <p class="text-blue-300 text-center mt-4">... {{ translate_inc('and') }} {{ count($importRows) - 10 }} {{ translate_inc('more_rows') }}</p>
                            @endif
                        </div>

                        <div class="bg-blue-500/10 border border-blue-500/30 rounded-lg p-4 mb-6 text-blue-200">
                            <p class="font-semibold mb-2">ℹ️ {{ translate_inc('import_info') }}:</p>
                            <ul class="list-disc list-inside space-y-1 text-sm">
                                <li>{{ translate_inc('total_rows') }}: <strong>{{ count($importRows) }}</strong></li>
                                <li>{{ translate_inc('products_will_be_searched_and_added') }}</li>
                                <li>{{ translate_inc('products_not_found_will_be_skipped') }}</li>
                            </ul>
                        </div>

                        <div class="flex justify-between gap-4">
                            <button wire:click="backImportStep" 
                                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors">
                                ← {{ translate_inc('back') }}
                            </button>
                            <button wire:click="processImport" 
                                    wire:loading.attr="disabled"
                                    class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold rounded-lg transition-all transform hover:scale-105 disabled:opacity-50 flex items-center gap-2">
                                <svg wire:loading.remove wire:target="processImport" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <svg wire:loading wire:target="processImport" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span wire:loading.remove wire:target="processImport">{{ translate_inc('import_now') }}</span>
                                <span wire:loading wire:target="processImport">{{ translate_inc('importing') }}...</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

        @else
            {{-- ==================== MANUAL MODE ==================== --}}
            
            {{-- Search and Filters --}}
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
                <div class="grid md:grid-cols-3 gap-4">
                    {{-- Search Input --}}
                    <div class="md:col-span-2">
                        <div class="relative">
                            <input type="text" 
                                   wire:model.live.debounce.500ms="searchTerm"
                                   placeholder="{{ translate_inc('search_products') }}..." 
                                   class="w-full px-4 py-3 pl-10 bg-white/10 border border-white/20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <svg class="w-5 h-5 absolute left-3 top-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    
                    {{-- Use Location Toggle --}}
                    <div class="flex items-center space-x-3 bg-white/5 rounded-lg px-4">
                        <input type="checkbox" 
                               wire:model.live="useLocation"
                               id="useLocation" 
                               class="w-5 h-5 rounded text-pink-500 focus:ring-pink-400">
                        <label for="useLocation" class="text-white cursor-pointer select-none">
                            📍 {{ translate_inc('use_my_location') }}
                        </label>
                    </div>
                </div>
                
                @if($useLocation && $userLatitude && $userLongitude)
                <div class="mt-4 flex items-center space-x-2 text-green-300 text-sm bg-green-500/10 rounded-lg p-3 border border-green-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ translate_inc('showing_products_within') }} {{ $maxDistance }} {{ translate_inc('km') }}</span>
                </div>
                @endif
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                {{-- Products List --}}
                <div class="lg:col-span-2">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-white">📦 {{ translate_inc('available_products') }}</h2>
                            @if($searchTerm)
                            <span class="text-blue-300 text-sm">{{ $this->products->count() }} {{ translate_inc('results') }}</span>
                            @endif
                        </div>
                        
                        @if($this->products->count() > 0)
                        <div class="space-y-4">
                            @foreach($this->products as $product)
                            @php
                                $uniqueKey = $product->product_id . '_' . $product->branch_id;
                                $realPrice = $product->product_price;
                                if ($product->product_price_discount > 0) {
                                    $realPrice = $product->product_price * (1 - ($product->product_price_discount / 100));
                                }
                            @endphp
                            
                            <div wire:key="product-{{ $uniqueKey }}-{{ $loop->index }}" 
                                 class="bg-white/5 rounded-xl p-4 border border-white/10 hover:border-pink-400 transition-all">
                                <div class="flex items-start gap-4">
                                    @if($product->product_image)
                                    <img src="{{ asset($product->product_image) }}" 
                                         alt="{{ localize($product->parent_product_name) }}" 
                                         class="w-20 h-20 rounded-lg object-cover flex-shrink-0">
                                    @endif
                                    
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-white mb-1">{{ localize($product->parent_product_name) }}</h3>
                                        <p class="text-blue-200 text-sm mb-2 line-clamp-1">{{ localize($product->parent_product_description) }}</p>
                                        
                                        <div class="flex flex-wrap items-center gap-3 text-sm mb-3">
                                            <span class="text-green-400 font-bold">
                                                {{ translate_inc('current_price') }}: {{ number_format($realPrice, 2) }}
                                            </span>
                                            
                                            @if($product->product_price_discount > 0)
                                            <span class="text-yellow-400">
                                                {{ translate_inc('discount') }}: {{ $product->product_price_discount }}%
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
                                        </div>

                                        <div class="text-xs text-blue-200 mb-3">
                                            <span>{{ translate_inc('branch') }}: {{ localize($product->branch_name) }}</span>
                                        </div>

                                        {{-- Alert Criteria Inputs --}}
                                        <div class="grid grid-cols-3 gap-3">
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ $alertType === 'buy' ? translate_inc('max_price') : translate_inc('min_price') }} 
                                                    <span class="text-yellow-300">({{ translate_inc('optional') }})</span>
                                                </label>
                                                <input type="number" 
                                                       wire:key="price-{{ $uniqueKey }}"
                                                       wire:model.defer="alertPrices.{{ $uniqueKey }}"
                                                       placeholder="{{ number_format($realPrice, 2) }}"
                                                       step="0.01"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ $alertType === 'buy' ? translate_inc('min_discount') : translate_inc('max_discount') }} (%)
                                                    <span class="text-yellow-300">({{ translate_inc('optional') }})</span>
                                                </label>
                                                <input type="number" 
                                                       wire:key="discount-{{ $uniqueKey }}"
                                                       wire:model.defer="alertDiscounts.{{ $uniqueKey }}"
                                                       placeholder="{{ $product->product_price_discount ?? 0 }}"
                                                       min="0"
                                                       max="100"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">
                                                    {{ translate_inc('quantity') }}
                                                </label>
                                                <input type="number" 
                                                       wire:key="quantity-{{ $uniqueKey }}"
                                                       wire:model.defer="alertQuantities.{{ $uniqueKey }}"
                                                       placeholder="1"
                                                       min="1"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button wire:click="addToAutomationCart('{{ $uniqueKey }}')" 
                                            class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors whitespace-nowrap flex items-center gap-2 flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        {{ translate_inc('add') }}
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-16">
                            <svg class="w-20 h-20 mx-auto text-blue-300/50 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-blue-200 text-lg">{{ translate_inc('no_products_found') }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Automation Cart Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 sticky top-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-white">
                                🤖 {{ translate_inc('automation_cart') }}
                            </h2>
                            @if($this->cartCount > 0)
                            <span class="px-3 py-1 bg-pink-500 text-white rounded-full text-sm font-bold">
                                {{ $this->cartCount }}
                            </span>
                            @endif
                        </div>
                        
                        @if($this->cartCount > 0)
                        <div class="space-y-4 mb-6 max-h-[500px] overflow-y-auto custom-scrollbar">
                            @foreach($automationCart as $uniqueKey => $item)
                            <div wire:key="cart-{{ $uniqueKey }}" 
                                 class="bg-white/5 rounded-lg p-4 border border-white/10 hover:border-pink-400/50 transition-all">
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-white font-bold text-sm flex-1 pr-2">{{ $item['name'] }}</h3>
                                    <button wire:click="removeFromCart('{{ $uniqueKey }}')" 
                                            class="text-red-400 hover:text-red-300 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                
                                <div class="space-y-2 text-xs">
                                    {{-- Current Info --}}
                                    <div class="bg-blue-500/10 rounded p-2 border border-blue-500/20">
                                        <div class="flex justify-between mb-1">
                                            <span class="text-blue-200">{{ translate_inc('current_price') }}</span>
                                            <span class="text-blue-300 font-bold">{{ number_format($item['current_price'], 2) }}</span>
                                        </div>
                                        @if($item['current_discount'] > 0)
                                        <div class="flex justify-between">
                                            <span class="text-blue-200">{{ translate_inc('current_discount') }}</span>
                                            <span class="text-blue-300">{{ $item['current_discount'] }}%</span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    {{-- Alert Criteria --}}
                                    @if($item['alert_price'])
                                    <div class="flex justify-between bg-yellow-500/10 p-2 rounded border border-yellow-500/20">
                                        <span class="text-yellow-300 font-semibold">
                                            {{ $alertType === 'buy' ? '⬇️ ' . translate_inc('max_price') : '⬆️ ' . translate_inc('min_price') }}
                                        </span>
                                        <span class="text-yellow-400 font-bold">{{ number_format($item['alert_price'], 2) }}</span>
                                    </div>
                                    @endif
                                    
                                    @if($item['alert_discount'] !== null)
                                    <div class="flex justify-between bg-purple-500/10 p-2 rounded border border-purple-500/20">
                                        <span class="text-purple-300 font-semibold">
                                            {{ $alertType === 'buy' ? '⬆️ ' . translate_inc('min_discount') : '⬇️ ' . translate_inc('max_discount') }}
                                        </span>
                                        <span class="text-purple-400 font-bold">{{ $item['alert_discount'] }}%</span>
                                    </div>
                                    @endif
                                    
                                    <div class="flex justify-between bg-green-500/10 p-2 rounded border border-green-500/20">
                                        <span class="text-green-300 font-semibold">{{ translate_inc('quantity') }}</span>
                                        <span class="text-green-400 font-bold">{{ $item['quantity'] }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        {{-- Action Buttons --}}
                        <div class="space-y-3">
                            <button wire:click="submitAutomationRequests" 
                                    wire:loading.attr="disabled"
                                    class="w-full py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold rounded-lg transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <svg wire:loading.remove wire:target="submitAutomationRequests" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <svg wire:loading wire:target="submitAutomationRequests" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span wire:loading.remove wire:target="submitAutomationRequests">
                                    {{ translate_inc('submit_automation') }}
                                </span>
                                <span wire:loading wire:target="submitAutomationRequests">
                                    {{ translate_inc('processing') }}...
                                </span>
                            </button>
                            
                            <button wire:click="clearCart" 
                                    class="w-full py-2 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-lg transition-colors border border-red-500/30">
                                {{ translate_inc('clear_cart') }}
                            </button>
                        </div>
                        @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-blue-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            <p class="text-blue-200 text-lg mb-2">{{ translate_inc('cart_is_empty') }}</p>
                            <p class="text-blue-300 text-sm">{{ translate_inc('add_products_to_automate') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- My Active Automations --}}
        @if($this->myAutomationAlerts->count() > 0)
        <div class="mt-8 bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
            <h2 class="text-2xl font-bold text-white mb-6">⚙️ {{ translate_inc('my_active_automations') }}</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($this->myAutomationAlerts as $alert)
                <div class="bg-white/5 rounded-lg p-4 border border-white/10 hover:border-pink-400/50 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            @if($alert->status === 'pending') bg-yellow-500/20 text-yellow-300 border border-yellow-500/30
                            @elseif($alert->status === 'processed') bg-green-500/20 text-green-300 border border-green-500/30
                            @else bg-red-500/20 text-red-300 border border-red-500/30 @endif">
                            {{ strtoupper($alert->status) }}
                        </span>
                        <span class="text-xs text-blue-200 px-2 py-1 bg-blue-500/10 rounded">
                            {{ $alert->type === 'buy' ? '🛒 BUY' : '💰 SELL' }}
                        </span>
                    </div>
                    
                    <h3 class="text-white font-bold mb-2 line-clamp-2">
                        {{ $alert->product ? localize($alert->product->parent_product_name) : 'N/A' }}
                    </h3>
                    
                    <div class="space-y-1 text-xs">
                        @if($alert->price)
                        <div class="flex justify-between text-blue-200">
                            <span>{{ $alert->type === 'buy' ? translate_inc('max_price') : translate_inc('min_price') }}:</span>
                            <span class="font-bold">{{ number_format($alert->price, 2) }}</span>
                        </div>
                        @endif
                        @if($alert->discount !== null)
                        <div class="flex justify-between text-blue-200">
                            <span>{{ $alert->type === 'buy' ? translate_inc('min_discount') : translate_inc('max_discount') }}:</span>
                            <span class="font-bold">{{ $alert->discount }}%</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-blue-200">
                            <span>{{ translate_inc('quantity') }}:</span>
                            <span class="font-bold">{{ $alert->quantity }}</span>
                        </div>
                        <div class="flex justify-between text-green-300 pt-2 border-t border-white/10">
                            <span>{{ translate_inc('orders_created') }}:</span>
                            <span class="font-bold">{{ $alert->order_it }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        // Request location when checkbox is toggled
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

        // Auto-dismiss flash messages
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.animate-fade-in');
            flashMessages.forEach(msg => {
                msg.style.transition = 'opacity 0.5s ease-out';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);
    });
</script>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
</div>