<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 rounded-3xl p-8 mb-8 shadow-2xl border border-purple-500/20">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2 drop-shadow-lg">{{ translate_inc('products_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_products_inventory') }}</p>
            </div>
            <div class="text-6xl animate-pulse">📦</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Left Panel - Controls -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Add Product Card -->
            <div class="bg-gradient-to-br from-slate-800/90 to-slate-900/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl border border-slate-700/50">
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-3xl">➕</span>
                    {{ translate_inc('quick_actions') }}
                </h2>
                <button wire:click="openModal" 
                    class="w-full bg-gradient-to-r from-purple-500 via-pink-500 to-blue-500 hover:from-purple-600 hover:via-pink-600 hover:to-blue-600 text-white font-bold p-4 rounded-2xl transition duration-300 shadow-lg hover:shadow-2xl transform hover:scale-105 flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_product') }}
                </button>
            </div>

            <!-- CSV Operations Card -->
            <div class="bg-gradient-to-br from-slate-800/90 to-slate-900/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl border border-slate-700/50">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-2xl">📄</span>
                    CSV {{ translate_inc('operations') }}
                </h3>
                
                <div class="space-y-3">
                    <a href="/admin/import-products" wire:navigate 
                        class="w-full bg-gradient-to-r from-green-500/20 to-emerald-500/20 hover:from-green-500/30 hover:to-emerald-500/30 border border-green-500/30 text-green-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        {{ translate_inc('import_csv') }}
                    </a>

                    <a href="/admin/apis-products" wire:navigate 
                        class="w-full bg-gradient-to-r from-cyan-500/20 to-blue-500/20 hover:from-cyan-500/30 hover:to-blue-500/30 border border-cyan-500/30 text-cyan-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ translate_inc('import_by_api') }}
                    </a>
                    
                    <button wire:click="exportCSV" 
                        class="w-full bg-gradient-to-r from-blue-500/20 to-indigo-500/20 hover:from-blue-500/30 hover:to-indigo-500/30 border border-blue-500/30 text-blue-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                        </svg>
                        {{ translate_inc('export_csv') }}
                    </button>
                    
                    <button wire:click="downloadTemplate" 
                        class="w-full bg-gradient-to-r from-purple-500/20 to-pink-500/20 hover:from-purple-500/30 hover:to-pink-500/30 border border-purple-500/30 text-purple-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ translate_inc('download_template') }}
                    </button>
                </div>
            </div>

            <!-- Search Card -->
            <div class="bg-gradient-to-br from-slate-800/90 to-slate-900/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl border border-slate-700/50">
                <div class="relative">
                    <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_product') }}" 
                        class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 pl-12 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Notifications -->
            @if (session()->has('message'))
                <div class="bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl shadow-lg backdrop-blur-sm animate-pulse">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('message') }}
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-gradient-to-r from-red-500/20 to-rose-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl shadow-lg backdrop-blur-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Panel - Products Grid -->
        <div class="lg:col-span-3">
            @forelse($products as $product)
                @php
                    $name = is_string($product->name) ? json_decode($product->name, true) : $product->name;
                    $description = is_string($product->description) ? json_decode($product->description, true) : $product->description;
                @endphp
                <div class="bg-gradient-to-br from-slate-800/90 to-slate-900/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl border border-slate-700/50 hover:border-purple-500/50 transition duration-300 mb-6 group">
                    <div class="flex gap-6">
                        <!-- Product Image -->
                        <div class="flex-shrink-0">
                            @if($product->image)
                                <img src="{{ url_storage($product->image) }}" alt="{{ localize($name) }}" 
                                    class="w-40 h-40 object-cover rounded-2xl border-4 border-slate-600 group-hover:border-purple-500 transition duration-300 shadow-lg">
                            @else
                                <div class="w-40 h-40 bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl flex items-center justify-center text-5xl border-4 border-slate-600 group-hover:border-purple-500 transition duration-300">
                                    📦
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-purple-400 transition">
                                        {{ localize($name) ?? translate_inc('not_specified') }}
                                    </h3>
                                    @if($product->sku)
                                        <p class="text-slate-400 text-sm flex items-center gap-2">
                                            <span class="bg-slate-700/50 px-3 py-1 rounded-lg">SKU: {{ $product->sku }}</span>
                                        </p>
                                    @endif
                                </div>
                                
                                <div class="flex gap-2">
                                    @if($product->status === 'active')
                                        <span class="bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500 text-green-300 px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                            ✓ {{ translate_inc('active') }}
                                        </span>
                                    @else
                                        <span class="bg-gradient-to-r from-red-500/20 to-rose-500/20 border border-red-500 text-red-300 px-4 py-2 rounded-full text-sm font-bold">
                                            ✗ {{ translate_inc('inactive') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Description -->
                            @if(isset($description['ar']) || isset($description['en']))
                                <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                                    {{ localize($description) }}
                                </p>
                            @endif

                            <!-- Price -->
                            <div class="mb-4 bg-gradient-to-r from-purple-500/10 to-pink-500/10 border border-purple-500/30 rounded-xl p-4 inline-block">
                                <span class="text-4xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                                    {{ number_format($product->price, 2) }}
                                </span>
                                <span class="text-slate-400 mr-2">{{ translate_inc('currency') }}</span>
                                @if($product->unit)
                                    <span class="text-slate-400">/ {{ $product->unit }}</span>
                                @endif
                            </div>

                            <!-- Additional Info -->
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                @if($product->scientific_name)
                                    <div class="bg-slate-700/30 border border-slate-600 rounded-xl p-3">
                                        <p class="text-xs text-slate-400 mb-1">{{ translate_inc('scientific_name') }}</p>
                                        <p class="text-white font-semibold">{{ $product->scientific_name }}</p>
                                    </div>
                                @endif
                                @if($product->pharmacology)
                                    <div class="bg-slate-700/30 border border-slate-600 rounded-xl p-3">
                                        <p class="text-xs text-slate-400 mb-1">{{ translate_inc('pharmacology') }}</p>
                                        <p class="text-white font-semibold">{{ $product->pharmacology }}</p>
                                    </div>
                                @endif
                                @if($product->manufacturing_companies)
                                    <div class="bg-slate-700/30 border border-slate-600 rounded-xl p-3 col-span-2">
                                        <p class="text-xs text-slate-400 mb-1">{{ translate_inc('manufacturing_companies') }}</p>
                                        <p class="text-white font-semibold">{{ $product->manufacturing_companies }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Category/Brand/Branch -->
                            <div class="grid grid-cols-3 gap-3 text-sm mb-4">
                                @if($product->category)
                                    <div class="flex items-center gap-2 bg-slate-700/30 border border-slate-600 rounded-lg p-2">
                                        <span class="text-xl">🏷️</span>
                                        <span class="text-gray-300">{{ localize($product->category->name) }}</span>
                                    </div>
                                @endif
                                @if($product->brand)
                                    <div class="flex items-center gap-2 bg-slate-700/30 border border-slate-600 rounded-lg p-2">
                                        <span class="text-xl">🏢</span>
                                        <span class="text-gray-300">{{ localize($product->brand->name) }}</span>
                                    </div>
                                @endif
                                @if($product->branch)
                                    <div class="flex items-center gap-2 bg-slate-700/30 border border-slate-600 rounded-lg p-2">
                                        <span class="text-xl">📍</span>
                                        <span class="text-gray-300">{{ localize($product->branch->name) }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3">
                                <button wire:click="edit({{ $product->id }})" 
                                    class="flex-1 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 hover:from-blue-500/30 hover:to-cyan-500/30 border border-blue-500/50 text-blue-300 px-6 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    {{ translate_inc('edit') }}
                                </button>
                                <button wire:click="delete({{ $product->id }})" 
                                    wire:confirm="{{ translate_inc('confirm_delete_product') }}"
                                    class="flex-1 bg-gradient-to-r from-red-500/20 to-rose-500/20 hover:from-red-500/30 hover:to-rose-500/30 border border-red-500/50 text-red-300 px-6 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold hover:scale-105 transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    {{ translate_inc('delete') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-gradient-to-br from-slate-800/90 to-slate-900/90 backdrop-blur-xl rounded-3xl p-16 text-center border border-slate-700/50">
                    <div class="text-8xl mb-6 animate-bounce">📦</div>
                    <h3 class="text-3xl font-bold text-white mb-2">{{ translate_inc('no_products') }}</h3>
                    <p class="text-gray-400 text-lg">{{ translate_inc('add_first_product') }}</p>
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
        <div class="fixed inset-0 bg-black/80 backdrop-blur-md flex items-center justify-center p-4 z-50">
            <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-8 max-w-6xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-700">
                <div class="flex justify-between items-center mb-6 sticky top-0 bg-slate-800/95 backdrop-blur-sm py-4 -mt-4 rounded-t-3xl z-10">
                    <h3 class="text-3xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                        {{ $isEdit ? translate_inc('edit_product') : translate_inc('add_new_product') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition hover:rotate-90 transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}" class="space-y-6">
                    <!-- Name Fields -->
                    <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <span class="text-2xl">📝</span>
                            {{ translate_inc('basic_info') }}
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_name_ar') }} *</label>
                                <input wire:model="name_ar" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                @error('name_ar') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('product_name_en') }} *</label>
                                <input wire:model="name_en" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                @error('name_en') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description Fields -->
                    <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <span class="text-2xl">📄</span>
                            {{ translate_inc('description') }}
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                                <textarea wire:model="description_ar" rows="3"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition resize-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                                <textarea wire:model="description_en" rows="3"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Medical/Scientific Information -->
                    <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <span class="text-2xl">🔬</span>
                            {{ translate_inc('medical_info') }}
                        </h4>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('scientific_name') }}</label>
                                <input wire:model="scientific_name" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('pharmacology') }}</label>
                                <input wire:model="pharmacology" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('manufacturing_companies') }}</label>
                                <input wire:model="manufacturing_companies" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>
                        </div>
                    </div>

                    <!-- Price and SKU -->
                    <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <span class="text-2xl">💰</span>
                            {{ translate_inc('pricing_inventory') }}
                        </h4>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('price') }} *</label>
                                <input wire:model="price" type="number" step="0.01" min="0"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                @error('price') <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('sku') }}</label>
                                <input wire:model="sku" type="text" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('unit') }}</label>
                                <input wire:model="unit" type="text" placeholder="kg, piece, box"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>
                        </div>
                    </div>

                    <!-- Category, Brand, Branch -->
                    <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                            <span class="text-2xl">🗂️</span>
                            {{ translate_inc('categorization') }}
                        </h4>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('category') }}</label>
                                <select wire:model="category_id" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                    <option value="">{{ translate_inc('select') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('brand') }}</label>
                                <select wire:model="brand_id" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                    <option value="">{{ translate_inc('select') }}</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ localize($brand->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                                <select wire:model="branch_id" 
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                    <option value="">{{ translate_inc('select') }}</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload and Status -->
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Image Upload -->
                        <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                            <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                                <span class="text-2xl">🖼️</span>
                                {{ translate_inc('product_image') }}
                            </h4>
                            <input wire:model="image" type="file" accept="image/*"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-500 file:text-white file:cursor-pointer hover:file:bg-purple-600">
                            @error('image') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                            
                            <div class="mt-4 flex gap-4">
                                @if($isEdit && $existing_image)
                                    <div>
                                        <p class="text-xs text-slate-400 mb-2">{{ translate_inc('current_image') }}</p>
                                        <img src="{{ url_storage($existing_image) }}" alt="Current" class="w-32 h-32 object-cover rounded-xl border-2 border-slate-600 shadow-lg">
                                    </div>
                                @endif
                                
                                @if($image)
                                    <div>
                                        <p class="text-xs text-slate-400 mb-2">{{ translate_inc('new_image') }}</p>
                                        <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-32 h-32 object-cover rounded-xl border-2 border-purple-500 shadow-lg">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Status and Attributes -->
                        <div class="bg-slate-700/30 border border-slate-600 rounded-2xl p-6">
                            <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                                <span class="text-2xl">⚙️</span>
                                {{ translate_inc('settings') }}
                            </h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                                    <select wire:model="status" 
                                        class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                        <option value="active">{{ translate_inc('active') }}</option>
                                        <option value="inactive">{{ translate_inc('inactive') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-white mb-2 font-semibold">{{ translate_inc('attributes') }}</label>
                                    <input wire:model="product_attributes" type="text" placeholder='{"color":"red","size":"large"}'
                                        class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                    <p class="text-xs text-slate-400 mt-1">{{ translate_inc('json_format') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4 sticky bottom-0 bg-slate-800/95 backdrop-blur-sm py-4 -mb-4 rounded-b-3xl">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 via-pink-500 to-blue-500 hover:from-purple-600 hover:via-pink-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg hover:shadow-2xl transform hover:scale-105 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 transform hover:scale-105 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>