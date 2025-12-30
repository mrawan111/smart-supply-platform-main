<div>
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="px-4 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button onclick="window.history.back()" class="p-2 hover:bg-gray-100 rounded-full transition-all">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl lg:text-2xl font-black text-gray-900">{{ translate_inc('order_details') }}</h1>
                        <p class="text-sm text-gray-600">#{{ $order->order_number }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="px-4 lg:px-8 py-6 max-w-7xl mx-auto">
        <!-- Order Status Banner -->
        <div class="bg-gradient-to-r from-{{ $this->statusColor }}-500 to-{{ $this->statusColor }}-600 rounded-2xl p-6 mb-6 text-white animate-slide-in">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-white bg-opacity-20 p-4 rounded-xl">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black mb-1">{{ translate_inc('order_status') }}  {{ $order->status }}</h2>
                        <p class="text-white text-opacity-90">{{ translate_inc('order_number') }}: {{ $order->order_number }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a   href ="/customer/orders" wire:navigate  class="px-6 py-3 bg-white text-{{ $this->statusColor }}-600 rounded-xl font-bold hover:shadow-xl transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ translate_inc('track_shipment') }}
                    </a>
                </div>
            </div>
            <!-- Progress Bar -->
            @if($this->progressPercentage > 0)
            <div class="mt-6">
                <div class="bg-white bg-opacity-20 rounded-full h-3 overflow-hidden">
                    <div class="bg-white h-full rounded-full transition-all duration-500" style="width: {{ $this->progressPercentage }}%"></div>
                </div>
                <p class="text-sm text-white text-opacity-90 mt-2">{{ $this->progressPercentage }}% {{ translate_inc('completed') }}</p>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        {{ translate_inc('products') }} ({{ $order->quantity }} {{ translate_inc('items') }})
                    </h3>

                    <div class="space-y-4">
                        <!-- Product -->
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:shadow-md transition-all cursor-pointer">
                            @if($order->product && $order->product->image)
                            <img src="{{ asset('storage/' . $order->product->image) }}" alt="{{ $order->product->name }}" class="w-24 h-24 rounded-xl object-cover">
                            @else
                            <div class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-16 h-16 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                </svg>
                            </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 mb-1">{{ $order->product->name ?? translate_inc('product') }}</h4>
                                <p class="text-sm text-gray-600 mb-2">{{ $order->product->description ?? '' }}</p>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-bold">{{ translate_inc('quantity') }}: {{ $order->quantity }}</span>
                                </div>
                            </div>
                            <div class="text-left">
                                @if($order->discount > 0)
                                <p class="text-xs text-gray-500 line-through">{{ $order->price + $order->discount }} {{ translate_inc('currency') }}</p>
                                @endif
                                <p class="text-xl font-black text-gray-900">{{ $order->price }} {{ translate_inc('currency') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Order Summary -->
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                    <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        {{ translate_inc('order_summary') }}
                    </h3>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-gray-700">
                            <span>{{ translate_inc('subtotal') }}:</span>
                            <span class="font-bold">{{ $order->price * $order->quantity }} {{ translate_inc('currency') }}</span>
                        </div>
                        @if($order->discount > 0)
                        <div class="flex justify-between text-gray-700">
                            <span>{{ translate_inc('discount') }}:</span>
                            <span class="font-bold text-green-600">-{{ $order->discount }} {{ translate_inc('currency') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-gray-700">
                            <span>{{ translate_inc('delivery_fee') }}:</span>
                            <span class="font-bold text-green-600">{{ translate_inc('free') }}</span>
                        </div>
                        @php
                            $subtotal = ($order->price * $order->quantity) - $order->discount;
                            $tax = 0;
                            $total = $subtotal + $tax;
                        @endphp
                        <div class="flex justify-between text-gray-700">
                            <span>{{ translate_inc('tax') }} (0%):</span>
                            <span class="font-bold">{{ number_format($tax, 2) }} {{ translate_inc('currency') }}</span>
                        </div>
                        <div class="border-t-2 border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-black text-gray-900">{{ translate_inc('total') }}:</span>
                                <span class="text-3xl font-black text-blue-600">{{ number_format($total, 2) }} {{ translate_inc('currency') }}</span>
                            </div>
                        </div>
                    </div>

                    <button wire:click="downloadInvoice" class="w-full px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        {{ translate_inc('download_invoice') }}
                    </button>
                </div>

                <!-- Order Actions -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-black text-gray-900 mb-4">{{ translate_inc('order_actions') }}</h3>
                    <div class="space-y-3">
                        @if($this->canCancelOrder())
                        <button wire:click="openCancelModal" class="w-full px-4 py-3 bg-red-50 text-red-600 rounded-xl font-bold hover:bg-red-100 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            {{ translate_inc('cancel_order') }}
                        </button>
                        @endif
                        
                        @if($this->canEditAddress())
                        <button wire:click="openEditAddressModal" class="w-full px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            {{ translate_inc('edit_address') }}
                        </button>
                        @endif
                        
                        <button wire:click="openReportIssueModal" class="w-full px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ translate_inc('report_issue') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Order Modal -->
    @if($showCancelConfirmModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" wire:click="$set('showCancelConfirmModal', false)">
        <div class="bg-white rounded-2xl max-w-md w-full p-6" wire:click.stop>
            <h3 class="text-2xl font-black text-gray-900 mb-4">{{ translate_inc('confirm_cancel_order') }}</h3>
            <p class="text-gray-600 mb-6">{{ translate_inc('cancel_order_message') }}</p>
            <div class="flex gap-3">
                <button wire:click="$set('showCancelConfirmModal', false)" class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all">
                    {{ translate_inc('no_keep_order') }}
                </button>
                <button wire:click="cancelOrder" class="flex-1 px-4 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 transition-all">
                    {{ translate_inc('yes_cancel') }}
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Address Modal -->
    @if($showEditAddressModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 overflow-y-auto" wire:click="$set('showEditAddressModal', false)">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 my-8" wire:click.stop>
            <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('edit_delivery_address') }}</h3>
            
            <form wire:submit.prevent="updateAddress" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('recipient_name') }}</label>
                    <input wire:model="deliveryName" type="text" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none">
                    @error('deliveryName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('phone_number') }}</label>
                    <input wire:model="deliveryPhone" type="text" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none">
                    @error('deliveryPhone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('address') }}</label>
                    <textarea wire:model="deliveryAddress" rows="3" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none"></textarea>
                    @error('deliveryAddress') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('city') }}</label>
                    <input wire:model="deliveryCity" type="text" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none">
                    @error('deliveryCity') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('delivery_notes') }}</label>
                    <textarea wire:model="deliveryNotes" rows="2" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none" placeholder="{{ translate_inc('delivery_notes_placeholder') }}"></textarea>
                    @error('deliveryNotes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" wire:click="$set('showEditAddressModal', false)" class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all">
                        {{ translate_inc('cancel') }}
                    </button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all">
                        {{ translate_inc('save_changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Report Issue Modal -->
    @if($showReportIssueModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" wire:click="$set('showReportIssueModal', false)">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6" wire:click.stop>
            <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('report_issue') }}</h3>
            
            <form wire:submit.prevent="reportIssue" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('issue_type') }}</label>
                    <select wire:model="issueType" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none">
                        <option value="">{{ translate_inc('select_issue_type') }}</option>
                        @foreach($issueTypes as $key => $label)
                        <option value="{{ $key }}">{{ translate_inc('issue_type_' . $key) }}</option>
                        @endforeach
                    </select>
                    @error('issueType') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('issue_description') }}</label>
                    <textarea wire:model="issueDescription" rows="5" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none" placeholder="{{ translate_inc('describe_issue_placeholder') }}"></textarea>
                    @error('issueDescription') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" wire:click="$set('showReportIssueModal', false)" class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all">
                        {{ translate_inc('cancel') }}
                    </button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 transition-all">
                        {{ translate_inc('submit_report') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <style>
        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slide-in {
            animation: slide-in 0.5s ease-out;
        }
    </style>
</div>