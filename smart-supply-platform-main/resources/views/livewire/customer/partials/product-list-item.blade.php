<!-- Product List Item Component -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift cursor-pointer">
    <div class="flex flex-col md:flex-row">
        <!-- Product Image -->
        <div class="relative md:w-64 flex-shrink-0">
            <div class="h-64 md:h-full bg-gradient-to-br from-{{ $product->category_color ?? 'blue' }}-50 to-{{ $product->category_color ?? 'indigo' }}-50 flex items-center justify-center p-6">
                @if($product->product_image)
                    <img src="{{ url_storage($product->product_image) }}" 
                         alt="{{ localize($product->product_name) }}" 
                         class="w-full h-full object-contain">
                @else
                    <svg class="w-32 h-32 text-{{ $product->category_color ?? 'blue' }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                @endif
            </div>
            
            <!-- Stock Status Badge -->
            @if($product->stock_status === 'IN_STOCK')
                <span class="absolute top-3 right-3 px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">
                    {{ translate_inc('in_stock') }}
                </span>
            @elseif($product->stock_status === 'LOW_STOCK')
                <span class="absolute top-3 right-3 px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full">
                    {{ translate_inc('limited_quantity') }}
                </span>
            @else
                <span class="absolute top-3 right-3 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">
                    {{ translate_inc('out_of_stock') }}
                </span>
            @endif
            
            <!-- Wishlist Button -->
            {{-- <button   wire:click.prevent="addToWishlist('{{ $product->unique_row_id }}','{{ $product->product_id }}', 1)"  class="absolute top-3 left-3 p-2 bg-white rounded-full shadow-md hover:bg-red-50 transition-all">
                <svg class="w-5 h-5 text-gray-400 hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button> --}}


            <livewire:customer.section.add-wishlist 
                :stock-id="$product->unique_row_id" 
                :product-id="$product->product_id"
                button-class="absolute top-1 right-1 p-1 bg-white rounded-full shadow"
                icon-class="w-4 h-4"
                :key="'wish-'.$product->unique_row_id"
            />
            
        </div>
        
        <!-- Product Info -->
        <div class="flex-1 p-6 flex flex-col justify-between">
            <div>
                <!-- Category & Tags -->
                <div class="flex items-center gap-2 mb-3 flex-wrap">
                    @if($product->category_name)
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">
                            {{ localize($product->category_name) }}
                        </span>
                    @endif
                    
                    @if($product->is_feature)
                        <span class="px-2 py-1 bg-amber-100 text-amber-700 text-xs rounded-full font-semibold">
                            ⭐ {{ translate_inc('featured') }}
                        </span>
                    @endif
                    
                    @if($product->requires_prescription)
                        <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-semibold">
                            {{ translate_inc('requires_prescription') }}
                        </span>
                    @endif
                    
                    @if($product->has_discount)
                        <span class="px-2 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full">
                            🔥 {{ translate_inc('save') }} {{ number_format($product->discount_percentage, 0) }}%
                        </span>
                    @endif
                    
                    @if(isset($product->distance))
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">
                            📍 {{ number_format($product->distance, 1) }} {{ translate_inc('km') }}
                        </span>
                    @endif
                </div>
                
                <!-- Product Name -->
                <h3 class="text-2xl font-black text-gray-900 mb-2">{{ localize($product->product_name) }}</h3>
                
                <!-- Product Description -->
                @if($product->product_description)
                    <p class="text-gray-600 mb-3 line-clamp-2">{{ localize($product->product_description) }}</p>
                @endif
                
                <!-- Brand & SKU -->
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                    @if($product->brand_name)
                        <span>{{ translate_inc('brand') }}: <strong class="text-gray-700">{{ localize($product->brand_name) }}</strong></span>
                    @endif
                    @if($product->product_barcode)
                        <span>{{ translate_inc('sku') }}: <strong class="text-gray-700">{{ $product->product_barcode }}</strong></span>
                    @endif
                </div>
                
                <!-- Rating -->
                @if($product->average_rating)
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex items-center gap-1">
                            <span class="text-yellow-500 text-lg">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($product->average_rating))
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </span>
                            <span class="text-sm font-bold text-gray-700">{{ number_format($product->average_rating, 1) }}</span>
                        </div>
                        <span class="text-sm text-gray-500">({{ $product->reviews_count ?? 0 }} {{ translate_inc('reviews') }})</span>
                    </div>
                @endif
                
                <!-- Stock Quantity -->
                @if($product->stock_quantity)
                    <div class="mb-4 max-w-md">
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                            <span>{{ translate_inc('available') }}</span>
                            <span class="font-bold">{{ $product->stock_quantity }} {{ translate_inc('unit') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" 
                                 style="width: {{ min(($product->stock_quantity / ($product->reorder_level ?? 100)) * 100, 100) }}%">
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Price and Actions -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mt-4 pt-4 border-t border-gray-200">
                <!-- Price -->
                <div>
                    @if($product->has_discount && $product->product_price_before_discount)
                        <div class="text-sm text-gray-500 line-through mb-1">
                            {{ number_format($product->product_price_before_discount, 2) }} {{ translate_inc('sar') }}
                        </div>
                    @endif
                    <div class="text-3xl font-black text-blue-600">
                        {{ number_format($product->product_price, 2) }} {{ translate_inc('sar') }}
                    </div>
                    @if($product->unit_name)
                        <div class="text-xs text-gray-500 mt-1">{{ translate_inc('per') }} {{ $product->unit_name }}</div>
                    @endif
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                    @if($product->stock_status !== 'OUT_OF_STOCK')
                        {{-- <button                     wire:click.prevent="addToCart('{{ $product->unique_row_id }}','{{ $product->product_id }}', 1)"
                     class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ translate_inc('add_to_cart') }}
                        </button> --}}
 
                        <livewire:customer.section.add-cart 
                            :stock-id="$product->unique_row_id" 
                            :product-id="$product->product_id"
                            :quantity="1"
                            :key="'cart-'.$product->unique_row_id"
                        />

                        @else
                        <button disabled class="px-6 py-3 bg-gray-300 text-gray-500 rounded-xl font-bold cursor-not-allowed flex items-center justify-center gap-2 whitespace-nowrap">
                            {{ translate_inc('out_of_stock') }}
                        </button>
                    @endif
                    
                    <a  wire:navigate  href="{{ route('customer.products.show', $product->unique_row_id) }}" 

                       class="px-6 py-3 bg-white border-2 border-blue-600 text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ translate_inc('details') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>