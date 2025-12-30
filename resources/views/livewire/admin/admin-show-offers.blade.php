<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Back Button & Header -->
    <div class="mb-6">
        <a href="{{ url('/admin/offers') }}" class="inline-flex items-center gap-2 bg-slate-800/40 backdrop-blur-lg text-white px-4 py-2 rounded-xl hover:bg-slate-700/40 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            {{ translate_inc('back_to_offers') }}
        </a>
    </div>

    @php
        $title = is_string($offer->title) ? json_decode($offer->title, true) : $offer->title;
        $description = is_string($offer->description) ? json_decode($offer->description, true) : $offer->description;
    @endphp

    <!-- Main Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <h1 class="text-4xl font-bold text-white">{{ localize($title) ?? translate_inc('not_specified') }}</h1>
                    @if($offer->status === 'active')
                        <span class="bg-green-500/30 text-green-100 px-4 py-1 rounded-full text-sm font-medium border border-green-400">
                            ✓ {{ translate_inc('active') }}
                        </span>
                    @elseif($offer->status === 'inactive')
                        <span class="bg-gray-500/30 text-gray-100 px-4 py-1 rounded-full text-sm font-medium border border-gray-400">
                            ⏸ {{ translate_inc('inactive') }}
                        </span>
                    @elseif($offer->status === 'expired')
                        <span class="bg-red-500/30 text-red-100 px-4 py-1 rounded-full text-sm font-medium border border-red-400">
                            ⏰ {{ translate_inc('expired') }}
                        </span>
                    @else
                        <span class="bg-yellow-500/30 text-yellow-100 px-4 py-1 rounded-full text-sm font-medium border border-yellow-400">
                            📝 {{ translate_inc('draft') }}
                        </span>
                    @endif
                </div>
                @if($description)
                    <p class="text-xl text-white/90 mb-4">{{ localize($description) }}</p>
                @endif
                
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="bg-white/20 text-white px-4 py-2 rounded-full text-sm font-medium">
                        🏢 {{ localize($offer->organization?->name) ?? translate_inc('no_organization') }}
                    </span>
                    @if($offer->branch)
                        <span class="bg-white/20 text-white px-4 py-2 rounded-full text-sm font-medium">
                            📍 {{ localize($offer->branch->name) }} ({{ $offer->branch->branche_number }})
                        </span>
                    @endif
                </div>
            </div>
            <div class="text-6xl ml-4">🎁</div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Offer Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Offer Image -->
            @if($offer->image)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                    <h3 class="text-2xl font-bold text-white mb-4">{{ translate_inc('offer_image') }}</h3>
                    <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ localize($title) }}" 
                        class="w-full h-96 object-cover rounded-xl border-2 border-slate-600">
                </div>
            @endif

            <!-- Products in Offer -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-white">{{ translate_inc('products_in_offer') }}</h3>
                    <span class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-full text-sm font-medium">
                        {{ $offer->productChildren->count() }} {{ translate_inc('products') }}
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($offer->productChildren as $index => $child)
                        @php
                            $childName = is_string($child->name) ? json_decode($child->name, true) : $child->name;
                            $productName = is_string($child->product?->name) ? json_decode($child->product->name, true) : $child->product?->name;
                            $calculatedPrice = $this->calculateProductPrice($child);
                            $originalPrice = $child->price * ($child->pivot->custom_qty ?? 1);
                            $discount = $originalPrice - $calculatedPrice;
                        @endphp
                        
                        <div class="bg-slate-700/50 rounded-xl p-5 hover:bg-slate-700/70 transition">
                            <div class="flex gap-4">
                                <!-- Product Image -->
                                <div class="flex-shrink-0">
                                    @if($child->image)
                                        <img src="{{ asset('storage/' . $child->image) }}" alt="{{ localize($childName) }}" 
                                            class="w-24 h-24 object-cover rounded-lg border-2 border-slate-600">
                                    @else
                                        <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-3xl">
                                            📦
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <span class="bg-blue-500/20 text-blue-300 px-2 py-1 rounded text-xs font-medium">#{{ $index + 1 }}</span>
                                            <h4 class="text-white font-bold text-lg mt-1">
                                                {{ localize($childName) ?? localize($productName) }}
                                            </h4>
                                            @if($child->product)
                                                <p class="text-slate-400 text-sm">{{ translate_inc('parent_product') }}: {{ localize($productName) }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            @if($discount > 0)
                                                <p class="text-slate-400 text-sm line-through">{{ number_format($originalPrice, 2) }}</p>
                                            @endif
                                            <p class="text-green-400 font-bold text-xl">{{ number_format($calculatedPrice, 2) }}</p>
                                        </div>
                                    </div>

                                    <!-- Product Attributes -->
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3">
                                        <div class="bg-slate-600/50 rounded-lg p-2">
                                            <p class="text-slate-400 text-xs">{{ translate_inc('quantity') }}</p>
                                            <p class="text-white font-semibold">{{ $child->pivot->custom_qty ?? 1 }}</p>
                                        </div>
                                        <div class="bg-slate-600/50 rounded-lg p-2">
                                            <p class="text-slate-400 text-xs">{{ translate_inc('unit_price') }}</p>
                                            <p class="text-white font-semibold">{{ number_format($child->price, 2) }}</p>
                                        </div>
                                        @if($child->pivot->custom_discount_percentage)
                                            <div class="bg-purple-500/20 rounded-lg p-2">
                                                <p class="text-purple-300 text-xs">{{ translate_inc('discount') }}</p>
                                                <p class="text-purple-300 font-semibold">{{ $child->pivot->custom_discount_percentage }}%</p>
                                            </div>
                                        @endif
                                        @if($child->pivot->custom_discount_amount)
                                            <div class="bg-blue-500/20 rounded-lg p-2">
                                                <p class="text-blue-300 text-xs">{{ translate_inc('discount_amount') }}</p>
                                                <p class="text-blue-300 font-semibold">{{ number_format($child->pivot->custom_discount_amount, 2) }}</p>
                                            </div>
                                        @endif
                                        @if($child->pivot->custom_price)
                                            <div class="bg-green-500/20 rounded-lg p-2">
                                                <p class="text-green-300 text-xs">{{ translate_inc('custom_price') }}</p>
                                                <p class="text-green-300 font-semibold">{{ number_format($child->pivot->custom_price, 2) }}</p>
                                            </div>
                                        @endif
                                        @if($discount > 0)
                                            <div class="bg-red-500/20 rounded-lg p-2">
                                                <p class="text-red-300 text-xs">{{ translate_inc('total_discount') }}</p>
                                                <p class="text-red-300 font-semibold">{{ number_format($discount, 2) }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-slate-700/50 rounded-xl p-8 text-center">
                            <div class="text-5xl mb-3">📦</div>
                            <p class="text-gray-400">{{ translate_inc('no_products_in_offer') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column - Offer Info & Actions -->
        <div class="space-y-6">
            <!-- Offer Summary -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('offer_summary') }}</h3>
                
                <div class="space-y-4">
                    <!-- Discount Info -->
                    @if($offer->discount_percentage)
                        <div class="bg-purple-500/20 rounded-xl p-4 border-2 border-purple-500">
                            <p class="text-purple-300 text-sm mb-1">{{ translate_inc('discount_percentage') }}</p>
                            <p class="text-white text-3xl font-bold">{{ $offer->discount_percentage }}%</p>
                        </div>
                    @endif
                    
                    @if($offer->discount_amount)
                        <div class="bg-blue-500/20 rounded-xl p-4 border-2 border-blue-500">
                            <p class="text-blue-300 text-sm mb-1">{{ translate_inc('discount_amount') }}</p>
                            <p class="text-white text-3xl font-bold">{{ number_format($offer->discount_amount, 2) }}</p>
                        </div>
                    @endif

                    <!-- Total Discount -->
                    @if($totalDiscount > 0)
                        <div class="bg-red-500/20 rounded-xl p-4 border-2 border-red-500">
                            <p class="text-red-300 text-sm mb-1">{{ translate_inc('total_discount_value') }}</p>
                            <p class="text-white text-3xl font-bold">{{ number_format($totalDiscount, 2) }}</p>
                        </div>
                    @endif

                    <!-- Total Price -->
                    <div class="bg-green-500/20 rounded-xl p-4 border-2 border-green-500">
                        <p class="text-green-300 text-sm mb-1">{{ translate_inc('offer_total_price') }}</p>
                        <p class="text-white text-3xl font-bold">{{ number_format($totalPrice, 2) }}</p>
                    </div>

                    @if($offer->min_order_amount)
                        <div class="bg-yellow-500/20 rounded-xl p-4">
                            <p class="text-yellow-300 text-sm mb-1">{{ translate_inc('min_order_amount') }}</p>
                            <p class="text-white text-xl font-bold">{{ number_format($offer->min_order_amount, 2) }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Dates -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('offer_period') }}</h3>
                
                <div class="space-y-3">
                    @if($offer->start_date)
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-500/20 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('start_date') }}</p>
                                <p class="text-white font-semibold">{{ $offer->start_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($offer->end_date)
                        <div class="flex items-center gap-3">
                            <div class="bg-red-500/20 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('end_date') }}</p>
                                <p class="text-white font-semibold">{{ $offer->end_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!$offer->start_date && !$offer->end_date)
                        <p class="text-slate-400 text-center py-4">{{ translate_inc('no_date_restrictions') }}</p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('actions') }}</h3>
                
                <div class="space-y-3">
                    @if($offer->status !== 'active')
                        <button wire:click="changeStatus('active')" 
                            class="w-full bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ translate_inc('activate_offer') }}
                        </button>
                    @else
                        <button wire:click="changeStatus('inactive')" 
                            class="w-full bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ translate_inc('deactivate_offer') }}
                        </button>
                    @endif

                   

                    <button wire:click="confirmDelete" 
                        class="w-full bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-3 rounded-xl transition duration-300 flex items-center justify-center gap-2 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        {{ translate_inc('delete_offer') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Change Confirmation Modal -->
    @if($showStatusChangeModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-md w-full shadow-2xl">
                <div class="text-center mb-6">
                    <div class="text-6xl mb-4">⚠️</div>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('confirm_status_change') }}</h3>
                    <p class="text-slate-300">{{ translate_inc('change_offer_status_to') }} <span class="font-bold text-white">{{ translate_inc($newStatus) }}</span>?</p>
                </div>
                
                <div class="flex gap-3">
                    <button wire:click="confirmStatusChange" 
                        class="flex-1 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl transition duration-300 font-semibold">
                        {{ translate_inc('confirm') }}
                    </button>
                    <button wire:click="$set('showStatusChangeModal', false)" 
                        class="flex-1 bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl transition duration-300 font-semibold">
                        {{ translate_inc('cancel') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-md w-full shadow-2xl">
                <div class="text-center mb-6">
                    <div class="text-6xl mb-4">🗑️</div>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('confirm_delete') }}</h3>
                    <p class="text-slate-300">{{ translate_inc('delete_offer_warning') }}</p>
                </div>
                
                <div class="flex gap-3">
                    <button wire:click="deleteOffer" 
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl transition duration-300 font-semibold">
                        {{ translate_inc('delete') }}
                    </button>
                    <button wire:click="$set('showDeleteModal', false)" 
                        class="flex-1 bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl transition duration-300 font-semibold">
                        {{ translate_inc('cancel') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>