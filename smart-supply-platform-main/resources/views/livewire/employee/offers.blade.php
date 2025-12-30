<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('offers_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_special_offers') }}</p>
            </div>
            <div class="text-6xl">🎁</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_offers') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filter_status" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_statuses') }}</option>
                    <option value="active">{{ translate_inc('active') }}</option>
                    <option value="inactive">{{ translate_inc('inactive') }}</option>
                    <option value="expired">{{ translate_inc('expired') }}</option>
                    <option value="draft">{{ translate_inc('draft') }}</option>
                </select>
            </div>

            <!-- Branch Filter -->
            <div>
                <select wire:model.live="filter_branch" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ localize($branch->name) }} ({{ $branch->branche_number }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Add Button -->
            <div class="lg:col-span-2">
                <button wire:click="openModal" 
                    class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_offer') }}
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!-- Offers List -->
    <div class="space-y-4">
        @forelse($offers as $offer)
            @php
                $title = is_string($offer->title) ? json_decode($offer->title, true) : $offer->title;
                $description = is_string($offer->description) ? json_decode($offer->description, true) : $offer->description;
                $isActive = $offer->status === 'active';
                $isExpired = $offer->status === 'expired';
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 {{ $isActive ? 'border-2 border-green-500' : '' }} {{ $isExpired ? 'border-2 border-red-500' : '' }}">
                <div class="flex gap-6">
                    <!-- Offer Image -->
                    <div class="flex-shrink-0">
                        @if($offer->image)
                            <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ localize($title) }}" 
                                class="w-40 h-40 object-cover rounded-xl border-2 border-slate-600">
                        @else
                            <div class="w-40 h-40 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-6xl">
                                🎁
                            </div>
                        @endif
                    </div>

                    <!-- Offer Info -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="text-2xl font-bold text-white mb-1">{{ localize($title) ?? translate_inc('not_specified') }}</h3>
                                @if($description)
                                    <p class="text-slate-300 text-sm mb-2">{{ localize($description) }}</p>
                                @endif
                            </div>
                            
                            <div class="flex gap-2">
                                @if($offer->status === 'active')
                                    <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('active') }}</span>
                                @elseif($offer->status === 'inactive')
                                    <span class="bg-gray-500/20 text-gray-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('inactive') }}</span>
                                @elseif($offer->status === 'expired')
                                    <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('expired') }}</span>
                                @else
                                    <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('draft') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Discount Info -->
                        <div class="flex gap-4 mb-3">
                            @if($offer->discount_percentage)
                                <div class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-xl">
                                    <span class="text-2xl font-bold">{{ $offer->discount_percentage }}%</span>
                                    <span class="text-sm ml-2">{{ translate_inc('discount') }}</span>
                                </div>
                            @endif
                            @if($offer->discount_amount)
                                <div class="bg-blue-500/20 text-blue-300 px-4 py-2 rounded-xl">
                                    <span class="text-2xl font-bold">{{ number_format($offer->discount_amount, 2) }}</span>
                                    <span class="text-sm ml-2">{{ translate_inc('currency') }}</span>
                                </div>
                            @endif
                            @if($offer->min_order_amount)
                                <div class="bg-yellow-500/20 text-yellow-300 px-4 py-2 rounded-xl text-sm">
                                    {{ translate_inc('min_order') }}: {{ number_format($offer->min_order_amount, 2) }}
                                </div>
                            @endif
                            {{-- total_price --}}

                                @if($offer->total_price)
                                <div class="bg-yellow-500/20 text-yellow-300 px-4 py-2 rounded-xl text-sm">
                                    {{ translate_inc('total_price') }}: {{ number_format($offer->total_price, 2) }}
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="grid grid-cols-3 gap-3 text-sm mb-4">
                            @if($offer->start_date)
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>📅</span>
                                    <span>{{ translate_inc('start') }}: {{ $offer->start_date }}</span>
                                </div>
                            @endif
                            @if($offer->end_date)
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>⏰</span>
                                    <span>{{ translate_inc('end') }}: {{ $offer->end_date }}</span>
                                </div>
                            @endif
                            @if($offer->branch)
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>📍</span>
                                    <span>{{ localize($offer->branch->name) }}
({{ $offer->branch?->branche_number }})

                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Products Count -->
                        <div class="mb-4">
                            <span class="text-slate-400">{{ translate_inc('products_count') }}: </span>
                            <span class="text-white font-bold">{{ $offer->productChildren->count() }}</span>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 flex-wrap">
                            @if($offer->status !== 'active')
                                <button wire:click="activate({{ $offer->id }})" 
                                    class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ translate_inc('activate') }}
                                </button>
                            @else
                                <button wire:click="deactivate({{ $offer->id }})" 
                                    class="bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ translate_inc('deactivate') }}
                                </button>
                            @endif
                            
                            <button wire:click="edit({{ $offer->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ translate_inc('edit') }}
                            </button>
                            
                            <button wire:click="delete({{ $offer->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_offer') }}"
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
                <div class="text-6xl mb-4">🎁</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_offers') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $offers->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50 overflow-y-auto">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-6xl w-full max-h-[90vh] overflow-y-auto shadow-2xl my-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_offer') : translate_inc('add_new_offer') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Title Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_ar') }} *</label>
                            <input wire:model="title_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_en') }} *</label>
                            <input wire:model="title_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description_ar" rows="2"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="2"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                    </div>

                    <!-- Discount & Min Order -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('discount_percentage') }} (%)</label>
                            <input wire:model="discount_percentage" type="number" step="0.01" min="0" max="100"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('discount_percentage') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('discount_amount') }}</label>
                            <input wire:model="discount_amount" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('discount_amount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('min_order_amount') }}</label>
                            <input wire:model="min_order_amount" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('min_order_amount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
 <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('total_price') }}</label>
                            <input wire:model="total_price" type="number" step="0.01" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('total_price') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        
                    </div>

                    <!-- Dates, Status, Branch -->
                    <div class="grid grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('start_date') }}</label>
                            <input wire:model="start_date" type="date"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('start_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('end_date') }}</label>
                            <input wire:model="end_date" type="date"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('end_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                            <select wire:model="status" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="draft">{{ translate_inc('draft') }}</option>
                                <option value="active">{{ translate_inc('active') }}</option>
                                <option value="inactive">{{ translate_inc('inactive') }}</option>
                                <option value="expired">{{ translate_inc('expired') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                            <select wire:model="branch_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('all_branches') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('offer_image') }}</label>
                        <input wire:model="image" type="file" accept="image/*"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('image') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        
                        <div class="flex gap-4 mt-2">
                            @if($isEdit && $existing_image)
                                <img src="{{ asset('storage/' . $existing_image) }}" alt="Current" class="w-24 h-24 object-cover rounded-lg border-2 border-slate-600">
                            @endif
                            
                            @if($image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-24 h-24 object-cover rounded-lg border-2 border-purple-500">
                            @endif
                        </div>
                    </div>

                    <!-- Meta -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('meta') }}</label>
                        <input wire:model="meta" type="text" placeholder='{"key":"value"}'
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <!-- Product Children Selection (Grouped by Parent Product) -->
                    <div class="mb-6">
                        <h4 class="text-xl font-bold text-white mb-4">{{ translate_inc('select_products') }}</h4>
                        <div class="space-y-4 max-h-96 overflow-y-auto bg-slate-700/30 rounded-xl p-4">
    @forelse($productChildren as $productId => $children)
        @php
            $parentProduct = $children->first()?->product;
            if (!$parentProduct) continue;
            
            $parentName = is_string($parentProduct->name) 
                ? json_decode($parentProduct->name, true) 
                : $parentProduct->name;
        @endphp
        
        {{-- Parent Product Header --}}
        <div class="bg-slate-700/70 rounded-xl p-3 mb-2">
            <div class="flex items-center gap-3">
                @if($parentProduct->image)
                    <img 
                        src="{{ asset('storage/' . $parentProduct->image) }}" 
                        alt="{{ localize($parentName) }}" 
                        class="w-12 h-12 object-cover rounded-lg"
                        loading="lazy"
                    >
                @else
                    <div class="w-12 h-12 bg-slate-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                
                <div class="flex-1">
                    <h5 class="text-white font-bold">{{ localize($parentName) }}</h5>
                    <p class="text-slate-400 text-sm">
                        {{ $children->count() }} {{ translate_inc('variants') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Product Variants Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 ml-4">
            @foreach($children as $child)
                @php
                    $childName = is_string($child->name) 
                        ? json_decode($child->name, true) 
                        : $child->name;
                    $isSelected = isset($selected_product_children[$child->id]);
                @endphp
                
                <div class="bg-slate-700/50 rounded-xl p-4 transition-all duration-200 hover:bg-slate-700/70 {{ $isSelected ? 'ring-2 ring-purple-500 shadow-lg shadow-purple-500/20' : '' }}">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            wire:click="toggleProductChild({{ $child->id }})"
                            {{ $isSelected ? 'checked' : '' }}
                            class="mt-1 w-4 h-4 text-purple-600 bg-slate-600 border-slate-500 rounded focus:ring-purple-500 focus:ring-2"
                        >
                        
                        <div class="flex-1 min-w-0">
                            {{-- Variant Header --}}
                            <div class="flex items-center gap-3 mb-2">
                                @if($child->image)
                                    <img 
                                        src="{{ asset('storage/' . $child->image) }}" 
                                        alt="{{ localize($childName) }}" 
                                        class="w-12 h-12 object-cover rounded-lg flex-shrink-0"
                                        loading="lazy"
                                    >
                                @endif
                                
                                <div class="flex-1 min-w-0">
                                    <p class="text-white font-semibold truncate">
                                        {{ localize($childName) ?? localize($parentName) }}
                                    </p>
                                    
                                    {{-- Price Information --}}
                                    <div class="flex items-center gap-2 text-sm mt-1">
                                        <span class="text-slate-300 font-medium">
                                            {{ number_format($child->price, 2) }} {{ translate_inc('currency') }}
                                        </span>
                                        @if($child->discount > 0)
                                            <span class="text-green-400 bg-green-500/10 px-2 py-0.5 rounded-full text-xs">
                                                -{{ number_format($child->discount, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                    
                                    {{-- Additional Info --}}
                                    <div class="flex flex-wrap gap-2 mt-1">
                                        @if($child->sku)
                                            <span class="text-slate-500 text-xs bg-slate-800/50 px-2 py-0.5 rounded">
                                                SKU: {{ $child->sku }}
                                            </span>
                                        @endif
                                        @if($child->unit)
                                            <span class="text-slate-500 text-xs bg-slate-800/50 px-2 py-0.5 rounded">
                                                {{ translate_inc('unit') }}: {{ $child->unit }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Discount Inputs (shown when selected) --}}
                            @if($isSelected)
                                <div class="grid grid-cols-3 gap-2 mt-3 pt-3 border-t border-slate-600">
                                    <div>
                                        <label class="block text-slate-400 text-xs mb-1">
                                            {{ translate_inc('discount') }} %
                                        </label>
                                        <input 
                                            wire:model="product_discounts.{{ $child->id }}.percentage" 
                                            type="number" 
                                            step="0.01" 
                                            min="0" 
                                            max="100"
                                            placeholder="0.00"
                                            class="w-full bg-slate-600 text-white text-sm border border-slate-500 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-slate-400 text-xs mb-1">
                                            {{ translate_inc('discount_amount') }}
                                        </label>
                                        <input 
                                            wire:model="product_discounts.{{ $child->id }}.amount" 
                                            type="number" 
                                            step="0.01" 
                                            min="0"
                                            placeholder="0.00"
                                            class="w-full bg-slate-600 text-white text-sm border border-slate-500 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-slate-400 text-xs mb-1">
                                            {{ translate_inc('custom_price') }}
                                        </label>
                                        <input 
                                            wire:model="product_discounts.{{ $child->id }}.custom_price" 
                                            type="number" 
                                            step="0.01" 
                                            min="0"
                                            placeholder="0.00"
                                            class="w-full bg-slate-600 text-white text-sm border border-slate-500 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        >
                                    </div>
                                </div>
                            @endif
                        </div>
                    </label>
                </div>
            @endforeach
        </div>
    @empty
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto text-slate-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <p class="text-slate-400">{{ translate_inc('no_products_available') }}</p>
        </div>
    @endforelse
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
</div>