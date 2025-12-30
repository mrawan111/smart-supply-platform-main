<div>
    <div class="w-full">
    <!-- Filters -->
    {{-- <div class="flex flex-wrap items-center gap-4 mb-6">
        <!-- Category Filter -->
        <select wire:model.live="selectedCategory" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="">{{ translate_inc('all_categories') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ is_array($category->name) ? ($category->name[app()->getLocale()] ?? $category->name['ar']) : $category->name }}
                </option>
            @endforeach
        </select>

        <!-- Sort Filter -->
        <select wire:model.live="sortBy" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="highest_rated">{{ translate_inc('highest_rated') }}</option>
            <option value="lowest_price">{{ translate_inc('lowest_price') }}</option>
            <option value="highest_price">{{ translate_inc('highest_price') }}</option>
            <option value="newest">{{ translate_inc('newest') }}</option>
        </select>

        <div class="flex-1"></div>

        <!-- Search -->
        <div class="relative">
            <input type="text" wire:model.live.debounce.500ms="search" placeholder="{{ translate_inc('search_in_products') }}" class="w-64 px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div> --}}

    <!-- Loading Indicator -->
    <div wire:loading class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
        <p class="mt-2 text-gray-600">{{ translate_inc('loading') }}...</p>
    </div>

    <!-- Products Grid -->
    <div wire:loading.remove class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            @php
                $pricing = $this->getProductPrice($product);
                $stockStatus = $this->getStockStatus($product);
                $productName = is_array($product->name) ? ($product->name[app()->getLocale()] ?? $product->name['ar']) : $product->name;
                $productDesc = is_array($product->description) ? ($product->description[app()->getLocale()] ?? $product->description['ar']) : $product->description;
                $isFavorite = in_array($product->id, $favorites);
            @endphp

            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover-lift cursor-pointer transition-transform duration-300">
                <div class="relative">
                    <!-- Product Image -->
                    <div class="h-48 bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center p-6">
                        @if($product->image)
                            <img src="{{ url_storage($product->image) }}" alt="{{ $productName }}" class="w-full h-full object-contain">
                        @else
                            <svg class="w-32 h-32 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        @endif
                    </div>

                    <!-- Stock Status Badge -->
                    <span class="absolute top-3 right-3 px-3 py-1 {{ $stockStatus['class'] }} text-white text-xs font-bold rounded-full">
                        {{ $stockStatus['label'] }}
                    </span>
     <livewire:customer.section.add-wishlist 
                :stock-id="$product->unique_row_id" 
                :product-id="$product->product_id"
                button-class="absolute top-1 right-1 p-1 bg-white rounded-full shadow"
                icon-class="w-4 h-4"
                :key="'wish-'.$product->unique_row_id"
            />
                    <!-- Favorite Button -->
                    {{-- <button wire:click="toggleFavorite({{ $product->id }})" class="absolute top-3 left-3 p-2 bg-white rounded-full shadow-md hover:bg-red-50 transition-all">
                        <svg class="w-5 h-5 {{ $isFavorite ? 'text-red-500 fill-current' : 'text-gray-400' }}" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button> --}}

                    <!-- Special Offer Badge -->
                    @if($pricing['has_discount'])
                        <span class="absolute top-3 left-14 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">
                            {{ translate_inc('special_offer') }}
                        </span>
                    @endif
                </div>

                <div class="p-4">
                    <!-- Product Name -->
                    <h3 class="text-base font-black text-gray-900 mb-1 truncate">
                        <a  wire:navigate  href="{{ route('customer.products.show', $product->unique_row_id) }}"   >
                        {{ localize($product->product_name) }}</a> </h3>
                    
                    <!-- Product Description -->
 
                    <!-- Rating (Static for now - can be dynamic if you have a rating system) -->
                    <div class="flex items-center gap-1 mb-3">
                        <span class="text-yellow-500 text-sm">★★★★★</span>
                        <span class="text-xs text-gray-500">(0)</span>
                    </div>

                    <!-- Pricing -->
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            @if($pricing['has_discount'])
                                <span class="text-xs text-gray-500 line-through">{{ number_format($pricing['original'], 2) }} {{ translate_inc('currency') }}</span>
                                <span class="text-xl font-black text-blue-600 block">{{ number_format($pricing['discounted'], 2) }} {{ translate_inc('currency') }}</span>
                            @else
                                <span class="text-xl font-black text-blue-600 block">{{ number_format($pricing['original'], 2) }} {{ translate_inc('currency') }}</span>
                            @endif
                        </div>
                        @if($pricing['has_discount'])
                            <span class="px-2 py-1 bg-red-100 text-red-600 text-xs font-bold rounded">-{{ $pricing['discount_percentage'] }}%</span>
                        @endif
                    </div>


{{-- <a  wire:navigate  href="{{ route('customer.products.show', $product->unique_row_id) }}"   
     class="w-full px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-bold hover:shadow-lg transition-all flex items-center justify-center gap-2 text-sm {{ $stockStatus['status'] === 'out_of_stock' ? 'opacity-50 cursor-not-allowed' : '' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg> {{ translate_inc('view') }}</a> --}}
                         
                  
   <livewire:customer.section.add-cart 
                            :stock-id="$product->unique_row_id" 
                            :product-id="$product->product_id"
                            :quantity="1"
                            :key="'cart-'.$product->unique_row_id"
                        />
                    <!-- Product Details -->
                    @if($product->sku)
                        <p class="text-xs text-gray-400 mt-2">{{ translate_inc('sku') }}: {{ $product->sku }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="text-xl font-bold text-gray-700 mb-2">{{ translate_inc('no_products_found') }}</h3>
                <p class="text-gray-500">{{ translate_inc('try_different_search') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>

@push('styles')
<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('product-added', (event) => {
            // Show success notification
            alert(event.message);
        });

        Livewire.on('cart-error', (event) => {
            // Show error notification
            alert(event.message);
        });

        Livewire.on('show-login-modal', () => {
            // Show login modal
            alert('{{ translate_inc("please_login_first") }}');
        });
    });
</script>
@endpush
</div>