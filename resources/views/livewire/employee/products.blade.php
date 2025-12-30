<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('products_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_products_inventory') }}</p>
            </div>
            <div class="text-6xl">📦</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Controls -->
        <div class="lg:col-span-1 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
            <!-- Add Product Button -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_product') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- CSV Import/Export Section -->
            <div class="mb-6 p-4 bg-slate-700/50 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    CSV {{ translate_inc('operations') }}
                </h3>
                
                <div class="space-y-2">
                    <!-- Import Button -->
                    <a  href="/employee/import-products" wire:navigate 
                        class="w-full bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        {{ translate_inc('import_csv') }}
                    </a>
                       <a  href="/employee/apis-products" wire:navigate 
                        class="w-full bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        {{ translate_inc('import_by_api') }}
                    </a>
                    
                    <!-- Export Button -->
                    <button wire:click="exportCSV" 
                        class="w-full bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                        </svg>
                        {{ translate_inc('export_csv') }}
                    </button>
                    
                    <!-- Download Template Button -->
                    <button wire:click="downloadTemplate" 
                        class="w-full bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ translate_inc('download_template') }}
                    </button>
                </div>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_product') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Right Panel - Products List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($products as $product)
                @php
                    $name = is_string($product->name) ? json_decode($product->name, true) : $product->name;
                @endphp
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex gap-6">
                        <!-- Product Image -->
                        <div class="flex-shrink-0">
                            @if($product->image)
                                <img src="{{ url_storage($product->image) }}" alt="{{ localize($name) }}" 
                                    class="w-32 h-32 object-cover rounded-xl border-2 border-slate-600">
                            @else
                                <div class="w-32 h-32 bg-slate-700 rounded-xl flex items-center justify-center text-4xl">
                                    📦
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="text-2xl font-bold text-white mb-1">{{ localize($name) ?? translate_inc('not_specified') }}</h3>
                                    @if($product->sku)
                                        <p class="text-slate-400 text-sm">SKU: {{ $product->sku }}</p>
                                    @endif
                                </div>
                                
                                <div class="flex gap-2">
                                    @if($product->status === 'active')
                                        <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('active') }}</span>
                                    @else
                                        <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('inactive') }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <span class="text-3xl font-bold text-purple-400">{{ number_format($product->price, 2) }}</span>
                                <span class="text-slate-400 mr-2">{{ translate_inc('currency') }}</span>
                                @if($product->unit)
                                    <span class="text-slate-400">/ {{ $product->unit }}</span>
                                @endif
                            </div>

                            <!-- Details -->
                            <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                                @if($product->category)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>🏷️</span>
                                        <span>{{ localize($product->category->name) }}</span>
                                    </div>
                                @endif
                                @if($product->brand)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>🏢</span>
                                        <span>{{ localize($product->brand->name) }}</span>
                                    </div>
                                @endif
                                @if($product->branch)
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>📍</span>
                                        <span>{{ localize($product->branch->name) }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $product->id }})" 
                                    class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    {{ translate_inc('edit') }}
                                </button>
                                <button wire:click="delete({{ $product->id }})" 
                                    wire:confirm="{{ translate_inc('confirm_delete_product') }}"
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
                    <div class="text-6xl mb-4">📦</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_products') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_product') : translate_inc('add_new_product') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Name Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_name_ar') }} *</label>
                            <input wire:model="name_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_name_en') }} *</label>
                            <input wire:model="name_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description_ar" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                    </div>

                    <!-- Price and SKU -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('price') }} *</label>
                            <input wire:model="price" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('price') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('sku') }}</label>
                            <input wire:model="sku" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('unit') }}</label>
                            <input wire:model="unit" type="text" placeholder="kg, piece, box"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Category, Brand, Branch -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('category') }}</label>
                            <select wire:model="category_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('brand') }}</label>
                            <select wire:model="brand_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ localize($brand->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                            <select wire:model="branch_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_image') }}</label>
                        <input wire:model="image" type="file" accept="image/*"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('image') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        
                        @if($isEdit && $existing_image)
                            <div class="mt-2">
                                <img src="{{ url_storage($existing_image) }}" alt="Current" class="w-24 h-24 object-cover rounded-lg border-2 border-slate-600">
                            </div>
                        @endif
                        
                        @if($image)
                            <div class="mt-2">
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-24 h-24 object-cover rounded-lg border-2 border-purple-500">
                            </div>
                        @endif
                    </div>

                    <!-- Status and Attributes -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                            <select wire:model="status" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="active">{{ translate_inc('active') }}</option>
                                <option value="inactive">{{ translate_inc('inactive') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('attributes') }}</label>
                            <input wire:model="product_attributes" type="text" placeholder='{"color":"red","size":"large"}'
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- CSV Import Modal -->
    @if($showImportModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white flex items-center gap-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        {{ translate_inc('import_csv') }}
                    </h3>
                    <button wire:click="closeImportModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Instructions -->
                <div class="bg-blue-500/20 border border-blue-500 rounded-xl p-4 mb-6">
                    <h4 class="text-blue-300 font-bold mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ translate_inc('instructions') }}
                    </h4>
                    <ul class="text-blue-200 text-sm space-y-1 list-disc list-inside">
                        <li>{{ translate_inc('download_template_first') }}</li>
                        <li>{{ translate_inc('fill_csv_with_data') }}</li>
                        <li>{{ translate_inc('leave_id_empty_for_new') }}</li>
                        <li>{{ translate_inc('upload_filled_csv') }}</li>
                    </ul>
                </div>

                <form wire:submit.prevent="importCSV">
                    <!-- File Upload -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('select_csv_file') }}</label>
                        <input wire:model="csvFile" type="file" accept=".csv,.txt"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('csvFile') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Import Results -->
                    @if(!empty($importResults))
                        <div class="mb-6 p-4 bg-slate-700/50 rounded-xl">
                            <h4 class="text-white font-bold mb-3">{{ translate_inc('import_results') }}</h4>
                            
                            @if($importResults['success'] > 0)
                                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-2 rounded-lg mb-2">
                                    ✓ {{ translate_inc('success') }}: {{ $importResults['success'] }} {{ translate_inc('products') }}
                                </div>
                            @endif
                            
                            @if($importResults['errors'] > 0)
                                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-2 rounded-lg mb-2">
                                    ✗ {{ translate_inc('errors') }}: {{ $importResults['errors'] }}
                                </div>
                                
                                @if(!empty($importResults['error_messages']))
                                    <div class="mt-2 max-h-40 overflow-y-auto">
                                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('error_details') }}:</p>
                                        @foreach($importResults['error_messages'] as $error)
                                            <p class="text-red-300 text-xs">• {{ $error }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            {{ translate_inc('import') }}
                        </button>
                        <button type="button" wire:click="closeImportModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>