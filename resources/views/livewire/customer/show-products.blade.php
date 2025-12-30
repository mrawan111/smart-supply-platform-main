<div class="min-h-screen bg-gray-50">
    <style>
        .tab-active {
            @apply border-b-4 border-blue-600 text-blue-600;
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .image-zoom {
            transition: transform 0.3s ease;
        }
        
        .image-zoom:hover {
            transform: scale(1.05);
        }
    </style>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
            <div class="bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
            <div class="bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="px-4 lg:px-8 py-8 max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center gap-2 text-sm">
                <li><a wire:navigate href="/" class="text-gray-600 hover:text-blue-600">{{ translate_inc('home') }}</a></li>
                <li class="text-gray-400">/</li>
                <li><a wire:navigate href="/customer/products" class="text-gray-600 hover:text-blue-600">{{ translate_inc('products') }}</a></li>
                @if($product->category_name)
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-600">{{ $this->getCategoryName() }}</li>
                @endif
                <li class="text-gray-400">/</li>
                <li class="text-blue-600 font-bold">{{ $this->getProductName() }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Product Images -->
            <div class="animate-slide-in">
                <div class="bg-white rounded-2xl shadow-lg p-8 mb-4">
                    <div class="relative bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-12 mb-4 overflow-hidden">
                        @if($product->product_status === 'active')
                            <span class="absolute top-4 right-4 px-4 py-2 bg-green-500 text-white text-sm font-bold rounded-full shadow-lg z-10">{{ translate_inc('available') }}</span>
                        @else
                            <span class="absolute top-4 right-4 px-4 py-2 bg-red-500 text-white text-sm font-bold rounded-full shadow-lg z-10">{{ translate_inc('not_available') }}</span>
                        @endif
                        
                        @if($discountPercentage > 0)
                            <span class="absolute top-4 left-4 px-4 py-2 bg-red-500 text-white text-sm font-bold rounded-full shadow-lg z-10">{{ translate_inc('save') }} {{ $discountPercentage }}%</span>
                        @endif
                        
                        @if($product->is_feature == 1)
                            <span class="absolute top-16 left-4 px-4 py-2 bg-yellow-500 text-white text-sm font-bold rounded-full shadow-lg z-10">⭐ {{ translate_inc('featured') }}</span>
                        @endif
                        
                        @if($product->product_image)
                            <img src="{{ url_storage($product->product_image) }}" 
                                 alt="{{ $this->getProductName() }}" 
                                 class="w-full h-64 object-contain image-zoom">
                        @else
                            <svg class="w-full h-64 text-blue-400 image-zoom" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="animate-fade-in">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center gap-2 mb-3">
                        @if($product->category_name)
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-full font-bold">
                                {{ $this->getCategoryName() }}
                            </span>
                        @endif
                        @if($product->brand_name)
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 text-sm rounded-full font-bold">
                                {{ $this->getBrandName() }}
                            </span>
                        @endif
                        @if($product->sku)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full font-bold">{{ $product->sku }}</span>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl lg:text-4xl font-black text-gray-900 mb-2">{{ $this->getProductName() }}</h1>
                    <p class="text-lg text-gray-600 mb-4">{{ Str::limit($this->getProductDescription(), 100) }}</p>
                    
                    @if($product->product_unit)
                        <p class="text-gray-500 mb-4">{{ translate_inc('unit') }}: <span class="font-bold text-gray-700">{{ $product->product_unit }}</span></p>
                    @endif

                    <!-- Price -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 mb-6">
                        @if($discountPercentage > 0)
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="text-gray-600 text-sm mb-1">{{ translate_inc('original_price') }}</p>
                                    <p class="text-2xl text-gray-400 line-through">{{ number_format($product->product_price, 2) }} {{ translate_inc('currency') }}</p>
                                </div>
                                <div class="text-left">
                                    <p class="text-gray-600 text-sm mb-1">{{ translate_inc('price_after_discount') }}</p>
                                    <p class="text-4xl font-black text-blue-600">{{ number_format($finalPrice, 2) }} {{ translate_inc('currency') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="px-4 py-2 bg-red-500 text-white text-lg font-bold rounded-lg">
                                    {{ translate_inc('savings') }} {{ number_format($savings, 2) }} {{ translate_inc('currency') }} ({{ $discountPercentage }}%)
                                </span>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="text-gray-600 text-sm mb-2">{{ translate_inc('price') }}</p>
                                <p class="text-4xl font-black text-blue-600">{{ number_format($product->product_price, 2) }} {{ translate_inc('currency') }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Quantity Selector -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-3">{{ translate_inc('quantity') }}:</label>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center border-2 border-gray-300 rounded-xl overflow-hidden">
                                <button wire:click="decrementQuantity" 
                                        class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-xl font-bold transition-colors">
                                    -
                                </button>
                                <input type="number" 
                                       wire:model.live="quantity" 
                                       min="1"
                                       class="w-20 text-center py-3 text-xl font-bold border-none outline-none">
                                <button wire:click="incrementQuantity" 
                                        class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-xl font-bold transition-colors">
                                    +
                                </button>
                            </div>
                            @if($product->product_status === 'active')
                                <span class="text-green-600 font-bold">✓ {{ translate_inc('available') }}</span>
                            @else
                                <span class="text-red-600 font-bold">✗ {{ translate_inc('not_available') }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 mb-6">
                       
                        {{-- <button wire:click="addToCart" 
                                @if($product->product_status !== 'active') disabled @endif
                                class="flex-1 px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold text-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ translate_inc('add_to_cart') }}
                        </button> --}}
  <livewire:customer.section.add-cart 
                            :stock-id="$product->unique_row_id" 
                            :product-id="$product->product_id"
                            :quantity="$quantity"
                            :key="'cart-'.$product->unique_row_id"
                        />
                        <livewire:customer.section.add-wishlist 
                            :stock-id="$product->unique_row_id" 
                            :product-id="$product->product_id"
                            button-class="px-6 py-4 border-2 border-red-500 text-red-500 rounded-xl font-bold hover:bg-red-50 transition-all"
                            icon-class="w-6 h-6"
                            :key="'wish-'.$product->unique_row_id"
                        />
                    </div>

                    <!-- Quick Info -->
                    <div class="grid grid-cols-2 gap-4">
                        @if($product->organization_id)
                            <a wire:navigate href="/customer/suppliers/{{ $product->organization_id }}" class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center gap-3">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs text-gray-500">{{ translate_inc('organization') }}</p>
                                        <p class="font-bold text-gray-900 text-sm">{{ $this->getOrganizationName() }}</p>
                                    </div>
                                </div>
                            </a>
                        @endif
                        
                        @if($product->branch_id)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center gap-3">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs text-gray-500">{{ translate_inc('branch') }}</p>
                                        <p class="font-bold text-gray-900 text-sm">{{ $this->getBranchName() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Section -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="border-b border-gray-200">
                <div class="flex overflow-x-auto">
                    <button wire:click="setActiveTab('description')" 
                            class="px-8 py-4 font-bold transition-all whitespace-nowrap {{ $activeTab === 'description' ? 'tab-active' : 'text-gray-600 hover:text-blue-600' }}">
                        {{ translate_inc('description') }}
                    </button>
                    <button wire:click="setActiveTab('specifications')" 
                            class="px-8 py-4 font-bold transition-all whitespace-nowrap {{ $activeTab === 'specifications' ? 'tab-active' : 'text-gray-600 hover:text-blue-600' }}">
                        {{ translate_inc('specifications') }}
                    </button>
                    @if($product->product_attributes)
                        <button wire:click="setActiveTab('attributes')" 
                                class="px-8 py-4 font-bold transition-all whitespace-nowrap {{ $activeTab === 'attributes' ? 'tab-active' : 'text-gray-600 hover:text-blue-600' }}">
                            {{ translate_inc('attributes') }}
                        </button>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <!-- Description Tab -->
                @if($activeTab === 'description')
                    <div class="animate-fade-in">
                        <h3 class="text-2xl font-black text-gray-900 mb-4">{{ translate_inc('about_product') }}</h3>
                        <p class="text-gray-700 leading-relaxed text-lg whitespace-pre-line">
                            {{ $this->getProductDescription() }}
                        </p>
                    </div>
                @endif

                <!-- Specifications Tab -->
                @if($activeTab === 'specifications')
                    <div class="animate-fade-in">
                        <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('detailed_specifications') }}</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <span class="font-bold text-gray-700">{{ translate_inc('product_name') }}</span>
                                <span class="text-gray-900">{{ $this->getProductName() }}</span>
                            </div>
                            
                            @if($product->sku)
                                <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg">
                                    <span class="font-bold text-gray-700">{{ translate_inc('product_code') }} (SKU)</span>
                                    <span class="text-gray-900">{{ $product->sku }}</span>
                                </div>
                            @endif
                            
                            @if($product->product_unit)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <span class="font-bold text-gray-700">{{ translate_inc('unit_of_measure') }}</span>
                                    <span class="text-gray-900">{{ $product->product_unit }}</span>
                                </div>
                            @endif
                            
                            <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg">
                                <span class="font-bold text-gray-700">{{ translate_inc('price') }}</span>
                                <span class="text-gray-900">{{ number_format($product->product_price, 2) }} {{ translate_inc('currency') }}</span>
                            </div>
                            
                            @if($product->discount > 0)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <span class="font-bold text-gray-700">{{ translate_inc('discount') }}</span>
                                    <span class="text-red-600 font-bold">{{ number_format($product->discount, 2) }} {{ translate_inc('currency') }}</span>
                                </div>
                            @endif
                            
                            @if($product->category_name)
                                <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg">
                                    <span class="font-bold text-gray-700">{{ translate_inc('category') }}</span>
                                    <span class="text-gray-900">{{ $this->getCategoryName() }}</span>
                                </div>
                            @endif
                            
                            @if($product->brand_name)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <span class="font-bold text-gray-700">{{ translate_inc('brand') }}</span>
                                    <span class="text-gray-900">{{ $this->getBrandName() }}</span>
                                </div>
                            @endif
                            
                            <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg">
                                <span class="font-bold text-gray-700">{{ translate_inc('status') }}</span>
                                @if($product->product_status === 'active')
                                    <span class="text-green-600 font-bold">{{ translate_inc('available') }}</span>
                                @else
                                    <span class="text-red-600 font-bold">{{ translate_inc('not_available') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Attributes Tab -->
                @if($activeTab === 'attributes' && $product->product_attributes)
                    <div class="animate-fade-in">
                        <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('product_attributes') }}</h3>
                        <div class="space-y-4">
                            @php
                                $attributes = json_decode($product->product_attributes, true);
                            @endphp
                            
                            @if(is_array($attributes))
                                @foreach($attributes as $key => $value)
                                    <div class="flex items-center justify-between p-4 {{ $loop->even ? 'bg-gray-50' : 'bg-white border border-gray-200' }} rounded-lg">
                                        <span class="font-bold text-gray-700">{{ ucfirst($key) }}</span>
                                        <span class="text-gray-900">
                                            @if(is_array($value))
                                                {{ implode(', ', $value) }}
                                            @else
                                                {{ $value }}
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('related_products') }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        @php
                            $relatedName = localize($relatedProduct->product_name);
                            $relatedFinalPrice = $relatedProduct->product_price - $relatedProduct->discount;
                            $relatedDiscountPercent = $relatedProduct->discount > 0 && $relatedProduct->product_price > 0 
                                ? round(($relatedProduct->discount / $relatedProduct->product_price) * 100) 
                                : 0;
                        @endphp
                        
                        <a wire:navigate href="{{ route('customer.products.show', $relatedProduct->unique_row_id) }}" 
                           class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift cursor-pointer">
                            <div class="relative">
                                <div class="h-40 bg-gradient-to-br from-blue-50 to-cyan-50 flex items-center justify-center p-6">
                                    @if($relatedProduct->product_image)
                                        <img src="{{ url_storage($relatedProduct->product_image) }}" 
                                             alt="{{ $relatedName ?? translate_inc('product') }}" 
                                             class="w-full h-full object-contain">
                                    @else
                                        <svg class="w-24 h-24 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    @endif
                                </div>
                                @if($relatedProduct->product_status === 'active')
                                    <span class="absolute top-3 right-3 px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">{{ translate_inc('available') }}</span>
                                @endif
                                @if($relatedDiscountPercent > 0)
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">{{ translate_inc('discount') }} {{ $relatedDiscountPercent }}%</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold text-gray-900 mb-2 line-clamp-2">{{ $relatedName ?? translate_inc('product') }}</h4>
                                @if($relatedProduct->category_name)
                                    <p class="text-sm text-gray-600 mb-2">{{ localize($relatedProduct->category_name) }}</p>
                                @endif
                                <div class="flex items-center gap-2">
                                    @if($relatedDiscountPercent > 0)
                                        <p class="text-xs text-gray-400 line-through">{{ number_format($relatedProduct->product_price, 2) }} {{ translate_inc('currency') }}</p>
                                    @endif
                                    <p class="text-xl font-black text-blue-600">{{ number_format($relatedFinalPrice, 2) }} {{ translate_inc('currency') }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Sticky Bottom Bar (Mobile) -->
    <div class="fixed bottom-0 left-0 right-0 bg-white shadow-2xl p-4 lg:hidden border-t-2 border-gray-200 z-50">
        <div class="flex items-center gap-4">
            <div>
                @if($discountPercentage > 0)
                    <p class="text-xs text-gray-500 line-through">{{ number_format($product->product_price, 2) }} {{ translate_inc('currency') }}</p>
                @endif
                <p class="text-2xl font-black text-blue-600">{{ number_format($finalPrice, 2) }} {{ translate_inc('currency') }}</p>
            </div>
            <button wire:click="addToCart" 
                    @if($product->product_status !== 'active') disabled @endif
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                {{ translate_inc('add_to_cart') }}
            </button>
        </div>
    </div>
</div>