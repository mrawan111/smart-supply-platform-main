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
            
            @if (session()->has('error'))
            <div class="mb-6">
                <div class="bg-red-500/20 border border-red-500 rounded-lg p-4 text-red-100">
                    {{ session('error') }}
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
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        🏢 {{ translate_inc('suppliers') }}
                    </a>
                    <a  wire:navigate  href="{{ route('customer.purchase-request.products') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📦 {{ translate_inc('products') }}
                    </a>
                    <a  wire:navigate  href="{{ route('customer.purchase-request.previous') }}" 
                       class="px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                        📜 {{ translate_inc('previous_orders') }}
                    </a>

                        <a  wire:navigate  href="{{ route('customer.automation-request') }}" 
                       class="px-6 py-3 bg-white/10 hover:bg-pink-600 text-white rounded-lg transition-colors font-semibold">
                         🤖 {{ translate_inc('automation_requests') }}
                    </a>
                </div>
            </div>

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-4">
                    📜 {{ translate_inc('previous_orders') }}
                </h1>
                <p class="text-blue-200">
                    {{ translate_inc('view_and_manage_your_order_history') }}
                </p>
            </div>

            <!-- Filter Tabs -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20 mb-6">
                <div class="flex flex-wrap gap-2">
                    <button wire:click="$set('statusFilter', 'all')" 
                            class="px-4 py-2 {{ $statusFilter === 'all' ? 'bg-pink-500' : 'bg-white/10' }} hover:bg-pink-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('all') }} ({{ $allCount }})
                    </button>
                    <button wire:click="$set('statusFilter', 'pending')" 
                            class="px-4 py-2 {{ $statusFilter === 'pending' ? 'bg-yellow-500' : 'bg-white/10' }} hover:bg-yellow-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('pending') }} ({{ $pendingCount }})
                    </button>
                    <button wire:click="$set('statusFilter', 'approved')" 
                            class="px-4 py-2 {{ $statusFilter === 'approved' ? 'bg-blue-500' : 'bg-white/10' }} hover:bg-blue-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('approved') }} ({{ $approvedCount }})
                    </button>
                    <button wire:click="$set('statusFilter', 'processing')" 
                            class="px-4 py-2 {{ $statusFilter === 'processing' ? 'bg-purple-500' : 'bg-white/10' }} hover:bg-purple-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('processing') }} ({{ $processingCount }})
                    </button>
                    <button wire:click="$set('statusFilter', 'completed')" 
                            class="px-4 py-2 {{ $statusFilter === 'completed' ? 'bg-green-500' : 'bg-white/10' }} hover:bg-green-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('completed') }} ({{ $completedCount }})
                    </button>
                    <button wire:click="$set('statusFilter', 'cancelled')" 
                            class="px-4 py-2 {{ $statusFilter === 'cancelled' ? 'bg-red-500' : 'bg-white/10' }} hover:bg-red-600 text-white rounded-lg transition-colors">
                        {{ translate_inc('cancelled') }} ({{ $cancelledCount }})
                    </button>
                </div>
            </div>

            <!-- Orders List -->
            <div class="space-y-4">
                @forelse($orders as $orderNumber => $orderGroup)
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 overflow-hidden">
                    <!-- Order Header -->
                    <div class="bg-white/5 p-4 border-b border-white/10">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div>
                                <h3 class="text-xl font-bold text-white mb-1">
                                    {{ translate_inc('order') }} #{{ $orderNumber }}


                                </h3>
                                <p class="text-sm text-blue-200">
                                    {{ translate_inc('date') }}: {{ $orderGroup->first()->created_at->format('Y-m-d H:i') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                @php
                                    $status = $orderGroup->first()->status;
                                    $statusColors = [
                                        'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500',
                                        'approved' => 'bg-blue-500/20 text-blue-300 border-blue-500',
                                        'processing' => 'bg-purple-500/20 text-purple-300 border-purple-500',
                                        'completed' => 'bg-green-500/20 text-green-300 border-green-500',
                                        'cancelled' => 'bg-red-500/20 text-red-300 border-red-500',
                                    ];
                                @endphp
                                <span class="px-4 py-2 rounded-lg border {{ $statusColors[$status] ?? 'bg-gray-500/20 text-gray-300 border-gray-500' }}">
                                    {{ translate_inc($status) }}
                                </span>

                                @if(!in_array($status, ['processing', 'completed']))
                                <button wire:click="cancelOrder('{{ $orderNumber }}')" 
                                        wire:confirm="{{ translate_inc('are_you_sure_cancel_order') }}"
                                        class="px-4 py-2 bg-red-500/20 hover:bg-red-500/30 border border-red-500 text-white rounded-lg transition-colors">
                                    {{ translate_inc('cancel_order') }}
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="p-4">
                        <div class="space-y-3">
                            @foreach($orderGroup as $order)
                            <div class="bg-white/5 rounded-lg p-4 border border-white/10">
                            
                                <div class="flex items-start gap-4">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-bold text-white mb-2"> 
                                              {{  localize(product_view($order->product_id)?->product_name)??'' }}

                                                  
                                     

 

                                        </h4>
                                        
                                        @if(!in_array($order->status, ['processing', 'completed']))
                                        <!-- Edit Mode -->
                                        <div class="grid md:grid-cols-4 gap-3 mb-3">
                                            
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">{{ translate_inc('original_price') }}</label>
                                                <input type="number" 
                                                       value="{{ $order->original_price }}"
                                                       disabled
                                                       class="w-full px-3 py-2 bg-white/5 border border-white/20 rounded text-gray-400 text-sm">
                                            </div>
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">{{ translate_inc('your_price_offer') }}</label>
                                                <input type="number" 
                                                       wire:model.live="editOfferPrices.{{ $order->id }}"
                                                        @if((product_view($order->product_id)?->negotiation ?? 0) == 0)
                                                        disabled
                                                        @endif
                                                       step="0.01"
                                                       placeholder="{{ $order->offer_price ?? $order->price }}"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">{{ translate_inc('discount_request') }} (%)</label>
                                                <input type="number" 
                                                       wire:model.live="editDiscounts.{{ $order->id }}"
                                                        @if((product_view($order->product_id)?->negotiation ?? 0) == 0)
                                                        disabled
                                                        @endif
                                                       min="0"
                                                       max="100"
                                                       placeholder="{{ $order->discount ?? 0 }}"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                            <div>
                                                <label class="text-xs text-blue-200 block mb-1">{{ translate_inc('quantity') }}</label>
                                                <input type="number" 
                                                       wire:model.live="editQuantities.{{ $order->id }}"
                                                       min="1"
                                                       placeholder="{{ $order->quantity }}"
                                                       class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                            </div>
                                        </div>
                                        @else
                                        <!-- View Only Mode -->
                                        <div class="grid md:grid-cols-4 gap-3 mb-3">
                                            <div>
                                                <p class="text-xs text-blue-200">{{ translate_inc('original_price') }}</p>
                                                <p class="text-white font-bold">{{ number_format($order->price, 2) }}</p>
                                            </div>
                                            @if($order->offer_price)
                                            <div>
                                                <p class="text-xs text-yellow-300">{{ translate_inc('your_offer') }}</p>
                                                <p class="text-yellow-400 font-bold">{{ number_format($order->offer_price, 2) }}</p>
                                            </div>
                                            @endif
                                            @if($order->offer_discount > 0)
                                            <div>
                                                <p class="text-xs text-purple-300">{{ translate_inc('discount_request') }}</p>
                                                <p class="text-purple-400 font-bold">{{ $order->offer_discount }}%</p>
                                            </div>
                                            @endif
                                            <div>
                                                <p class="text-xs text-green-200">{{ translate_inc('quantity') }}</p>
                                                <p class="text-green-400 font-bold">{{ $order->quantity }}</p>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="text-xs text-blue-200">
                                            <span>{{ translate_inc('organization') }}: {{ localize($order->organization?->name) }} ({{ $order->organization?->organization_number }})</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ translate_inc('branch') }}: {{ localize($order->branch?->name) }}  ({{ $order->branch?->branche_number }})</span>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        @if(!in_array($order->status, ['processing', 'completed']))
                                        <button wire:click="updateOrderItem({{ $order->id }})" 
                                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-lg transition-colors mb-2">
                                            {{ translate_inc('update') }}
                                        </button>
                                        <button wire:click="removeOrderItem({{ $order->id }})"
                                                wire:confirm="{{ translate_inc('are_you_sure_remove_item') }}"
                                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg transition-colors block w-full">
                                            {{ translate_inc('remove') }}
                                        </button>
                                        @else
                                        <div class="px-4 py-2 bg-white/5 rounded-lg">
                                            <p class="text-xs text-blue-200">{{ translate_inc('subtotal') }}</p>
                                            <p class="text-xl font-bold text-white">
                                                {{ number_format(($order->offer_price ?? $order->price) * $order->quantity, 2) }}
                                            </p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Order Total -->
                        <div class="mt-4 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-lg p-4 border border-blue-400/30">
                            <div class="flex justify-between items-center">
                                <span class="text-white text-lg font-bold">{{ translate_inc('order_total') }}</span>
                                <span class="text-2xl font-bold text-white">
                                    @php
                                        $orderTotal = $orderGroup->sum(function($order) {
                                            return ($order->offer_price ?? $order->price) * $order->quantity;
                                        });
                                    @endphp
                                    {{ number_format($orderTotal, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-12 border border-white/20 text-center">
                    <svg class="w-20 h-20 mx-auto text-blue-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-xl text-white font-bold mb-2">{{ translate_inc('no_orders_found') }}</p>
                    <p class="text-blue-200 mb-6">{{ translate_inc('start_creating_orders_to_see_them_here') }}</p>
                    <a href="{{ route('customer.purchase-request.products') }}" 
                       class="inline-block px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold rounded-lg transition-all">
                        {{ translate_inc('browse_products') }}
                    </a>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($orders->count() > 0)
            <div class="mt-6">
             </div>
            @endif
        </div>
    </div>
</div>