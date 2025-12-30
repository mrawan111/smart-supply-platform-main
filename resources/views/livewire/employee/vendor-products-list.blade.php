<div class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 p-6">
    <!-- Header with Statistics -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">🎨 {{ translate_inc('product_variants') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_product_variants') }}</p>
            </div>
            <div class="text-6xl">📦</div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('total_variants') }}</p>
                        <p class="text-3xl font-bold text-white">{{ $statistics['total_variants'] }}</p>
                    </div>
                    <div class="text-4xl">📊</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('active') }}</p>
                        <p class="text-3xl font-bold text-green-300">{{ $statistics['active_variants'] }}</p>
                    </div>
                    <div class="text-4xl">✅</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('inactive') }}</p>
                        <p class="text-3xl font-bold text-red-300">{{ $statistics['inactive_variants'] }}</p>
                    </div>
                    <div class="text-4xl">⛔</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('total_value') }}</p>
                        <p class="text-3xl font-bold text-yellow-300">{{ number_format($statistics['total_value'], 2) }}</p>
                    </div>
                    <div class="text-4xl">💰</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-4">
            <!-- Search -->
            <div class="lg:col-span-1">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_variants') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Product Filter -->
            <div>
                <select wire:model.live="filter_product" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_products') }}</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ localize($product->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filter_status" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_status') }}</option>
                    <option value="active">{{ translate_inc('active') }}</option>
                    <option value="inactive">{{ translate_inc('inactive') }}</option>
                </select>
            </div>

            <!-- Add Button -->
            <div>
                <button wire:click="openModal" 
                    class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_variant') }}
                </button>

                
            </div>
              <div>
         <a href="/employee/products/import" wire:navigate
   class="w-full bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2"
   aria-label="Import products">
  <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
       stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="false">
    <title>Import</title>
    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
    <polyline points="7 10 12 5 17 10"></polyline>
    <line x1="12" y1="5" x2="12" y2="17"></line>
  </svg>
  {{ translate_inc('import') }}
</a>


                
            </div>


        </div>

        <!-- Quick Actions -->
        <div class="flex flex-wrap gap-3">
            <button wire:click="resetFilters" 
                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 border border-red-500/50 rounded-xl px-4 py-2 text-sm transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                {{ translate_inc('reset_filters') }}
            </button>
            <button wire:click="export" 
                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 border border-green-500/50 rounded-xl px-4 py-2 text-sm transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ translate_inc('export') }}
            </button>
            {{-- import --}}
  <a     href="/employee/products/import"  wire:navigate
                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 border border-red-500/50 rounded-xl px-4 py-2 text-sm transition flex items-center gap-2">
            
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
       stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="false">
    <title>Import</title>
    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
    <polyline points="7 10 12 5 17 10"></polyline>
    <line x1="12" y1="5" x2="12" y2="17"></line>
  </svg>
                {{ translate_inc('import') }}
         
            </a>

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
    @if(count($selectedItems) > 0)
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-4 mb-6 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-white font-bold text-lg">
                    ✓ {{ count($selectedItems) }} {{ translate_inc('items_selected') }}
                </div>
                <div class="flex flex-wrap gap-3">
                    <button wire:click="bulkUpdateStatus('active')" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ translate_inc('activate') }}
                    </button>
                    <button wire:click="bulkUpdateStatus('inactive')" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ translate_inc('deactivate') }}
                    </button>
                    <button wire:click="bulkDelete" wire:confirm="{{ translate_inc('confirm_bulk_delete') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        {{ translate_inc('delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Select All Bar -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-4 mb-4 shadow-xl">
        <label class="flex items-center text-white cursor-pointer">
            <input type="checkbox" wire:model.live="selectAll" class="w-5 h-5 mr-3 rounded text-purple-500 focus:ring-purple-500">
            <span class="font-semibold">{{ translate_inc('select_all') }} ({{ $productChildren->total() }} {{ translate_inc('items') }})</span>
        </label>
    </div>

    <!-- Product Children Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($productChildren as $item)
            @php
                $name = is_string($item->name) ? json_decode($item->name, true) : $item->name;
                $productName = is_string($item->product?->product_name) ? json_decode($item->product?->product_name, true) : $item->product?->product_name;
                $finalPrice = $item->price - $item->discount;
                $discountPercent = $item->price > 0 ? round(($item->discount / $item->price) * 100) : 0;
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-300 {{ $item->status === 'inactive' ? 'opacity-60' : '' }}">
                <!-- Checkbox -->
                <div class="absolute top-4 left-4 z-10">
                    <input type="checkbox" wire:model.live="selectedItems" value="{{ $item->id }}" 
                        class="w-6 h-6 rounded text-purple-500 focus:ring-purple-500 bg-slate-700 border-slate-600">
                </div>

                <!-- Status Badge -->
                <div class="absolute top-4 right-4 z-10">
                    @if($item->status === 'active')
                        <span class="bg-green-500/80 text-white px-3 py-1 rounded-full text-xs font-bold backdrop-blur-sm">
                            ✓ {{ translate_inc('active') }}
                        </span>
                    @else
                        <span class="bg-red-500/80 text-white px-3 py-1 rounded-full text-xs font-bold backdrop-blur-sm">
                            ⊘ {{ translate_inc('inactive') }}
                        </span>
                    @endif
                </div>

                <!-- Image -->
                {{-- <div class="relative h-56 bg-slate-700"> --}}
                    {{-- @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ localize($name) }}" 
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-6xl">
                            🎨
                        </div>
                    @endif --}}
                    
                    @if($item->discount > 0)
                        <div class="absolute bottom-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            -{{ $discountPercent }}%
                        </div>
                    @endif
                {{-- </div> --}}

                <!-- Content -->
                <div class="p-6">
                    <!-- Parent Product -->
                    <p class="text-purple-400 text-sm mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        {{ localize($productName) }}
                    </p>

                    <!-- Variant Name -->
                    <h3 class="text-xl font-bold text-white mb-2">{{ localize($name)??localize($item->product?->name) }}</h3>

                    <!-- SKU & Unit -->
                    <div class="flex items-center gap-3 text-sm text-slate-400 mb-3">
                        @if($item->sku)
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                {{ $item->sku }}
                            </span>
                        @endif
                        @if($item->unit)
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                </svg>
                                {{ $item->unit }}
                            </span>
                        @endif
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        @if($item->discount > 0)
                            <div class="flex items-center gap-3">
                                <span class="text-2xl font-bold text-green-400">{{ number_format($finalPrice, 2) }}</span>
                                <span class="text-lg text-slate-400 line-through">{{ number_format($item->price, 2) }}</span>
                            </div>
                            <p class="text-xs text-green-300">{{ translate_inc('save') }} {{ number_format($item->discount, 2) }}</p>
                        @else
                            <span class="text-2xl font-bold text-white">{{ number_format($item->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="grid grid-cols-2 gap-2">
                        <button wire:click="toggleStatus({{ $item->id }})" 
                            class="px-3 py-2 rounded-xl transition duration-300 text-sm flex items-center justify-center gap-1 {{ $item->status === 'active' ? 'bg-orange-500/20 hover:bg-orange-500/30 text-orange-300' : 'bg-green-500/20 hover:bg-green-500/30 text-green-300' }}">
                            @if($item->status === 'active')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @endif
                        </button>
                        {{-- <button wire:click="duplicate({{ $item->id }})" 
                            class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-3 py-2 rounded-xl transition duration-300 text-sm flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </button> --}}
                        <button wire:click="edit({{ $item->id }})" 
                            class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-3 py-2 rounded-xl transition duration-300 text-sm flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $item->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-2 rounded-xl transition duration-300 text-sm flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">🎨</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_variants_found') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $productChildren->links() }}
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_variant') : translate_inc('add_new_variant') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Parent Product -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('parent_product') }} *</label>
                        <select wire:model="product_id" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ localize($product->name) }}</option>
                            @endforeach
                        </select>
                        @error('product_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Names -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('name_ar') }} *</label>
                            <input wire:model="name_ar" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('name_en') }} *</label>
                            <input wire:model="name_en" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Price & Discount -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('price') }} *</label>
                            <input wire:model="price" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('price') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('discount') }}</label>
                            <input wire:model="discount" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('discount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- SKU & Unit -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('sku') }}</label>
                            <input wire:model="sku" type="text"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('sku') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('unit') }}</label>
                            <input wire:model="unit" type="text" placeholder="kg, piece, box..."
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('unit') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Image -->
                    {{-- <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('image') }}</label>
                        <input wire:model="image" type="file" accept="image/*"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('image') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        
                        @if($existing_image)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $existing_image) }}" alt="Current" class="w-32 h-32 object-cover rounded-xl">
                            </div>
                        @endif
                    </div> --}}

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }} *</label>
                        <select wire:model="status"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="active">{{ translate_inc('active') }}</option>
                            <option value="inactive">{{ translate_inc('inactive') }}</option>
                        </select>
                        @error('status') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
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
</div>