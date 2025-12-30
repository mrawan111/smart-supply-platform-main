<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">🤖 {{ translate_inc('automated_orders') ?? 'الطلبات التotomفية' }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('search_create_orders') ?? 'بحث وإنشاء الطلبات بشكل تلقائي' }}</p>
            </div>
            <div class="flex items-center gap-4">
                <button wire:click="$refresh" 
                    class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center gap-2">
                    <span>🔄</span>
                    <span>{{ translate_inc('refresh') ?? 'تحديث' }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if (session()->has('info'))
        <div class="bg-blue-500/20 border border-blue-500 text-blue-200 px-6 py-4 rounded-xl mb-6">
            {{ session('info') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Search & Import -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Import Method Selection -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                    <span>📥</span>
                    {{ translate_inc('import_method') ?? 'طريقة الاستيراد' }}
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <button wire:click="$set('importMethod', 'other')" 
                        class="px-6 py-4 rounded-xl transition-all duration-200 flex flex-col items-center gap-2
                        {{ $importMethod === 'other' ? 'bg-purple-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                        <span class="text-3xl">🔍</span>
                        <span class="text-sm">{{ translate_inc('search') ?? 'بحث' }}</span>
                    </button>

                    <button wire:click="$set('importMethod', 'excel')" 
                        class="px-6 py-4 rounded-xl transition-all duration-200 flex flex-col items-center gap-2
                        {{ $importMethod === 'excel' ? 'bg-green-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                        <span class="text-3xl">📊</span>
                        <span class="text-sm">Excel</span>
                    </button>

                    <button wire:click="$set('importMethod', 'csv')" 
                        class="px-6 py-4 rounded-xl transition-all duration-200 flex flex-col items-center gap-2
                        {{ $importMethod === 'csv' ? 'bg-blue-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                        <span class="text-3xl">📄</span>
                        <span class="text-sm">CSV</span>
                    </button>

                    <button wire:click="$set('importMethod', 'outside_link')" 
                        class="px-6 py-4 rounded-xl transition-all duration-200 flex flex-col items-center gap-2
                        {{ $importMethod === 'outside_link' ? 'bg-orange-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                        <span class="text-3xl">🔗</span>
                        <span class="text-sm">{{ translate_inc('link') ?? 'رابط' }}</span>
                    </button>
                </div>

                <!-- Order Type Selection -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-semibold">{{ translate_inc('order_type') ?? 'نوع الطلب' }}</label>
                    <div class="flex gap-4">
                        <button wire:click="$set('alertType', 'sell')" 
                            class="flex-1 px-6 py-3 rounded-xl transition-all duration-200
                            {{ $alertType === 'sell' ? 'bg-green-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                            💰 {{ translate_inc('sell') ?? 'بيع' }}
                        </button>
                        <button wire:click="$set('alertType', 'buy')" 
                            class="flex-1 px-6 py-3 rounded-xl transition-all duration-200
                            {{ $alertType === 'buy' ? 'bg-blue-600 text-white' : 'bg-slate-700/50 text-gray-300 hover:bg-slate-600' }}">
                            🛒 {{ translate_inc('buy') ?? 'شراء' }}
                        </button>
                    </div>
                </div>

                <!-- Search Input (for 'other' method) -->
                @if($importMethod === 'other')
                    <div class="relative">
                        <input type="text" 
                            wire:model.live.debounce.500ms="searchTerm"
                            placeholder="{{ translate_inc('search_products') ?? 'ابحث عن المنتجات...' }}"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-6 py-4 pr-12 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <span class="absolute right-4 top-4 text-2xl">🔍</span>
                    </div>

                    <!-- Search Results -->
                    @if($showResults && count($searchResults) > 0)
                        <div class="mt-4 bg-slate-700/30 rounded-xl p-4 max-h-96 overflow-y-auto">
                            <h4 class="text-white font-semibold mb-3">{{ translate_inc('search_results') ?? 'نتائج البحث' }} ({{ count($searchResults) }})</h4>
                            <div class="space-y-2">
                                @foreach($searchResults as $product)
                                    <div class="bg-slate-800/50 rounded-lg p-4 flex items-center gap-4 hover:bg-slate-700/50 transition">
                                        @if($product['image'])
                                            <img src="{{ asset('storage/' . $product['image']) }}" 
                                                alt="{{ localize($product['name']) }}" 
                                                class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-slate-600 rounded-lg flex items-center justify-center text-2xl">
                                                📦
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h5 class="text-white font-semibold">{{ localize($product['name']) }}</h5>
                                            <div class="flex gap-4 text-sm mt-1">
                                                <span class="text-gray-400">{{ $product['sku'] }}</span>
                                                <span class="text-green-400">{{ number_format($product['price'], 2) }} {{ translate_inc('currency') }}</span>
                                                <span class="text-blue-400">{{ $product['stock'] }} {{ translate_inc('available') ?? 'متوفر' }}</span>
                                            </div>
                                        </div>
                                        <button wire:click="addProduct({{ $product['id'] }})" 
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition">
                                            + {{ translate_inc('add') ?? 'إضافة' }}
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- File Upload (for excel/csv) -->
                @if($importMethod === 'excel' || $importMethod === 'csv')
                    <div class="mt-4 space-y-4">
                        <div class="border-2 border-dashed border-slate-600 rounded-xl p-8 text-center">
                            <input type="file" 
                                wire:model="uploadedFile" 
                                accept=".xlsx,.xls,.csv"
                                class="hidden" 
                                id="fileUpload">
                            <label for="fileUpload" class="cursor-pointer">
                                <div class="text-6xl mb-4">📁</div>
                                <p class="text-white mb-2">{{ translate_inc('drag_drop_file') ?? 'اسحب وأفلت الملف هنا' }}</p>
                                <p class="text-gray-400 text-sm">{{ translate_inc('or_click_to_browse') ?? 'أو انقر للتصفح' }}</p>
                            </label>
                        </div>
                        
                        @if($uploadedFile)
                            <div class="bg-green-500/20 border border-green-500 rounded-xl p-4 flex items-center justify-between">
                                <span class="text-green-200">✓ {{ $uploadedFile->getClientOriginalName() }}</span>
                                <button wire:click="importFromFile" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition"
                                    wire:loading.attr="disabled">
                                    <span wire:loading.remove>{{ translate_inc('import') ?? 'استيراد' }}</span>
                                    <span wire:loading>{{ translate_inc('importing') ?? 'جاري الاستيراد...' }}</span>
                                </button>
                            </div>
                        @endif

                        <div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-4">
                            <p class="text-blue-200 text-sm">
                                <strong>{{ translate_inc('format_note') ?? 'ملاحظة' }}:</strong><br>
                                {{ translate_inc('excel_format_guide') ?? 'الأعمدة المطلوبة: SKU, Quantity, Discount, Price' }}
                            </p>
                        </div>
                    </div>
                @endif

                <!-- External Link (for outside_link) -->
                @if($importMethod === 'outside_link')
                    <div class="mt-4 space-y-4">
                        <input type="url" 
                            wire:model="externalLink"
                            placeholder="https://example.com/products.json"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        
                        <button wire:click="importFromLink" 
                            class="w-full bg-orange-600 hover:bg-orange-700 text-white px-6 py-4 rounded-xl transition"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>🔗 {{ translate_inc('import_from_link') ?? 'استيراد من الرابط' }}</span>
                            <span wire:loading>{{ translate_inc('importing') ?? 'جاري الاستيراد...' }}</span>
                        </button>

                        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4">
                            <p class="text-yellow-200 text-sm">
                                <strong>{{ translate_inc('note') ?? 'ملاحظة' }}:</strong><br>
                                {{ translate_inc('link_format_guide') ?? 'الرابط يجب أن يرجع JSON بصيغة: [{"sku": "...", "quantity": 1, "discount": 0, "price": 100}]' }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Selected Products -->
            @if(count($selectedProducts) > 0)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-2xl font-bold text-white flex items-center gap-2">
                            <span>🛒</span>
                            {{ translate_inc('selected_products') ?? 'المنتجات المحددة' }} ({{ count($selectedProducts) }})
                        </h3>
                        <div class="text-2xl font-bold text-green-400">
                            {{ number_format($totalAmount, 2) }} {{ translate_inc('currency') }}
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="grid grid-cols-2 gap-4 mb-4 p-4 bg-slate-700/30 rounded-xl">
                        <div class="flex gap-2">
                            <input type="number" 
                                wire:model="bulkQuantity" 
                                min="1"
                                class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('quantity') ?? 'الكمية' }}">
                            <button wire:click="applyBulkQuantity" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition whitespace-nowrap">
                                {{ translate_inc('apply_to_all') ?? 'تطبيق على الكل' }}
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <input type="number" 
                                wire:model="bulkDiscount" 
                                min="0" 
                                max="100" 
                                step="0.01"
                                class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('discount') ?? 'الخصم %' }}">
                            <button wire:click="applyBulkDiscount" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition whitespace-nowrap">
                                {{ translate_inc('apply_to_all') ?? 'تطبيق على الكل' }}
                            </button>
                        </div>
                    </div>

                    <!-- Products List -->
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @foreach($selectedProducts as $productId => $product)
                            <div class="bg-slate-700/30 rounded-xl p-4">
                                <div class="flex items-start gap-4">
                                    @if($product['image'])
                                        <img src="{{ asset('storage/' . $product['image']) }}" 
                                            alt="{{ localize($product['name']) }}" 
                                            class="w-20 h-20 object-cover rounded-lg">
                                    @else
                                        <div class="w-20 h-20 bg-slate-600 rounded-lg flex items-center justify-center text-2xl">
                                            📦
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <h5 class="text-white font-semibold mb-2">{{ localize($product['name']) }}</h5>
                                        
                                        <div class="grid grid-cols-3 gap-3">
                                            <div>
                                                <label class="text-xs text-gray-400">{{ translate_inc('quantity') ?? 'الكمية' }}</label>
                                                <input type="number" 
                                                    wire:change="updateQuantity({{ $productId }}, $event.target.value)"
                                                    value="{{ $product['quantity'] }}"
                                                    min="1"
                                                    class="w-full bg-slate-600/50 text-white border border-slate-500 rounded-lg px-3 py-2 text-sm">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-gray-400">{{ translate_inc('discount') ?? 'الخصم' }} %</label>
                                                <input type="number" 
                                                    wire:change="updateDiscount({{ $productId }}, $event.target.value)"
                                                    value="{{ $product['discount'] }}"
                                                    min="0" 
                                                    max="100" 
                                                    step="0.01"
                                                    class="w-full bg-slate-600/50 text-white border border-slate-500 rounded-lg px-3 py-2 text-sm">
                                            </div>
                                            
                                            <div>
                                                <label class="text-xs text-gray-400">{{ translate_inc('total') ?? 'المجموع' }}</label>
                                                <div class="text-green-400 font-bold pt-2">
                                                    {{ number_format(($product['price'] * $product['quantity']) - (($product['price'] * $product['quantity'] * $product['discount']) / 100), 2) }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4 mt-2 text-sm">
                                            <span class="text-gray-400">{{ $product['sku'] }}</span>
                                            <span class="text-blue-400">{{ translate_inc('stock') ?? 'المخزون' }}: {{ $product['available_stock'] }}</span>
                                            <span class="text-gray-400">{{ number_format($product['price'], 2) }} {{ translate_inc('currency') }}</span>
                                        </div>
                                    </div>

                                    <button wire:click="removeProduct({{ $productId }})" 
                                        class="text-red-400 hover:text-red-300 text-2xl">
                                        🗑️
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Create Alerts Button -->
                    <button wire:click="createAlerts" 
                        class="w-full mt-6 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-6 py-4 rounded-xl transition font-bold text-lg">
                        ✨ {{ translate_inc('create_automated_orders') ?? 'إنشاء طلبات تلقائية' }}
                    </button>
                </div>
            @endif
        </div>

        <!-- Right Panel - Pending Alerts -->
        <div class="space-y-6">
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl sticky top-6">
                <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="animate-pulse">⏳</span>
                    {{ translate_inc('pending_alerts') ?? 'التنبيهات المعلقة' }}
                </h3>

                @if($showAlerts && $showAlerts->count() > 0)
                    <div class="space-y-3 max-h-[600px] overflow-y-auto">
                        @foreach($showAlerts as $alert)
                            <div class="bg-slate-700/30 rounded-xl p-4 border border-yellow-500/30">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-white font-semibold">
                                        {{ localize($alert->product->name ?? ['en' => 'Unknown', 'ar' => 'غير معروف']) }}
                                    </h5>
                                    <span class="px-2 py-1 rounded-full text-xs
                                        @if($alert->type === 'sell') bg-green-500/20 text-green-300
                                        @else bg-blue-500/20 text-blue-300
                                        @endif">
                                        {{ translate_inc($alert->type) }}
                                    </span>
                                </div>

                                <div class="space-y-2 text-sm mb-3">
                                    <div class="flex justify-between text-gray-300">
                                        <span>{{ translate_inc('quantity') ?? 'الكمية' }}:</span>
                                        <span class="font-semibold">{{ $alert->quantity }}</span>
                                    </div>
                                    <div class="flex justify-between text-gray-300">
                                        <span>{{ translate_inc('price') ?? 'السعر' }}:</span>
                                        <span class="font-semibold text-green-400">{{ number_format($alert->price, 2) }}</span>
                                    </div>
                                    @if($alert->discount > 0)
                                        <div class="flex justify-between text-gray-300">
                                            <span>{{ translate_inc('discount') ?? 'الخصم' }}:</span>
                                            <span class="font-semibold text-yellow-400">{{ $alert->discount }}%</span>
                                        </div>
                                    @endif
                                    <div class="flex justify-between text-gray-300">
                                        <span>{{ translate_inc('method') ?? 'الطريقة' }}:</span>
                                        <span class="text-xs">{{ translate_inc($alert->by_what) ?? $alert->by_what }}</span>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $alert->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <button wire:click="processAlert({{ $alert->id }})" 
                                        class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition text-sm">
                                        ✓ {{ translate_inc('process') ?? 'معالجة' }}
                                    </button>
                                    <button wire:click="rejectAlert({{ $alert->id }})" 
                                        class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition text-sm">
                                        ✗ {{ translate_inc('reject') ?? 'رفض' }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <div class="text-6xl mb-4">📭</div>
                        <p>{{ translate_inc('no_pending_alerts') ?? 'لا توجد تنبيهات معلقة' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    @if($processing)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-slate-800 rounded-2xl p-8 text-center">
                <div class="animate-spin text-6xl mb-4">⚙️</div>
                <p class="text-white text-xl">{{ translate_inc('processing') ?? 'جاري المعالجة...' }}</p>
            </div>
        </div>
    @endif
</div>