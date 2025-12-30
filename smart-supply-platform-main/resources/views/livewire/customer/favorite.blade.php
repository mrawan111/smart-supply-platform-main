<div>
    <main class="px-4 lg:px-8 py-8">
        <div class="animate-slide-in">
            <!-- Page Title -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-gradient-to-br from-pink-600 to-red-600 rounded-xl shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-gray-900">{{ translate_inc('wishlist') }} ❤️</h2>
                            <p class="text-gray-600">{{ translate_inc('you_have') }} {{ $wishlistCount }} {{ translate_inc('favorite_items') }}</p>
                        </div>
                    </div>
                    
                    @if(!$wishlistItems->isEmpty())
                        <div class="flex gap-3">
                            <button wire:click="addAllToCart" 
                                    class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                {{ translate_inc('add_all_to_cart') }}
                            </button>
                            <button wire:click="clearWishlist" 
                                    wire:confirm="{{ translate_inc('confirm_clear_wishlist') }}"
                                    class="px-4 py-2 bg-red-100 text-red-700 rounded-xl font-bold hover:bg-red-200 transition-all">
                                {{ translate_inc('clear_all') }}
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            @if($wishlistItems->isEmpty())
                <!-- Empty Wishlist -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 text-center">
                    <div class="mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">{{ translate_inc('wishlist_is_empty') }}</h3>
                    <p class="text-gray-600 mb-6">{{ translate_inc('add_items_to_wishlist_message') }}</p>
                    <a  wire:navigate  href="{{ route('customer.products') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pink-600 to-red-600 text-white rounded-xl font-bold hover:shadow-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        {{ translate_inc('browse_products') }}
                    </a>
                </div>
            @else
                <!-- Filter Tabs -->
                <div class="mb-8 flex gap-3 overflow-x-auto custom-scrollbar pb-2">
                    <button wire:click="filterByCategory('all')"
                            class="px-6 py-3 {{ $selectedCategory === 'all' ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }} rounded-xl font-bold transition-all whitespace-nowrap">
                        {{ translate_inc('all') }} ({{ $wishlistCount }})
                    </button>
                    {{-- @foreach($categoriesWithCount as $category)
                        <button wire:click="filterByCategory({{ $category['id'] }})"
                                class="px-6 py-3 {{ $selectedCategory == $category['id'] ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }} rounded-xl font-bold transition-all whitespace-nowrap">
                            {{ localize($category['name']) }} ({{ $category['count'] }})
                        </button>
                    @endforeach --}}
                </div>

                <!-- Wishlist Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($wishlistItems as $item)
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift">
                            <div class="relative cursor-pointer" wire:click="viewProduct({{ $item->stock_id }}, {{ $item->product_id }})">
                                <!-- Product Image -->
                                <div class="h-48 bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center p-6">
                                    @if($item->product_image)
                                        <img src="{{ url_storage($item->product_image) }}" 
                                             alt="{{ localize($item->product_name) }}"
                                             class="w-full h-full object-contain">
                                    @else
                                        <svg class="w-32 h-32 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    @endif
                                </div>
                                
                                <!-- Heart Button -->
                                <button wire:click.stop="removeFromWishlist({{ $item->id }})" 
                                        class="absolute top-3 left-3 p-2 bg-white rounded-full shadow-md hover:bg-red-50 transition-all animate-pulse-heart">
                                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                </button>
                                
                                <!-- Stock Status Badge -->
                                <span class="absolute top-3 right-3 px-3 py-1 {{ $item->stock_status === 'IN_STOCK' ? 'bg-green-500' : ($item->stock_status === 'LOW_STOCK' ? 'bg-yellow-500' : 'bg-red-500') }} text-white text-xs font-bold rounded-full">
                                    {{ translate_inc($item->stock_status) }}
                                </span>
                            </div>

                            <!-- Product Details -->
                            <div class="p-5">
                                <!-- Category Badge -->
                                @if($item->category_name)
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">
                                            {{ localize($item->category_name) }}
                                        </span>
                                        @if($item->brand_name)
                                            <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-semibold">
                                                {{ localize($item->brand_name) }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Product Name -->
                                <h3 class="text-lg font-black text-gray-900 mb-1 cursor-pointer hover:text-purple-600 transition-colors" 
                                    wire:click="viewProduct({{ $item->stock_id }}, {{ $item->product_id }})">
                                    {{ localize($item->product_name) }}
                                </h3>

                                <!-- Product Description -->
                                @if($item->product_description)
                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ localize($item->product_description) }}</p>
                                @endif

                                <!-- Rating -->
                                @if($item->rating > 0)
                                    <div class="flex items-center gap-1 mb-3">
                                        <span class="text-yellow-500 text-sm">
                                            @for($i = 1; $i <= 5; $i++)
                                                {{ $i <= round($item->rating) ? '★' : '☆' }}
                                            @endfor
                                        </span>
                                        <span class="text-xs text-gray-500">({{ $item->reviews_count }})</span>
                                    </div>
                                @endif

                                <!-- Price Section -->
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        @if($item->has_discount)
                                            <span class="text-xs text-gray-500 line-through">
                                                {{ number_format($item->price_before_discount, 2) }} {{ translate_inc('currency') }}
                                            </span>
                                        @endif
                                        <span class="text-2xl font-black {{ $item->has_discount ? 'text-red-600' : 'text-blue-600' }} block">
                                            {{ number_format($item->product_price, 2) }} {{ translate_inc('currency') }}
                                        </span>
                                    </div>
                                    @if($item->has_discount)
                                        <span class="px-2 py-1 bg-red-100 text-red-600 text-xs font-bold rounded">
                                            {{ translate_inc('save') }} {{ number_format($item->discount_percentage, 0) }}%
                                        </span>
                                    @endif
                                </div>

                                <!-- Add to Cart Button -->
                                <button wire:click="addToCartFromWishlist({{ $item->id }}, false)" 
                                        {{ $item->stock_status === 'OUT_OF_STOCK' ? 'disabled' : '' }}
                                        class="w-full px-4 py-3 {{ $item->stock_status === 'OUT_OF_STOCK' ? 'bg-gray-300 cursor-not-allowed' : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:shadow-xl' }} text-white rounded-xl font-bold transition-all flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    {{ $item->stock_status === 'OUT_OF_STOCK' ? translate_inc('out_of_stock') : translate_inc('add_to_cart') }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Continue Shopping Banner -->
                <div class="mt-8 bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-dashed border-purple-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-purple-100 rounded-xl">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900">{{ translate_inc('looking_for_more') }}</h4>
                                <p class="text-sm text-gray-600">{{ translate_inc('explore_more_products') }}</p>
                            </div>
                        </div>
                        <a  wire:navigate  href="{{ route('customer.products') }}" 
                           class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all">
                            {{ translate_inc('browse_products') }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <style>
        @keyframes pulse-heart {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .animate-pulse-heart:hover {
            animation: pulse-heart 0.6s ease-in-out;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #9333ea, #ec4899);
            border-radius: 10px;
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</div>