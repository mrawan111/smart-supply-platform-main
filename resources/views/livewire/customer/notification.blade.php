{{-- resources/views/livewire/customer/notification.blade.php --}}
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        {{ translate_inc('notifications') }}
                    </h1>
                    <p class="text-gray-600">
                        {{ translate_inc('notification_desc', ['count' => count($notifications)]) }}
                    </p>
                </div>
                
                @if(count($notifications) > 0)
                    <button 
                        wire:click="markAllAsRead"
                        class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all font-semibold text-sm"
                    >
                        {{ translate_inc('mark_all_read') }}
                    </button>
                @endif
            </div>
        </div>

        {{-- Notifications List --}}
        <div class="space-y-4">
            @forelse($notifications as $notification)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            {{-- Icon --}}
                            <div class="flex-shrink-0">
                                @if($notification['icon'] === 'shopping-bag')
                                    <div class="p-3 bg-{{ $notification['color'] }}-100 rounded-xl">
                                        <svg class="w-6 h-6 text-{{ $notification['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    </div>
                                @elseif($notification['icon'] === 'heart')
                                    <div class="p-3 bg-{{ $notification['color'] }}-100 rounded-xl">
                                        <svg class="w-6 h-6 text-{{ $notification['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    </div>
                                @else
                                    <div class="p-3 bg-gray-100 rounded-xl">
                                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-4 mb-2">
                                    <h3 class="text-lg font-bold text-gray-900">
                                        @if($notification['action'] === 'order_created')
                                            {{ translate_inc('order_created_title') }}
                                        @elseif($notification['action'] === 'wishlist_added')
                                            {{ translate_inc('wishlist_added_title') }}
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $notification['action'])) }}
                                        @endif
                                    </h3>
                                    
                                    <span class="text-xs text-gray-500 whitespace-nowrap">
                                        {{ $this->getTimeAgo($notification['created_at']) }}
                                    </span>
                                </div>

                                <p class="text-gray-700 mb-3">
                                    {{ $notification['description'] }}
                                </p>

                                {{-- Order Details --}}
                                @if(isset($notification['data']['order_id']))
                                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-gray-600">{{ translate_inc('order_id') }}:</span>
                                            <span class="font-semibold text-gray-900">#{{ $notification['data']['order_id'] }}</span>
                                        </div>
                                        
                                        @if(isset($notification['data']['product_id']))
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-600">{{ translate_inc('product_id') }}:</span>
                                                <span class="font-semibold text-gray-900">#{{ $notification['data']['product_id'] }}</span>
                                            </div>
                                        @endif

                                        @if(isset($notification['data']['quantity']))
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-600">{{ translate_inc('quantity') }}:</span>
                                                <span class="font-semibold text-gray-900">{{ $notification['data']['quantity'] }}</span>
                                            </div>
                                        @endif

                                        @if(isset($notification['data']['price']))
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-600">{{ translate_inc('price') }}:</span>
                                                <span class="font-bold text-purple-600">${{ number_format($notification['data']['price'], 2) }}</span>
                                            </div>
                                        @endif

                                        @if(isset($notification['data']['status']))
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-600">{{ translate_inc('status') }}:</span>
                                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                                    @if($notification['data']['status'] === 'completed') bg-green-100 text-green-700
                                                    @elseif($notification['data']['status'] === 'pending') bg-yellow-100 text-yellow-700
                                                    @elseif($notification['data']['status'] === 'processing') bg-blue-100 text-blue-700
                                                    @elseif($notification['data']['status'] === 'cancelled') bg-red-100 text-red-700
                                                    @else bg-gray-100 text-gray-700
                                                    @endif">
                                                    {{ ucfirst($notification['data']['status']) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                {{-- Action Buttons --}}
                                <div class="flex items-center gap-3 mt-4">
                                    @if($notification['action'] === 'order_created')
                                        <a href="/customer/orders/{{ $notification['data']['order_id'] ?? '' }}" 
                                           wire:navigate
                                           class="text-sm font-semibold text-purple-600 hover:text-purple-700 transition-colors">
                                            {{ translate_inc('view_order') }} →
                                        </a>
                                    @endif
                                    
                                    <button 
                                        wire:click="markAsRead({{ $notification['id'] }})"
                                        class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                                        {{ translate_inc('mark_as_read') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ translate_inc('no_notifications') }}</h3>
                    <p class="text-gray-600">{{ translate_inc('no_notifications_desc') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</div>