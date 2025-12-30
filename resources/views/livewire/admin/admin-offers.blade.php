<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('all_offers_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('view_all_organization_offers') }}</p>
            </div>
            <div class="text-6xl">🎁</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_offers') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Organization Filter -->
            {{-- <div>
                <select wire:model.live="filter_organization" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                    @endforeach
                </select>
            </div> --}}

            <!-- Branch Filter -->
            <div>
                <select wire:model.live="filter_branch" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ localize($branch->name) }} ({{ $branch->branche_number }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filter_status" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_statuses') }}</option>
                    <option value="active">{{ translate_inc('active') }}</option>
                    <option value="inactive">{{ translate_inc('inactive') }}</option>
                    <option value="expired">{{ translate_inc('expired') }}</option>
                    <option value="draft">{{ translate_inc('draft') }}</option>
                </select>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4">
                {{ session('message') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mt-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Offers List -->
    <div class="space-y-4">
        @forelse($offers as $offer)
            @php
                $title = is_string($offer->title) ? json_decode($offer->title, true) : $offer->title;
                $description = is_string($offer->description) ? json_decode($offer->description, true) : $offer->description;
                $isActive = $offer->status === 'active';
                $isExpired = $offer->status === 'expired';
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 {{ $isActive ? 'border-2 border-green-500' : '' }} {{ $isExpired ? 'border-2 border-red-500' : '' }}">
                <div class="flex gap-6">
                    <!-- Offer Image -->
                    <div class="flex-shrink-0">
                        @if($offer->image)
                            <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ localize($title) }}" 
                                class="w-40 h-40 object-cover rounded-xl border-2 border-slate-600">
                        @else
                            <div class="w-40 h-40 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-6xl">
                                🎁
                            </div>
                        @endif
                    </div>

                    <!-- Offer Info -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="text-2xl font-bold text-white mb-1">{{ localize($title) ?? translate_inc('not_specified') }}</h3>
                                @if($description)
                                    <p class="text-slate-300 text-sm mb-2">{{ localize($description) }}</p>
                                @endif
                                
                                <!-- Organization Info -->
                                <div class="flex items-center gap-3 mt-2">
                                    <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-xs font-medium">
                                        🏢 {{ localize($offer->organization?->name) ?? translate_inc('no_organization') }}
                                    </span>
                                    @if($offer->branch)
                                        <span class="bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-full text-xs font-medium">
                                            📍 {{ localize($offer->branch->name) }} ({{ $offer->branch->branche_number }})
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                @if($offer->status === 'active')
                                    <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('active') }}</span>
                                @elseif($offer->status === 'inactive')
                                    <span class="bg-gray-500/20 text-gray-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('inactive') }}</span>
                                @elseif($offer->status === 'expired')
                                    <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('expired') }}</span>
                                @else
                                    <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('draft') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Discount Info -->
                        <div class="flex gap-4 mb-3 flex-wrap">
                            @if($offer->discount_percentage)
                                <div class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-xl">
                                    <span class="text-2xl font-bold">{{ $offer->discount_percentage }}%</span>
                                    <span class="text-sm ml-2">{{ translate_inc('discount') }}</span>
                                </div>
                            @endif
                            @if($offer->discount_amount)
                                <div class="bg-blue-500/20 text-blue-300 px-4 py-2 rounded-xl">
                                    <span class="text-2xl font-bold">{{ number_format($offer->discount_amount, 2) }}</span>
                                    <span class="text-sm ml-2">{{ translate_inc('currency') }}</span>
                                </div>
                            @endif
                            @if($offer->min_order_amount)
                                <div class="bg-yellow-500/20 text-yellow-300 px-4 py-2 rounded-xl text-sm">
                                    {{ translate_inc('min_order') }}: {{ number_format($offer->min_order_amount, 2) }}
                                </div>
                            @endif
                            @if($offer->total_price)
                                <div class="bg-green-500/20 text-green-300 px-4 py-2 rounded-xl text-sm">
                                    {{ translate_inc('total_price') }}: {{ number_format($offer->total_price, 2) }}
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="grid grid-cols-3 gap-3 text-sm mb-4">
                            @if($offer->start_date)
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>📅</span>
                                    <span>{{ translate_inc('start') }}: {{ $offer->start_date }}</span>
                                </div>
                            @endif
                            @if($offer->end_date)
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>⏰</span>
                                    <span>{{ translate_inc('end') }}: {{ $offer->end_date }}</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-2 text-gray-300">
                                <span>📦</span>
                                <span>{{ translate_inc('products') }}: {{ $offer->productChildren->count() }}</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 flex-wrap">
                            <!-- View Full Details (Navigate to dedicated page) -->
                            <a href="{{ route('admin.offers.show', $offer->id) }}" 
                                class="bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ translate_inc('view_full_details') }}
                            </a>

                            <!-- Quick View Modal -->
                            <button wire:click="viewOffer({{ $offer->id }})" 
                                class="bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                {{ translate_inc('quick_view') }}
                            </button>

                            <!-- Edit Button -->
                            {{-- <a href="{{ route('admin.offers.show', $offer->id) }}" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ translate_inc('edit') }}
                            </a> --}}

                            <!-- Activate/Deactivate -->
                            @if($offer->status !== 'active')
                                <button wire:click="activate({{ $offer->id }})" 
                                    class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ translate_inc('activate') }}
                                </button>
                            @else
                                <button wire:click="deactivate({{ $offer->id }})" 
                                    class="bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ translate_inc('deactivate') }}
                                </button>
                            @endif
                            
                            <!-- Delete Button -->
                            <button wire:click="delete({{ $offer->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_offer') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                {{ translate_inc('delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">🎁</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_offers_found') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $offers->links() }}
        </div>
    </div>

    <!-- Quick View Modal -->
    @if($showViewModal && $selectedOffer)
        @php
            $title = is_string($selectedOffer->title) ? json_decode($selectedOffer->title, true) : $selectedOffer->title;
            $description = is_string($selectedOffer->description) ? json_decode($selectedOffer->description, true) : $selectedOffer->description;
        @endphp
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50 overflow-y-auto">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-5xl w-full max-h-[90vh] overflow-y-auto shadow-2xl my-8">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-4">
                        <h3 class="text-3xl font-bold text-white">{{ translate_inc('quick_view') }}</h3>
                        <a href="{{ route('admin.offers.show', $selectedOffer->id) }}" 
                            class="bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 px-4 py-2 rounded-xl transition text-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                            {{ translate_inc('view_full_page') }}
                        </a>
                    </div>
                    <button wire:click="closeViewModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Offer Image -->
                    @if($selectedOffer->image)
                        <div class="flex justify-center">
                            <img src="{{ asset('storage/' . $selectedOffer->image) }}" alt="{{ localize($title) }}" 
                                class="max-w-md w-full h-64 object-cover rounded-2xl border-2 border-slate-600">
                        </div>
                    @endif

                    <!-- Basic Info -->
                    <div class="bg-slate-700/50 rounded-2xl p-6">
                        <h4 class="text-2xl font-bold text-white mb-4">{{ localize($title) }}</h4>
                        @if($description)
                            <p class="text-slate-300 mb-4">{{ localize($description) }}</p>
                        @endif

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-slate-400">{{ translate_inc('organization') }}:</span>
                                <span class="text-white ml-2">{{ localize($selectedOffer->organization?->name) }}</span>
                            </div>
                            @if($selectedOffer->branch)
                                <div>
                                    <span class="text-slate-400">{{ translate_inc('branch') }}:</span>
                                    <span class="text-white ml-2">{{ localize($selectedOffer->branch->name) }} ({{ $selectedOffer->branch->branche_number }})</span>
                                </div>
                            @endif
                            <div>
                                <span class="text-slate-400">{{ translate_inc('status') }}:</span>
                                <span class="text-white ml-2">{{ translate_inc($selectedOffer->status) }}</span>
                            </div>
                            @if($selectedOffer->start_date)
                                <div>
                                    <span class="text-slate-400">{{ translate_inc('start_date') }}:</span>
                                    <span class="text-white ml-2">{{ $selectedOffer->start_date }}</span>
                                </div>
                            @endif
                            @if($selectedOffer->end_date)
                                <div>
                                    <span class="text-slate-400">{{ translate_inc('end_date') }}:</span>
                                    <span class="text-white ml-2">{{ $selectedOffer->end_date }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Products in Offer -->
                    <div class="bg-slate-700/50 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-white mb-4">{{ translate_inc('products_in_offer') }} ({{ $selectedOffer->productChildren->count() }})</h4>
                        <div class="space-y-3">
                            @foreach($selectedOffer->productChildren as $child)
                                @php
                                    $childName = is_string($child->name) ? json_decode($child->name, true) : $child->name;
                                    $productName = is_string($child->product?->name) ? json_decode($child->product->name, true) : $child->product?->name;
                                @endphp
                                <div class="bg-slate-600/50 rounded-xl p-4 flex items-center gap-4">
                                    @if($child->image)
                                        <img src="{{ url_storage($child->image) }}" alt="{{ localize($childName) }}" 
                                            class="w-16 h-16 object-cover rounded-lg">
                                    @endif
                                    <div class="flex-1">
                                        <p class="text-white font-semibold">{{ localize($childName) ?? localize($productName) }}</p>
                                        <p class="text-slate-400 text-sm">{{ translate_inc('price') }}: {{ number_format($child->price, 2) }}</p>
                                        @if($child->pivot->custom_qty)
                                            <p class="text-slate-400 text-sm">{{ translate_inc('quantity') }}: {{ $child->pivot->custom_qty }}</p>
                                        @endif
                                        @if($child->pivot->custom_discount_percentage)
                                            <p class="text-purple-400 text-sm">{{ translate_inc('discount') }}: {{ $child->pivot->custom_discount_percentage }}%</p>
                                        @endif
                                        @if($child->pivot->custom_discount_amount)
                                            <p class="text-blue-400 text-sm">{{ translate_inc('discount_amount') }}: {{ number_format($child->pivot->custom_discount_amount, 2) }}</p>
                                        @endif
                                        @if($child->pivot->custom_price)
                                            <p class="text-green-400 text-sm">{{ translate_inc('custom_price') }}: {{ number_format($child->pivot->custom_price, 2) }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons in Modal -->
                    <div class="flex gap-3 justify-end pt-4 border-t border-slate-600">
                        <a href="{{ route('admin.offers.show', $selectedOffer->id) }}" 
                            class="bg-cyan-500 hover:bg-cyan-600 text-white px-6 py-3 rounded-xl transition font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ translate_inc('view_full_details') }}
                        </a>
                        {{-- <a href="{{ route('admin.offers.show', $selectedOffer->id) }}" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl transition font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ translate_inc('edit_offer') }}
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>