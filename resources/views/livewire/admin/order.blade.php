<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <div class="mx-auto">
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

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                📦 {{ translate_inc('orders_management') }}
            </h1>
            <p class="text-blue-200">
                {{ translate_inc('manage_all_orders_and_offers') }}
                @if($organizationFilter !== 'all')
                    - {{ translate_inc('filtered_by_organization') }}
                @endif
                @if($branchFilter !== 'all')
                    - {{ translate_inc('filtered_by_branch') }}
                @endif
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20">
                <div class="text-blue-300 text-sm mb-1">{{ translate_inc('total_orders') }}</div>
                <div class="text-2xl font-bold text-white">{{ number_format($statistics['total']) }}</div>
            </div>
            
            <div class="bg-yellow-500/10 backdrop-blur-lg rounded-xl p-4 border border-yellow-500/30">
                <div class="text-yellow-300 text-sm mb-1">{{ translate_inc('pending') }}</div>
                <div class="text-2xl font-bold text-yellow-400">{{ number_format($statistics['pending']) }}</div>
            </div>
            
            <div class="bg-blue-500/10 backdrop-blur-lg rounded-xl p-4 border border-blue-500/30">
                <div class="text-blue-300 text-sm mb-1">{{ translate_inc('processing') }}</div>
                <div class="text-2xl font-bold text-blue-400">{{ number_format($statistics['processing']) }}</div>
            </div>
            
            <div class="bg-green-500/10 backdrop-blur-lg rounded-xl p-4 border border-green-500/30">
                <div class="text-green-300 text-sm mb-1">{{ translate_inc('completed') }}</div>
                <div class="text-2xl font-bold text-green-400">{{ number_format($statistics['completed']) }}</div>
            </div>
            
            <div class="bg-red-500/10 backdrop-blur-lg rounded-xl p-4 border border-red-500/30">
                <div class="text-red-300 text-sm mb-1">{{ translate_inc('cancelled') }}</div>
                <div class="text-2xl font-bold text-red-400">{{ number_format($statistics['cancelled']) }}</div>
            </div>
            
            <div class="bg-pink-500/10 backdrop-blur-lg rounded-xl p-4 border border-pink-500/30">
                <div class="text-pink-300 text-sm mb-1">
                    {{ translate_inc('revenue') }}
                    @if($organizationFilter !== 'all' || $branchFilter !== 'all')
                        <span class="text-xs">({{ translate_inc('filtered') }})</span>
                    @endif
                </div>
                <div class="text-xl font-bold text-pink-400">{{ number_format($statistics['total_revenue'], 2) }}</div>
            </div>
        </div>

        <!-- Organization Revenue Breakdown -->
        @if($organizationRevenue->count() > 0 && $organizationFilter === 'all')
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <h3 class="text-white text-xl font-bold mb-4">🏢 {{ translate_inc('revenue_by_organization') }}</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($organizationRevenue as $org)
                <div class="bg-white/5 rounded-xl p-4 border border-white/10 hover:bg-white/10 transition-colors cursor-pointer"
                     wire:click="$set('organizationFilter', {{ $org['organization_id'] }})">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <div class="text-white font-semibold">{{ $org['organization_name'] }}</div>
                            <div class="text-blue-300 text-xs">{{ $org['organization_number'] }}</div>
                        </div>
                        <div class="bg-blue-500/20 px-2 py-1 rounded text-blue-400 text-xs">
                            {{ $org['orders_count'] }} {{ translate_inc('orders') }}
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-green-400">
                        {{ number_format($org['revenue'], 2) }}
                    </div>
                    <div class="text-xs text-blue-300 mt-1">{{ translate_inc('total_revenue') }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Branch Revenue Breakdown (when organization is selected) -->
        @if($branchRevenue->count() > 0 && $organizationFilter !== 'all' && $branchFilter === 'all')
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <h3 class="text-white text-xl font-bold mb-4">🏪 {{ translate_inc('revenue_by_branch') }}</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($branchRevenue as $branch)
                <div class="bg-white/5 rounded-xl p-4 border border-white/10 hover:bg-white/10 transition-colors cursor-pointer"
                     wire:click="$set('branchFilter', {{ $branch['branch_id'] }})">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <div class="text-white font-semibold">{{ $branch['branch_name'] }}</div>
                            <div class="text-blue-300 text-xs">{{ $branch['branch_number'] }}</div>
                        </div>
                        <div class="bg-purple-500/20 px-2 py-1 rounded text-purple-400 text-xs">
                            {{ $branch['orders_count'] }} {{ translate_inc('orders') }}
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-green-400">
                        {{ number_format($branch['revenue'], 2) }}
                    </div>
                    <div class="text-xs text-blue-300 mt-1">{{ translate_inc('total_revenue') }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Filters Section -->
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
            <div class="grid md:grid-cols-7 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label class="block text-white text-sm mb-2">{{ translate_inc('search') }}</label>
                    <input type="text" 
                           wire:model.live.debounce.500ms="searchTerm"
                           placeholder="{{ translate_inc('search_by_order_customer_product') }}..." 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                
                <!-- Status Filter -->
                <div>
                    <label class="block text-white text-sm mb-2">{{ translate_inc('status') }}</label>
                    <select wire:model.live="statusFilter" 
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($statusOptions as $value => $label)
                            <option value="{{ $value }}">{{ translate_inc($label) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Organization Filter -->
                <div>
                    <label class="block text-white text-sm mb-2">{{ translate_inc('organization') }}</label>
                    <select wire:model.live="organizationFilter" 
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="all">{{ translate_inc('all_organizations') }}</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}">
                                {{ localize($org->name) }} ({{ $org->organization_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Branch Filter -->
                <div>
                    <label class="block text-white text-sm mb-2">{{ translate_inc('branch') }}</label>
                    <select wire:model.live="branchFilter" 
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400"
                            @if($organizationFilter === 'all') disabled @endif>
                        <option value="all">{{ translate_inc('all_branches') }}</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">
                                {{ localize($branch->name) }} ({{ $branch->branche_number }})
                            </option>
                        @endforeach
                    </select>
                    @if($organizationFilter === 'all')
                        <p class="text-xs text-blue-300 mt-1">{{ translate_inc('select_organization_first') }}</p>
                    @endif
                </div>
                
                <!-- Date From -->
                <div>
                    <label class="block text-white text-sm mb-2">{{ translate_inc('from_date') }}</label>
                    <input type="date" 
                           wire:model.live="dateFrom"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                
                <!-- Date To -->
                <div>
                    <label class="block text-white text-sm mb-2">{{ translate_inc('to_date') }}</label>
                    <input type="date" 
                           wire:model.live="dateTo"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-4 flex flex-wrap gap-3">
                <button wire:click="exportOrders('csv')" 
                        class="px-6 py-2 bg-green-500/20 hover:bg-green-500/30 border border-green-500/50 text-white rounded-lg transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    📊 {{ translate_inc('export_csv') }}
                </button>
                
                <button wire:click="exportOrders('excel')" 
                        class="px-6 py-2 bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/50 text-white rounded-lg transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    📑 {{ translate_inc('export_excel') }}
                </button>
                
                @if($organizationFilter !== 'all' || $branchFilter !== 'all')
                <button wire:click="$set('organizationFilter', 'all')" 
                        class="px-6 py-2 bg-blue-500/20 hover:bg-blue-500/30 border border-blue-500/50 text-white rounded-lg transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                        <path d="M21 3v5h-5"></path>
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                        <path d="M3 21v-5h5"></path>
                    </svg>
                    🔄 {{ translate_inc('show_all') }}
                </button>
                @endif
                
                <!-- Export Info -->
                <div class="flex items-center text-blue-200 text-sm ml-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    {{ translate_inc('exports_apply_current_filters') }}
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-white/5">
                        <tr>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('order_number') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('customer') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('product') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('organization') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('price') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('discount') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('quantity') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('total') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('status') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('date') }}</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">{{ translate_inc('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($orders as $order)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-white font-semibold">#{{ $order->order_number }}</div>
                                <div class="text-blue-300 text-xs">{{ $order->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white">{{ $order->user?->name ?? translate_inc('guest') }} ({{ get_user_org_number($order->user_id, $order->organization_id) }})</div>
                                <div class="text-blue-300 text-xs">{{ $order->user?->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white">{{ localize($order->product?->product_name) ?? translate_inc('deleted_product') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white">{{ localize($order->organization?->name) ?? '-' }} ({{ $order->organization?->organization_number??'' }})</div>
                                <div class="text-blue-300 text-xs">{{ localize($order->branch?->name) ?? '-' }} ({{ $order->branch?->branche_number??'' }})</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-green-400 font-semibold">{{ number_format($order->price, 2) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($order->discount > 0)
                                    <span class="text-yellow-400 font-semibold">{{ $order->discount }}%</span>
                                @else
                                    <span class="text-blue-300">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white font-semibold">{{ $order->quantity }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-purple-400 font-bold">
                                    {{ number_format($order->price * $order->quantity * (1 - $order->discount / 100), 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                                    @elseif($order->status === 'completed') bg-green-500/20 text-green-400 border border-green-500/30
                                    @elseif($order->status === 'cancelled') bg-red-500/20 text-red-400 border border-red-500/30
                                    @elseif($order->status === 'processing') bg-blue-500/20 text-blue-400 border border-blue-500/30
                                    @else bg-gray-500/20 text-gray-400 border border-gray-500/30
                                    @endif">
                                    {{ translate_inc($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white text-sm">{{ $order->created_at->format('Y-m-d') }}</div>
                                <div class="text-blue-300 text-xs">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="/admin/orders/{{ $order->id }}" wire:navigate
                                       class="inline-flex items-center px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded transition-colors"
                                       title="{{ translate_inc('view') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        {{ translate_inc('view') }}
                                    </a>

                                    <button wire:click="viewOrderDetails({{ $order->id }})"
                                            class="inline-flex items-center px-3 py-1 bg-purple-500 hover:bg-purple-600 text-white text-sm rounded transition-colors"
                                            title="{{ translate_inc('fast_show') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                        </svg>
                                        {{ translate_inc('quick') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="px-6 py-12 text-center">
                                <div class="text-blue-300">
                                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="text-lg">{{ translate_inc('no_orders_found') }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-white/10">
                {{ $orders->links() }}
            </div>
        </div>

    </div>

    <!-- Order Details Modal (same as before) -->
    @if($showDetails && $selectedOrder)
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-gradient-to-br from-blue-900 to-purple-900 rounded-2xl border border-white/20 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white/10 backdrop-blur-lg border-b border-white/20 px-6 py-4 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-white">
                    {{ translate_inc('order_details') }} #{{ $selectedOrder->order_number }}
                </h2>
                <button wire:click="closeDetails" class="text-white hover:text-red-400 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-6">
                <!-- Status Update Section -->
                <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                    <h3 class="text-white font-bold mb-3">{{ translate_inc('update_status') }}</h3>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $statuses = [
                                'pending'          => ['bg' => 'yellow', 'color' => 'yellow'],
                                'processing'       => ['bg' => 'blue', 'color' => 'blue'],
                                'confirmed'        => ['bg' => 'indigo', 'color' => 'indigo'],
                                'on_hold'          => ['bg' => 'gray', 'color' => 'gray'],
                                'shipped'          => ['bg' => 'teal', 'color' => 'teal'],
                                'in_transit'       => ['bg' => 'cyan', 'color' => 'cyan'],
                                'out_for_delivery' => ['bg' => 'sky', 'color' => 'sky'],
                                'delivered'        => ['bg' => 'emerald', 'color' => 'emerald'],
                                'completed'        => ['bg' => 'green', 'color' => 'green'],
                                'cancelled'        => ['bg' => 'red', 'color' => 'red'],
                                'failed'           => ['bg' => 'rose', 'color' => 'rose'],
                                'returned'         => ['bg' => 'orange', 'color' => 'orange'],
                                'refunded'         => ['bg' => 'purple', 'color' => 'purple'],
                            ];
                        @endphp

                        @foreach($statuses as $status => $style)
                            <button 
                                wire:click="updateOrderStatus({{ $selectedOrder->id }}, '{{ $status }}')"
                                class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors
                                    @if($selectedOrder->status === $status)
                                        bg-{{ $style['bg'] }}-500 text-white
                                    @else
                                        bg-{{ $style['bg'] }}-500/20 text-{{ $style['color'] }}-400 
                                        hover:bg-{{ $style['bg'] }}-500/30
                                    @endif">
                                {{ translate_inc($status) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Order Information Grid -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-white font-bold mb-3">👤 {{ translate_inc('customer_information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('name') }}:</span>
                                <span class="text-white">{{ $selectedOrder->user?->name ?? translate_inc('guest') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('email') }}:</span>
                                <span class="text-white">{{ $selectedOrder->user?->email ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-white font-bold mb-3">🏢 {{ translate_inc('organization_information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('organization') }}:</span>
                                <span class="text-white">{{ localize($selectedOrder->organization?->name) ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('organization_number') }}:</span>
                                <span class="text-white">{{ $selectedOrder->organization?->organization_number ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('branch') }}:</span>
                                <span class="text-white">{{ localize($selectedOrder->branch?->name) ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('branch_number') }}:</span>
                                <span class="text-white">{{ $selectedOrder->branch?->branche_number ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-white font-bold mb-3">📦 {{ translate_inc('product_information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('product') }}:</span>
                                <span class="text-white">{{ localize($selectedOrder->product?->product_name) ?? translate_inc('deleted_product') }}</span>
                            </div>
                            @if($selectedOrder->product)
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('description') }}:</span>
                                <span class="text-white text-right">{{ localize($selectedOrder->product?->product_description) ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('stock_quantity') }}:</span>
                                <span class="text-white">{{ $selectedOrder->product->stock_quantity ?? '-' }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <h3 class="text-white font-bold mb-3">💰 {{ translate_inc('offer_pricing_information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('unit_price') }}:</span>
                                <span class="text-green-400 font-semibold">{{ number_format($selectedOrder->price, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('discount') }}:</span>
                                <span class="text-yellow-400 font-semibold">{{ $selectedOrder->discount }}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-300">{{ translate_inc('quantity') }}:</span>
                                <span class="text-white font-semibold">{{ $selectedOrder->quantity }}</span>
                            </div>
                            <div class="pt-2 border-t border-white/10 flex justify-between">
                                <span class="text-blue-300 font-bold">{{ translate_inc('total') }}:</span>
                                <span class="text-purple-400 font-bold text-lg">
                                    {{ number_format($selectedOrder->price * $selectedOrder->quantity * (1 - $selectedOrder->discount / 100), 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                    <h3 class="text-white font-bold mb-3">📅 {{ translate_inc('order_timeline') }}</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-blue-300">{{ translate_inc('created_at') }}:</span>
                            <span class="text-white">{{ $selectedOrder->created_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-blue-300">{{ translate_inc('updated_at') }}:</span>
                            <span class="text-white">{{ $selectedOrder->updated_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        @if($selectedOrder->deleted_at)
                        <div class="flex justify-between">
                            <span class="text-red-300">{{ translate_inc('deleted_at') }}:</span>
                            <span class="text-red-400">{{ $selectedOrder->deleted_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>