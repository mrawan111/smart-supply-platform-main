<div>
    <main class="px-4 lg:px-8 py-8">
        <div class="animate-slide-in">
            <!-- Page Title -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-3 bg-gradient-to-br from-purple-600 to-pink-600 rounded-xl shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900">{{ translate_inc('shopping_cart') }} 🛒</h2>
                        <p class="text-gray-600">{{ translate_inc('you_have') }} {{ $cartCount }} {{ translate_inc('items_in_cart') }}</p>
                    </div>
                </div>
            </div>

            @if($cartItems->isEmpty())
                <!-- Empty Cart -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 text-center">
                    <div class="mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">{{ translate_inc('cart_is_empty') }}</h3>
                    <p class="text-gray-600 mb-6">{{ translate_inc('add_items_to_cart_message') }}</p>
                    <a  wire:navigate  href="{{ route('customer.products') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        {{ translate_inc('browse_products') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $item)
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift">
                                <div class="flex gap-4">
                                    <!-- Product Image -->
                                    <div class="h-32 w-32 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                        @if($item->product_image)
                                            <img src="{{ url_storage($item->product_image) }}" 
                                                 alt="{{ localize($item->product_name) }}"
                                                 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-20 h-20 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between mb-2">
                                            <div>
                                                <h3  wire:click="viewProduct({{ $item->stock_id }}, {{ $item->product_id }})" class="text-lg font-black text-gray-900 mb-1">{{ localize($item->product_name) }}</h3>
                                                <div class="flex items-center gap-2 mb-2">
                                                    @if($item->category_name)
                                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">
                                                            {{ localize($item->category_name) }}
                                                        </span>
                                                    @endif
                                                    @if($item->brand_name)
                                                        <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-semibold">
                                                            {{ localize($item->brand_name) }}
                                                        </span>
                                                    @endif
                                                    <span class="px-2 py-1 {{ $item->stock_status === 'IN_STOCK' ? 'bg-green-100 text-green-700' : ($item->stock_status === 'LOW_STOCK' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }} text-xs rounded-full font-semibold">
                                                        {{ translate_inc($item->stock_status) }}
                                                    </span>
                                                </div>
                                                @if($item->discount_percentage > 0)
                                                    <div class="flex items-center gap-2">
                                                        <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full font-semibold">
                                                            {{ translate_inc('save') }} {{ number_format($item->discount_percentage, 0) }}%
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex gap-2">
                                                <button wire:click="moveToWishlist({{ $item->id }})" 
                                                        class="p-2 hover:bg-purple-50 rounded-lg transition-all"
                                                        title="{{ translate_inc('move_to_wishlist') }}">
                                                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                    </svg>
                                                </button>
                                                <button wire:click="removeItem({{ $item->id }})" 
                                                        class="p-2 hover:bg-red-50 rounded-lg transition-all"
                                                        wire:confirm="{{ translate_inc('confirm_remove_item') }}">
                                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Quantity and Price -->
                                        <div class="flex items-center justify-between mt-4">
                                            <div class="flex items-center gap-3 bg-gray-100 rounded-lg p-1">
                                                <button wire:click="decreaseQuantity({{ $item->id }})" 
                                                        class="w-8 h-8 flex items-center justify-center bg-white rounded-lg hover:bg-purple-100 transition-all"
                                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                    <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                    </svg>
                                                </button>
                                                <input type="number" 
                                                       value="{{ $item->quantity }}" 
                                                       wire:change="updateQuantity({{ $item->id }}, $event.target.value)"
                                                       class="w-12 text-center font-bold text-gray-900 bg-transparent border-0 quantity-input focus:outline-none"
                                                       min="1"
                                                       max="{{ $item->stock_quantity }}">
                                                <button wire:click="increaseQuantity({{ $item->id }})" 
                                                        class="w-8 h-8 flex items-center justify-center bg-white rounded-lg hover:bg-purple-100 transition-all"
                                                        {{ $item->quantity >= $item->stock_quantity ? 'disabled' : '' }}>
                                                    <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="text-left">
                                                @if($item->discount_percentage > 0)
                                                    <p class="text-xs text-gray-500 line-through">
                                                        {{ number_format($item->price_before_discount * $item->quantity, 2) }} {{ translate_inc('currency') }}
                                                    </p>
                                                @endif
                                                <p class="text-2xl font-black {{ $item->discount_percentage > 0 ? 'text-red-600' : 'text-blue-600' }}">
                                                    {{ number_format($item->item_subtotal, 2) }} {{ translate_inc('currency') }}
                                                </p>
                                                @if($item->quantity > 1)
                                                    <p class="text-xs text-gray-500">
                                                        {{ number_format($item->current_price, 2) }} {{ translate_inc('currency') }} / {{ translate_inc('piece') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Actions -->
                        <div class="flex gap-4">
                            <button wire:click="clearCart" 
                                    wire:confirm="{{ translate_inc('confirm_clear_cart') }}"
                                    class="px-6 py-3 bg-red-100 text-red-700 rounded-xl font-bold hover:bg-red-200 transition-all">
                                {{ translate_inc('clear_cart') }}
                            </button>
                            <a  wire:navigate  href="{{ route('customer.products') }}" 
                               class="px-6 py-3 bg-purple-100 text-purple-700 rounded-xl font-bold hover:bg-purple-200 transition-all">
                                {{ translate_inc('continue_shopping') }}
                            </a>
                        </div>

                        <!-- Continue Shopping -->
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-dashed border-purple-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-3 bg-purple-100 rounded-xl">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-black text-gray-900">{{ translate_inc('need_more') }}</h4>
                                        <p class="text-sm text-gray-600">{{ translate_inc('browse_thousands_of_products') }}</p>
                                    </div>
                                </div>
                                <a  wire:navigate  href="{{ route('customer.products') }}" 
                                   class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all">
                                    {{ translate_inc('browse_products') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-24">
                            <h3 class="text-xl font-black text-gray-900 mb-6">{{ translate_inc('order_summary') }}</h3>
                            
                            <!-- Coupon -->
                            <div class="mb-6">
                                {{-- <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('coupon_code') }}</label> --}}
                                {{-- <div class="flex gap-2">
                                    <input type="text" 
                                           wire:model="couponCode"
                                           placeholder="{{ translate_inc('enter_code') }}" 
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                           {{ $appliedCoupon ? 'disabled' : '' }}>
                                    @if($appliedCoupon)
                                        <button wire:click="removeCoupon" 
                                                class="px-6 py-3 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 transition-all">
                                            {{ translate_inc('remove') }}
                                        </button>
                                    @else
                                        <button wire:click="applyCoupon" 
                                                class="px-6 py-3 bg-purple-600 text-white rounded-lg font-bold hover:bg-purple-700 transition-all">
                                            {{ translate_inc('apply') }}
                                        </button>
                                    @endif
                                </div> --}}
                                @if($appliedCoupon)
                                    <p class="mt-2 text-sm text-green-600 font-semibold">
                                        ✓ {{ translate_inc('coupon_applied') }}: {{ $appliedCoupon['code'] }}
                                    </p>
                                @endif
                            </div>

                            <!-- Totals -->
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>{{ translate_inc('subtotal') }}</span>
                                    <span class="font-bold">{{ number_format($subtotal, 2) }} {{ translate_inc('currency') }}</span>
                                </div>
                                @if($discount > 0)
                                    <div class="flex justify-between text-gray-600">
                                        <span>{{ translate_inc('discount') }}</span>
                                        <span class="font-bold text-green-600">-{{ number_format($discount, 2) }} {{ translate_inc('currency') }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between text-gray-600">
                                    <span>{{ translate_inc('shipping') }}</span>
                                    <span class="font-bold {{ $shipping == 0 ? 'text-green-600' : '' }}">
                                        {{ $shipping == 0 ? translate_inc('free') : number_format($shipping, 2) . ' ' . translate_inc('currency') }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>{{ translate_inc('tax') }} ({{ $taxRate }}%)</span>
                                    <span class="font-bold">{{ number_format($tax, 2) }} {{ translate_inc('currency') }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-lg font-black text-gray-900">{{ translate_inc('total') }}</span>
                                        <span class="text-3xl font-black text-purple-600">{{ number_format($total, 2) }} {{ translate_inc('currency') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Checkout Button -->
                            <button wire:click="proceedToCheckout" 
                                    class="w-full px-6 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all mb-3 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                {{ translate_inc('proceed_to_checkout') }}
                            </button>

                            <!-- Payment Methods -->
                            <div class="mb-4">
                                <p class="text-xs text-gray-600 text-center mb-3">{{ translate_inc('payment_methods_available') }}</p>
                                <div class="flex justify-center gap-2">
                                    <div class="px-3 py-2 bg-gray-100 rounded-lg">
                                        <span class="text-xs font-bold text-gray-700">💳 {{ translate_inc('card') }}</span>
                                    </div>
                                    <div class="px-3 py-2 bg-gray-100 rounded-lg">
                                        <span class="text-xs font-bold text-gray-700">📱 {{ translate_inc('mada') }}</span>
                                    </div>
                                    <div class="px-3 py-2 bg-gray-100 rounded-lg">
                                        <span class="text-xs font-bold text-gray-700">💰 {{ translate_inc('cash') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Features -->
                            <div class="space-y-3 pt-4 border-t border-gray-200">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-green-100 rounded-lg">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ translate_inc('fast_secure_delivery') }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ translate_inc('secure_encrypted_payment') }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ translate_inc('flexible_return_policy') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>
</div>