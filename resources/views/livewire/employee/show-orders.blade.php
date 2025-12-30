<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <div class="mx-auto max-w-7xl">
        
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

        <!-- Header with Back Button -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <a href="/employee/orders"  wire:navigate class="inline-flex items-center text-blue-300 hover:text-blue-200 mb-4 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    {{ translate_inc('back_to_orders') }}
                </a>
                <h1 class="text-4xl font-bold text-white mb-2">
                    📦 {{ translate_inc('order_details') }} #{{ $order->order_number }}
                </h1>
                <p class="text-blue-200">
                    {{ translate_inc('view_and_manage_order') }}
                </p>
            </div>
            
            <!-- Quick Actions -->
            <div class="flex gap-3">
                <button onclick="window.print()" 
                        class="px-4 py-2 bg-blue-500/20 hover:bg-blue-500/30 border border-blue-500/50 text-white rounded-lg transition-colors">
                    🖨️ {{ translate_inc('print') }}
                </button>
                <button wire:click="deleteOrder" 
                        wire:confirm="{{ translate_inc('are_you_sure_delete_order') }}"
                        class="px-4 py-2 bg-red-500/20 hover:bg-red-500/30 border border-red-500/50 text-white rounded-lg transition-colors">
                    🗑️ {{ translate_inc('delete') }}
                </button>
            </div>
        </div>

        <!-- Order Status Badge -->
        <div class="mb-6">
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20 inline-block">
                <span class="text-blue-300 text-sm mr-3">{{ translate_inc('current_status') }}:</span>
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    @if($order->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                    @elseif($order->status === 'completed') bg-green-500/20 text-green-400 border border-green-500/30
                    @elseif($order->status === 'cancelled') bg-red-500/20 text-red-400 border border-red-500/30
                    @elseif($order->status === 'processing') bg-blue-500/20 text-blue-400 border border-blue-500/30
                    @elseif($order->status === 'confirmed') bg-indigo-500/20 text-indigo-400 border border-indigo-500/30
                    @elseif($order->status === 'shipped') bg-teal-500/20 text-teal-400 border border-teal-500/30
                    @elseif($order->status === 'delivered') bg-emerald-500/20 text-emerald-400 border border-emerald-500/30
                    @else bg-gray-500/20 text-gray-400 border border-gray-500/30
                    @endif">
                    {{ translate_inc($order->status) }}
                </span>
            </div>
        </div>

        <!-- Status Update Section -->
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                {{ translate_inc('update_status') }}
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
                @foreach($statuses as $status => $style)
                    <button 
                        wire:click="updateOrderStatus('{{ $status }}')"
                        class="px-4 py-3 rounded-lg text-sm font-semibold transition-all transform hover:scale-105
                            @if($order->status === $status)
                                bg-{{ $style['bg'] }}-500 text-white shadow-lg
                            @else
                                bg-{{ $style['bg'] }}-500/20 text-{{ $style['color'] }}-400 
                                hover:bg-{{ $style['bg'] }}-500/30 border border-{{ $style['bg'] }}-500/30
                            @endif">
                        {{ translate_inc($status) }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid lg:grid-cols-3 gap-6 mb-6">
            
            <!-- Left Column - Customer & Product Info -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Customer Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        {{ translate_inc('customer_information') }}
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('name') }}</div>
                            <div class="text-white font-semibold">{{ $order->user?->name ?? translate_inc('guest') }} ({{  get_user_org_number($order->user_id, get_user_organization()->organization_id)  }})</div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('phone_number') }}</div>
                            <div class="text-white font-semibold">{{ $order->user?->number ?? '-' }}</div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('email') }}</div>
                            <div class="text-white font-semibold break-all">{{ $order->user?->email ?? '-' }}</div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('ip_address') }}</div>
                            <div class="text-white font-semibold">{{ $order->ip ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        {{ translate_inc('product_information') }}
                    </h3>
                    <div class="space-y-4">
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('product_name') }}</div>
                            <div class="text-white font-semibold text-lg">
                                {{ localize($order->product?->product_name) ?? translate_inc('deleted_product') }}
                            </div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('description') }}</div>
                            <div class="text-white">
                                {{ localize($order->product?->parent_product_description) ?? '-' }}
                            </div>
                        </div>
                        @if($order->product)
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="bg-white/5 rounded-lg p-4">
                                <div class="text-blue-300 text-sm mb-1">{{ translate_inc('stock_quantity') }}</div>
                                <div class="text-white font-semibold">{{ $order->product->stock_quantity ?? '-' }}</div>
                            </div>
                            <div class="bg-white/5 rounded-lg p-4">
                                <div class="text-blue-300 text-sm mb-1">{{ translate_inc('product_code') }}</div>
                                <div class="text-white font-semibold">{{ $order->product->sku ?? '-' }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Organization Information -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        {{ translate_inc('organization_information') }}
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('organization') }}</div>
                            <div class="text-white font-semibold">{{ localize($order->organization?->name) ?? '-' }}  </div>
                            <div class="text-blue-300 text-xs mt-1">({{ $order->organization?->organization_number ?? '' }})</div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-4">
                            <div class="text-blue-300 text-sm mb-1">{{ translate_inc('branch') }}</div>
                            <div class="text-white font-semibold">{{ localize($order->branch?->name) ?? '-' }}</div>
                            <div class="text-blue-300 text-xs mt-1">({{ $order->branch?->branche_number ?? '' }})</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column - Pricing & Timeline -->
            <div class="space-y-6">
                
                <!-- Offer Pricing -->
                <div class="bg-gradient-to-br from-purple-500/20 to-pink-500/20 backdrop-blur-lg rounded-2xl p-6 border border-purple-500/30">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ translate_inc('offer_pricing_information') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('unit_price') }}</span>
                            <span class="text-green-400 font-bold text-lg">{{ number_format($order->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('quantity') }}</span>
                            <span class="text-white font-bold">{{ $order->quantity }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('discount') }}</span>
                            <span class="text-yellow-400 font-bold">{{ $order->discount }}%</span>
                        </div>
                        <div class="flex justify-between items-center py-3 bg-white/5 rounded-lg px-3 mt-4">
                            <span class="text-white font-bold text-lg">{{ translate_inc('total') }}</span>
                            <span class="text-purple-400 font-bold text-2xl">
                                {{ number_format($order->price * $order->quantity * (1 - $order->discount / 100), 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Real Product Pricing -->
                @if($order->product)
                <div class="bg-gradient-to-br from-green-500/20 to-emerald-500/20 backdrop-blur-lg rounded-2xl p-6 border border-green-500/30">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        {{ translate_inc('real_pricing_information') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('unit_price') }}</span>
                            <span class="text-green-400 font-bold text-lg">{{ number_format($order->product->product_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('quantity') }}</span>
                            <span class="text-white font-bold">{{ $order->product->stock_quantity }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-blue-200">{{ translate_inc('discount') }}</span>
                            <span class="text-yellow-400 font-bold">{{ $order->product->product_price_discount }}%</span>
                        </div>
                        <div class="flex justify-between items-center py-3 bg-white/5 rounded-lg px-3 mt-4">
                            <span class="text-white font-bold text-lg">{{ translate_inc('total') }}</span>
                            <span class="text-green-400 font-bold text-2xl">
                                {{ number_format($order->product->product_price * $order->product->stock_quantity * (1 - $order->product->product_price_discount / 100), 2) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Order Timeline -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-white font-bold text-lg mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ translate_inc('order_timeline') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="bg-white/5 rounded-lg p-3">
                            <div class="text-blue-300 text-xs mb-1">{{ translate_inc('created_at') }}</div>
                            <div class="text-white font-semibold">{{ $order->created_at->format('Y-m-d H:i:s') }}</div>
                            <div class="text-blue-300 text-xs mt-1">{{ $order->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="bg-white/5 rounded-lg p-3">
                            <div class="text-blue-300 text-xs mb-1">{{ translate_inc('updated_at') }}</div>
                            <div class="text-white font-semibold">{{ $order->updated_at->format('Y-m-d H:i:s') }}</div>
                            <div class="text-blue-300 text-xs mt-1">{{ $order->updated_at->diffForHumans() }}</div>
                        </div>
                        @if($order->deleted_at)
                        <div class="bg-red-500/10 rounded-lg p-3 border border-red-500/30">
                            <div class="text-red-300 text-xs mb-1">{{ translate_inc('deleted_at') }}</div>
                            <div class="text-red-400 font-semibold">{{ $order->deleted_at->format('Y-m-d H:i:s') }}</div>
                            <div class="text-red-300 text-xs mt-1">{{ $order->deleted_at->diffForHumans() }}</div>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>