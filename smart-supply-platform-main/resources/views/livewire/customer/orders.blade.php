<div>
    <div class="px-4 lg:px-8 py-6 max-w-7xl mx-auto">
        
        <!-- Flash Messages -->
        @if (session()->has('message'))
        <div class="mb-6 bg-green-500/20 border-2 border-green-500 rounded-xl p-4 text-green-100 animate-slide-in">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-bold">{{ session('message') }}</span>
            </div>
        </div>
        @endif
        
        @if (session()->has('error'))
        <div class="mb-6 bg-red-500/20 border-2 border-red-500 rounded-xl p-4 text-red-100 animate-slide-in">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div wire:click="$set('statusFilter', 'all')" class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-5 text-white hover-lift cursor-pointer transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="text-2xl font-black">{{ $allCount }}</span>
                </div>
                <p class="text-sm font-bold opacity-90">{{ translate_inc('all_orders') }}</p>
            </div>

            <div wire:click="$set('statusFilter', 'completed')" class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white hover-lift cursor-pointer transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-2xl font-black">{{ $completedCount }}</span>
                </div>
                <p class="text-sm font-bold opacity-90">{{ translate_inc('completed') }}</p>
            </div>

            <div wire:click="$set('statusFilter', 'shipping')" class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-5 text-white hover-lift cursor-pointer transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-2xl font-black">{{ $shippingCount }}</span>
                </div>
                <p class="text-sm font-bold opacity-90">{{ translate_inc('shipping') }}</p>
            </div>

            <div wire:click="$set('statusFilter', 'processing')" class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-5 text-white hover-lift cursor-pointer transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <svg class="w-10 h-10 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span class="text-2xl font-black">{{ $processingCount }}</span>
                </div>
                <p class="text-sm font-bold opacity-90">{{ translate_inc('processing') }}</p>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-2xl shadow-lg p-4 mb-6">
            <div class="relative">
                <input 
                    type="text" 
                    wire:model.live.debounce.500ms="search"
                    placeholder="{{ translate_inc('search_orders') }}..."
                    class="w-full px-12 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all font-bold"
                >
                <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                @if($search)
                <button 
                    wire:click="clearSearch"
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                @endif
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-2xl shadow-lg p-2 mb-6">
            <div class="flex gap-2 overflow-x-auto">
                <button 
                    wire:click="$set('statusFilter', 'all')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'all' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('all') }} ({{ $allCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'pending')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'pending' ? 'bg-gradient-to-r from-yellow-500 to-amber-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('pending') }} ({{ $pendingCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'processing')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'processing' ? 'bg-gradient-to-r from-purple-500 to-pink-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('processing') }} ({{ $processingCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'shipping')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'shipping' ? 'bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('shipping') }} ({{ $shippingCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'completed')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'completed' ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('completed') }} ({{ $completedCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'cancelled')" 
                    class="px-6 py-3 rounded-xl font-bold transition-all whitespace-nowrap {{ $statusFilter === 'cancelled' ? 'bg-gradient-to-r from-red-500 to-pink-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}"
                >
                    {{ translate_inc('cancelled') }} ({{ $cancelledCount }})
                </button>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div wire:loading class="mb-6">
            <div class="bg-blue-500/20 border-2 border-blue-500 rounded-xl p-4 text-blue-100">
                <div class="flex items-center gap-3">
                    <svg class="animate-spin w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="font-bold">{{ translate_inc('loading') }}...</span>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="space-y-6">
            @forelse($orders as $orderNumber => $orderGroup)
                @php
                    $firstOrder = $orderGroup->first();
                    $status = $firstOrder->status;
                    $orderTotal = $orderGroup->sum(function($order) {
                        return ($order->offer_price ?? $order->price) * $order->quantity;
                    });
                    
                    $statusConfig = [
                        'pending' => [
                            'gradient' => 'from-yellow-50 to-amber-50',
                            'border' => 'border-yellow-100',
                            'bg' => 'bg-yellow-100',
                            'text' => 'text-yellow-600',
                            'badge' => 'bg-yellow-500',
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
                        ],
                        'approved' => [
                            'gradient' => 'from-blue-50 to-indigo-50',
                            'border' => 'border-blue-100',
                            'bg' => 'bg-blue-100',
                            'text' => 'text-blue-600',
                            'badge' => 'bg-blue-500',
                            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
                        ],
                        'processing' => [
                            'gradient' => 'from-purple-50 to-pink-50',
                            'border' => 'border-purple-100',
                            'bg' => 'bg-purple-100',
                            'text' => 'text-purple-600',
                            'badge' => 'bg-purple-500',
                            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'
                        ],
                        'shipping' => [
                            'gradient' => 'from-amber-50 to-orange-50',
                            'border' => 'border-amber-100',
                            'bg' => 'bg-amber-100',
                            'text' => 'text-amber-600',
                            'badge' => 'bg-amber-500',
                            'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'
                        ],
                        'completed' => [
                            'gradient' => 'from-green-50 to-emerald-50',
                            'border' => 'border-green-100',
                            'bg' => 'bg-green-100',
                            'text' => 'text-green-600',
                            'badge' => 'bg-green-500',
                            'icon' => 'M5 13l4 4L19 7'
                        ],
                        'cancelled' => [
                            'gradient' => 'from-red-50 to-pink-50',
                            'border' => 'border-red-100',
                            'bg' => 'bg-red-100',
                            'text' => 'text-red-600',
                            'badge' => 'bg-red-500',
                            'icon' => 'M6 18L18 6M6 6l12 12'
                        ]
                    ];
                    
                    $config = $statusConfig[$status] ?? $statusConfig['pending'];
                @endphp

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift animate-slide-in">
                    <!-- Order Header -->
                    <div class="bg-gradient-to-r {{ $config['gradient'] }} px-6 py-4 border-b {{ $config['border'] }}">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                            <div class="flex items-center gap-4">
                                <div class="{{ $config['bg'] }} p-3 rounded-xl">
                                    <svg class="w-6 h-6 {{ $config['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $config['icon'] }}"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-black text-gray-900">
                                        {{ translate_inc('order') }} #{{ $orderNumber }}
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        {{ translate_inc('date') }}: {{ $firstOrder->created_at->format('d M Y, h:i A') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-4 py-2 {{ $config['badge'] }} text-white rounded-lg font-bold text-sm w-fit">
                                    {{ translate_inc($status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Order Items -->
                        <div class="space-y-3 mb-6">
                            @foreach($orderGroup as $order)
                            <div class="flex items-center gap-4 bg-gray-50 rounded-xl p-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 mb-1">
                                        {{ localize($order->product?->product_name) ?? translate_inc('product') }}
                                    </h4>
                                    <p class="text-sm text-gray-600 mb-1">
                                        {{ translate_inc('quantity') }}: {{ $order->quantity }} × {{ number_format($order->offer_price ?? $order->price, 2) }}
                                    </p>
                                    <div class="flex gap-2">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-bold">
                                            {{ localize($order->organization?->name) ?? '' }}
                                        </span>
                                        <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-bold">
                                            {{ localize($order->branch?->name) ?? '' }}
                                        </span>
                                    </div>
                                </div>
                                <p class="text-lg font-black text-gray-900">
                                    {{ number_format(($order->offer_price ?? $order->price) * $order->quantity, 2) }}
                                </p>
                            </div>
                            @endforeach
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-gray-50 rounded-xl p-4 mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-bold text-gray-700">{{ translate_inc('total_items') }}:</span>
                                <span class="font-bold text-gray-900">{{ $orderGroup->count() }} {{ translate_inc('products') }}</span>
                            </div>
                            <div class="border-t-2 border-gray-200 pt-2 mt-2">
                                <div class="flex justify-between">
                                    <span class="text-lg font-black text-gray-900">{{ translate_inc('order_total') }}:</span>
                                    <span class="text-2xl font-black text-blue-600">{{ number_format($orderTotal, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            @if($status === 'completed')
                                {{-- <button 
                                    wire:click="reorder('{{ $orderNumber }}')"
                                    class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    {{ translate_inc('reorder') }}
                                </button> --}}
                            @endif

                            @if(!in_array($status, ['processing', 'completed', 'shipping']))
                                <button 
                                    wire:click="cancelOrder('{{ $orderNumber }}')"
                                    wire:confirm="{{ translate_inc('are_you_sure_cancel_order') }}"
                                    class="px-6 py-3 border-2 border-red-500 text-red-600 rounded-xl font-bold hover:bg-red-50 transition-all flex items-center justify-center gap-2"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    {{ translate_inc('cancel_order') }}
                                </button>
                            @endif

                            <a 
                                 href ="/customer/orders/{{ $order->id }}" wire:navigate 
                                class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all flex items-center justify-center gap-2"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ translate_inc('view_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <svg class="w-32 h-32 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">{{ translate_inc('no_orders_found') }}</h3>
                    <p class="text-gray-600 mb-6">
                        @if($search)
                            {{ translate_inc('no_results_for_search') }}
                        @else
                            {{ translate_inc('start_creating_orders_to_see_them_here') }}
                        @endif
                    </p>
                    @if($search)
                        <button 
                            wire:click="clearSearch"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all"
                        >
                            {{ translate_inc('clear_search') }}
                        </button>
                    @else
                        <a 
                            href="{{ route('customer.purchase-request.products') }}"
                            class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all"
                        >
                            {{ translate_inc('browse_products') }}
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($orders->count() > 0 && isset($orders->pagination))
        <div class="mt-8">
            {{ $orders->pagination->links() }}
        </div>
        @endif
    </div>

    <style>
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</div>