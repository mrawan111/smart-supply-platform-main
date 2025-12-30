<div>
    {{-- resources/views/livewire/customer/partials/notifications.blade.php --}}
<div class="relative" x-data="{ open: false }" @click.away="open = false">
    {{-- Notification Bell Button --}}
    <button 
        @click="open = !open" 
        class="relative p-2 hover:bg-white/20 rounded-lg transition-all"
        aria-label="Notifications"
    >
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full animate-pulse"></span>
        @endif
    </button>

    {{-- Dropdown Menu --}}
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
        class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50"
        style="display: none;"
    >
        {{-- Header --}}
        <div class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-gray-900">{{ translate_inc('notifications') }}</h3>
                @if($unreadCount > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        {{ $unreadCount }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Notifications List --}}
        <div class="max-h-96 overflow-y-auto custom-scrollbar">
            @forelse($notifications as $notification)
                <a 
                    href="/customer/notifications" 
                    wire:navigate 
                    class="flex items-start gap-3 p-4 hover:bg-gray-50 transition-all border-b border-gray-100"
                    @click="open = false"
                >
                    {{-- Icon --}}
                    <div class="p-2 {{ $notification['bg_color'] }} rounded-lg flex-shrink-0">
                        @switch($notification['icon_type'])
                            @case('shopping-bag')
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                @break

                            @case('heart')
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                @break

                            @case('check')
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                @break

                            @case('refresh')
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                @break

                            @case('x-circle')
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                @break

                            @default
                                <svg class="w-5 h-5 {{ $notification['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                        @endswitch
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">
                            {{ $notification['title'] }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                            {{ $notification['description'] }}
                        </p>
                        <p class="text-xs text-purple-600 mt-2">
                            {{ $notification['time_ago'] }}
                        </p>
                    </div>
                </a>
            @empty
                {{-- Empty State --}}
                <div class="p-8 text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">{{ translate_inc('no_notifications') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ translate_inc('no_notifications_desc') }}</p>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        <div class="p-3 bg-gray-50 border-t border-gray-100">
            <a 
                href="/customer/notifications" 
                wire:navigate 
                class="text-sm font-bold text-purple-600 hover:text-purple-700 block text-center transition-colors"
                @click="open = false"
            >
                {{ translate_inc('view_all_notifications') }}
            </a>
        </div>
    </div>
</div>

{{-- Custom Scrollbar Styles --}}
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #c4b5fd;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #a78bfa;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
</div>