<div>
    <!-- Location Request Script -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('requestUserLocation', () => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                             @this.call('updateUserLocation', position.coords.latitude, position.coords.longitude);
                        },
                        (error) => {
                            console.log('Location access denied');
                        }
                    );
                }
            });
        });
    </script>

    <main class="px-4 lg:px-8 py-8">
        <div class="mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('medical_products') }} 💊</h2>
                        <p class="text-gray-600">{{ translate_inc('approved_medicines_and_medical_supplies') }}</p>
                    </div>
                    
                    <!-- View Mode Toggle -->
                    <div class="flex items-center gap-2 bg-white rounded-xl p-1 shadow-sm">
                        <button wire:click="setViewMode('grid')" 
                                class="px-4 py-2 rounded-lg transition-all {{ $viewMode === 'grid' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button wire:click="setViewMode('list')" 
                                class="px-4 py-2 rounded-lg transition-all {{ $viewMode === 'list' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search and Filters Section -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <!-- Search Bar -->
                    <div class="mb-6">
                        <div class="relative">
                            <input type="text" 
                                   wire:model.live.debounce.500ms="search"
                                   placeholder="{{ translate_inc('search_for_products') }}..."
                                   class="w-full px-6 py-4 pr-12 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none text-lg">
                            <svg class="w-6 h-6 text-gray-400 absolute right-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Filter Toggles -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <!-- Location Filter -->
                        @if($latitude && $longitude)
                        <button wire:click="toggleLocation" 
                                class="px-4 py-2 rounded-xl font-bold transition-all {{ $useLocation ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ translate_inc('nearby') }}
                            </span>
                        </button>
                        @endif

                        <!-- Featured Filter -->
                        <button wire:click="$toggle('showFeaturedOnly')" 
                                class="px-4 py-2 rounded-xl font-bold transition-all {{ $showFeaturedOnly ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            ⭐ {{ translate_inc('featured') }}
                        </button>

                        <!-- Discounted Filter -->
                        <button wire:click="$toggle('showDiscountedOnly')" 
                                class="px-4 py-2 rounded-xl font-bold transition-all {{ $showDiscountedOnly ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            🔥 {{ translate_inc('discounted') }}
                        </button>

                        <!-- Reset Filters -->
                        @if($search || !empty($selectedCategories) || !empty($selectedBrands) || $minPrice || $maxPrice || $stockStatus || $showFeaturedOnly || $showDiscountedOnly)
                        <button wire:click="resetFilters" 
                                class="px-4 py-2 rounded-xl font-bold bg-red-100 text-red-700 hover:bg-red-200 transition-all">
                            {{ translate_inc('reset_filters') }}
                        </button>
                        @endif
                    </div>

                    <!-- Advanced Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Categories Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('category') }}</label>
                            <select wire:model.live="selectedCategories" multiple
                                    class="w-full px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ localize($category->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brands Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('brand') }}</label>
                            <select wire:model.live="selectedBrands" multiple
                                    class="w-full px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                                @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ localize($brand->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Stock Status Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('stock_status') }}</label>
                            <select wire:model.live="stockStatus"
                                    class="w-full px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                                <option value="">{{ translate_inc('all') }}</option>
                                @foreach($stockStatuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('sort_by') }}</label>
                            <select wire:model.live="sortBy"
                                    class="w-full px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                                @foreach($sortOptions as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Price Range Filter -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-sm font-bold text-gray-700">{{ translate_inc('price_range') }}</label>
                            @if($minPrice || $maxPrice)
                            <button wire:click="resetPriceFilter" class="text-xs text-red-600 hover:text-red-800">
                                {{ translate_inc('reset') }}
                            </button>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="number" 
                                   wire:model.live.debounce.500ms="minPrice"
                                   placeholder="{{ translate_inc('min_price') }}"
                                   class="px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                            <input type="number" 
                                   wire:model.live.debounce.500ms="maxPrice"
                                   placeholder="{{ translate_inc('max_price') }}"
                                   class="px-4 py-2 rounded-xl border-2 border-gray-200 focus:border-blue-600 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Filter Statistics -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <div class="bg-white rounded-xl p-4 shadow-sm text-center">
                        <div class="text-2xl font-black text-blue-600">{{ $filterStats['total'] }}</div>
                        <div class="text-sm text-gray-600">{{ translate_inc('total_products') }}</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm text-center">
                        <div class="text-2xl font-black text-green-600">{{ $filterStats['in_stock'] }}</div>
                        <div class="text-sm text-gray-600">{{ translate_inc('in_stock') }}</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm text-center">
                        <div class="text-2xl font-black text-yellow-600">{{ $filterStats['low_stock'] }}</div>
                        <div class="text-sm text-gray-600">{{ translate_inc('low_stock') }}</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm text-center">
                        <div class="text-2xl font-black text-amber-600">{{ $filterStats['featured'] }}</div>
                        <div class="text-sm text-gray-600">{{ translate_inc('featured') }}</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm text-center">
                        <div class="text-2xl font-black text-red-600">{{ $filterStats['discounted']??0 }}</div>
                        <div class="text-sm text-gray-600">{{ translate_inc('discounted') }}</div>
                    </div>
                </div>

                <!-- Products Grid/List -->
                <div wire:loading.class="opacity-50" wire:target="search,selectedCategories,selectedBrands,minPrice,maxPrice,stockStatus,sortBy,showFeaturedOnly,showDiscountedOnly">
                    @if($products->count() > 0)
                        @if($viewMode === 'grid')
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                                @foreach($products as $product)
                                    @include('livewire.customer.partials.product-card', ['product' => $product])
                                @endforeach
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($products as $product)
                                    @include('livewire.customer.partials.product-list-item', ['product' => $product])
                                @endforeach
                            </div>
                        @endif

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @else
                        <!-- No Results -->
                        <div class="bg-white rounded-2xl p-12 text-center">
                            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">{{ translate_inc('no_products_found') }}</h3>
                            <p class="text-gray-500 mb-6">{{ translate_inc('try_adjusting_your_filters') }}</p>
                            <button wire:click="resetFilters" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all">
                                {{ translate_inc('reset_all_filters') }}
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Loading Indicator -->
                <div wire:loading wire:target="search,selectedCategories,selectedBrands,minPrice,maxPrice,stockStatus,sortBy,showFeaturedOnly,showDiscountedOnly"
                     class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-8 flex items-center gap-4">
                        <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-lg font-bold text-gray-700">{{ translate_inc('loading') }}...</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
    </style>
</div>