<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Flash Messages -->
            @if (session()->has('message'))
            <div class="mb-6">
                <div class="bg-green-500/20 border border-green-500 rounded-lg p-4 text-green-100">
                    {{ session('message') }}
                </div>
            </div>
            @endif

            <!-- Navigation Links -->
            <div class="mb-6 bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20">
                <div class="flex flex-wrap gap-3">
                    <a  wire:navigate  href="{{ route('customer.purchase-request') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                    📋 {{ translate_inc('purchase-request') }}
                    </a>
                    <a  wire:navigate  href="{{ route('customer.purchase-request.supplier') }}" 
                       class="px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        🏢 {{ translate_inc('suppliers') }}
                    </a>
                    <a  wire:navigate  href="{{ route('customer.purchase-request.products') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📦 {{ translate_inc('products') }}
                    </a>
                    <a  wire:navigate  href="{{ route('customer.purchase-request.previous') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📜 {{ translate_inc('previous_orders') }}
                    </a>
                      <a  wire:navigate  href="{{ route('customer.automation-request') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                       🤖  {{ translate_inc('automation_requests') }}
                    </a>
                </div>
            </div>

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-4">
                    🏢 {{ translate_inc('suppliers') }}
                </h1>
                <p class="text-blue-200">
                    {{ translate_inc('browse_suppliers_and_their_products') }}
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
                <div class="grid md:grid-cols-3 gap-4">
                    <!-- Search Input -->
                    <div class="md:col-span-2">
                        <input type="text" 
                               wire:model.live.debounce.500ms="searchTerm"
                               placeholder="{{ translate_inc('search_suppliers') }}..." 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                    
                    <!-- Sort By -->
                    <div>
                        <select wire:model.live="sortBy" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="name">{{ translate_inc('sort_by_name') }}</option>
                            <option value="products_count">{{ translate_inc('sort_by_products') }}</option>
                            <option value="branches_count">{{ translate_inc('sort_by_branches') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 backdrop-blur-lg rounded-xl p-6 border border-blue-400/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-200 text-sm mb-1">{{ translate_inc('total_suppliers') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $totalSuppliers }}</p>
                        </div>
                        <div class="text-blue-300 text-4xl">🏢</div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 backdrop-blur-lg rounded-xl p-6 border border-purple-400/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-200 text-sm mb-1">{{ translate_inc('total_branches') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $totalBranches }}</p>
                        </div>
                        <div class="text-purple-300 text-4xl">🏪</div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-pink-500/20 to-pink-600/20 backdrop-blur-lg rounded-xl p-6 border border-pink-400/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-pink-200 text-sm mb-1">{{ translate_inc('total_products') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $totalProducts }}</p>
                        </div>
                        <div class="text-pink-300 text-4xl">📦</div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 backdrop-blur-lg rounded-xl p-6 border border-green-400/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-200 text-sm mb-1">{{ translate_inc('in_stock') }}</p>
                            <p class="text-3xl font-bold text-white">{{ $inStockProducts }}</p>
                        </div>
                        <div class="text-green-300 text-4xl">✓</div>
                    </div>
                </div>
            </div>

            <!-- Suppliers List -->
            <div class="space-y-4">
                @forelse($suppliers as $supplier)
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 overflow-hidden hover:border-pink-400 transition-all">
                    <div class="p-6">
                        <div class="flex items-start gap-6">
                            <!-- Supplier Logo/Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 bg-gradient-to-br from-pink-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-3xl font-bold">
                                    {{ strtoupper(substr(localize($supplier->name), 0, 2)) }}
                                </div>
                            </div>

                            <!-- Supplier Info -->
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 class="text-2xl font-bold text-white mb-2">
                                            {{ localize($supplier->name) }} ({{ $supplier->organization_number }})
                                        </h3>
                                        @if($supplier->description)
                                        <p class="text-blue-200 text-sm mb-3">
                                            {{ localize($supplier->description) }}
                                        </p>
                                        @endif
                                    </div>
                                    
                                    <button  wire:navigate href="/customer/purchase-request/supplier/{{ $supplier->id }}" 
                                            class="px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold rounded-lg transition-all transform hover:scale-105">
                                        {{ translate_inc('view_products') }}
                                    </button>
                                </div>

                                <!-- Stats Grid -->
                                <div class="grid md:grid-cols-5 gap-4 mb-4">
                                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                                        <p class="text-xs text-blue-200 mb-1">{{ translate_inc('products') }}</p>
                                        <p class="text-2xl font-bold text-white">{{ $supplier->products_count }}</p>
                                    </div>

                                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                                        <p class="text-xs text-green-200 mb-1">{{ translate_inc('in_stock') }}</p>
                                        <p class="text-2xl font-bold text-green-400">{{ $supplier->in_stock_count }}</p>
                                    </div>

                                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                                        <p class="text-xs text-purple-200 mb-1">{{ translate_inc('branches') }}</p>
                                        <p class="text-2xl font-bold text-purple-400">{{ $supplier->branches_count }}</p>
                                    </div>

                                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                                        <p class="text-xs text-yellow-200 mb-1">{{ translate_inc('avg_price') }}</p>
                                        <p class="text-2xl font-bold text-yellow-400">{{ number_format($supplier->avg_price, 0) }}</p>
                                    </div>

                                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                                        <p class="text-xs text-pink-200 mb-1">{{ translate_inc('with_discount') }}</p>
                                        <p class="text-2xl font-bold text-pink-400">{{ $supplier->discounted_count }}</p>
                                    </div>
                                </div>

                                <!-- Branches Preview -->
                                @if($supplier->branches_count > 0)
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm text-blue-200">{{ translate_inc('branches') }}:</span>
                                    @foreach($supplier->branches->take(3) as $branch)
                                    <span class="px-3 py-1 bg-blue-500/20 border border-blue-400/30 rounded-full text-xs text-blue-300">
                                        📍 {{ localize($branch->name) }}
                                    </span>
                                    @endforeach
                                    @if($supplier->branches_count > 3)
                                    <span class="px-3 py-1 bg-white/5 rounded-full text-xs text-white">
                                        +{{ $supplier->branches_count - 3 }} {{ translate_inc('more') }}
                                    </span>
                                    @endif
                                </div>
                                @endif

                                <!-- Top Products Preview -->
                                @if($supplier->products_count > 0)
                                <div class="mt-4 pt-4 border-t border-white/10">
                                    <p class="text-sm text-blue-200 mb-2">{{ translate_inc('top_products') }}:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($supplier->topProducts->take(5) as $product)
                                        <span class="px-3 py-1 bg-pink-500/20 border border-pink-400/30 rounded-lg text-xs text-pink-300">
                                            {{ localize($product->product_name) }} 
                                            <span class="text-green-400 font-bold">({{ $product->stock_quantity }})</span>
                                        </span>
                                        @endforeach
                                        @if($supplier->products_count > 5)
                                        <span class="px-3 py-1 bg-white/5 rounded-lg text-xs text-white">
                                            +{{ $supplier->products_count - 5 }} {{ translate_inc('more') }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-12 border border-white/20 text-center">
                    <svg class="w-20 h-20 mx-auto text-blue-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <p class="text-xl text-white font-bold mb-2">{{ translate_inc('no_suppliers_found') }}</p>
                    <p class="text-blue-200">{{ translate_inc('try_different_search_terms') }}</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($suppliers->count() > 0)
            <div class="mt-6">
                {{ $suppliers->links() }}
            </div>
            @endif
        </div>
    </div>
</div>