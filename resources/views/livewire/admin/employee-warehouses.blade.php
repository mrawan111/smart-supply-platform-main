<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header with Statistics -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('warehouses_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_all_warehouses') }}</p>
            </div>
            <div class="text-6xl">🏭</div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('total_warehouses') }}</p>
                        <p class="text-3xl font-bold text-white">{{ $statistics['total_warehouses'] }}</p>
                    </div>
                    <div class="text-4xl">🏢</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('organizations') }}</p>
                        <p class="text-3xl font-bold text-white">{{ $statistics['total_organizations'] }}</p>
                    </div>
                    <div class="text-4xl">🏛️</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('branches') }}</p>
                        <p class="text-3xl font-bold text-white">{{ $statistics['total_branches'] }}</p>
                    </div>
                    <div class="text-4xl">🌳</div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/70 text-sm">{{ translate_inc('with_stocks') }}</p>
                        <p class="text-3xl font-bold text-green-300">{{ $statistics['warehouses_with_stocks'] }}</p>
                    </div>
                    <div class="text-4xl">📦</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_warehouses') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Organization Filter -->
            <div>
                <select wire:model.live="filter_organization" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_organizations') }}</option>
                    @foreach($organizations as $organization)
                        <option value="{{ $organization->id }}">{{ localize($organization->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Branch Filter -->
            <div>
                <select wire:model.live="filter_branch" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Export Button -->
            <div>
                <button wire:click="exportWarehouses" 
                    class="w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ translate_inc('export') }}
                </button>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="flex flex-wrap gap-3">
            <button wire:click="openWarehouseModal" 
                class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-2 px-6 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ translate_inc('add_warehouse') }}
            </button>
            <button wire:click="resetFilters" 
                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 border border-red-500/50 rounded-xl px-4 py-2 text-sm transition">
                🔄 {{ translate_inc('reset_filters') }}
            </button>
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

    <!-- Bulk Actions Bar -->
    @if(count($selectedWarehouses) > 0)
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl p-4 mb-6 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-white font-bold text-lg">
                    ✓ {{ count($selectedWarehouses) }} {{ translate_inc('items_selected') }}
                </div>
                <div class="flex flex-wrap gap-3">
                    <button wire:click="bulkDelete" 
                        wire:confirm="{{ translate_inc('confirm_delete_warehouses') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        {{ translate_inc('delete_selected') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Select All Bar -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-4 mb-4 shadow-xl">
        <label class="flex items-center text-white cursor-pointer">
            <input type="checkbox" wire:model.live="selectAll" class="w-5 h-5 mr-3 rounded text-purple-500 focus:ring-purple-500">
            <span class="font-semibold">{{ translate_inc('select_all') }} ({{ $warehouses->total() }} {{ translate_inc('items') }})</span>
        </label>
    </div>

    <!-- Warehouses List -->
    <div class="space-y-4">
        @forelse($warehouses as $warehouse)
            @php
                $warehouseName = is_string($warehouse->name) ? json_decode($warehouse->name, true) : $warehouse->name;
                $organizationName = $warehouse->organization ? $warehouse->organization->name : '';
                $branchName = $warehouse->branch ? $warehouse->branch->name : '';
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                <div class="flex items-center gap-4">
                    <!-- Checkbox -->
                    <div class="flex-shrink-0">
                        <input type="checkbox" wire:model.live="selectedWarehouses" value="{{ $warehouse->id }}" 
                            class="w-6 h-6 rounded text-purple-500 focus:ring-purple-500">
                    </div>

                    <!-- Warehouse Icon -->
                    <div class="flex-shrink-0">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-blue-500 rounded-xl flex items-center justify-center text-3xl">
                            🏭
                        </div>
                    </div>

                    <!-- Warehouse Info -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="text-2xl font-bold text-white">{{ localize($warehouseName) }}</h3>
                                @if($warehouse->code)
                                    <p class="text-purple-400 font-medium">{{ $warehouse->code }}</p>
                                @endif
                                <p class="text-cyan-400 text-sm font-medium mt-1">
                                    🏢 {{ localize($organizationName) }}
                                    @if($warehouse->branch)
                                        <span class="ml-2">🌳 {{ localize($branchName) }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-slate-300 mb-3">
                            @if($warehouse->address)
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-purple-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ $warehouse->address }}</span>
                                </div>
                            @endif
                            @if($warehouse->phone)
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <span>{{ $warehouse->phone }}</span>
                                </div>
                            @endif
                            @if($warehouse->latitude && $warehouse->longitude)
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                    <span>{{ $warehouse->latitude }}, {{ $warehouse->longitude }}</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span>{{ $warehouse->stocks_count }} {{ translate_inc('stock_items') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-2 flex-shrink-0">
                        <button wire:click="editWarehouse({{ $warehouse->id }})" 
                            class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ translate_inc('edit') }}
                        </button>
                        <button wire:click="deleteWarehouse({{ $warehouse->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete_warehouse') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            {{ translate_inc('delete') }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">🏭</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_warehouses_found') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $warehouses->links() }}
        </div>
    </div>

    <!-- Warehouse Modal -->
    @if($showWarehouseModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_warehouse') : translate_inc('add_new_warehouse') }}
                    </h3>
                    <button wire:click="closeWarehouseModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'updateWarehouse' : 'storeWarehouse' }}">
                    <!-- Warehouse Name -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('warehouse_name') }} *</label>
                        <input type="text" wire:model="name"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Code -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('warehouse_code') }}</label>
                        <input type="text" wire:model="code" placeholder="Auto-generated if empty"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('code') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Organization -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('organization') }} *</label>
                        <select wire:model.live="organization_id"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}">{{ localize($organization->name) }}</option>
                            @endforeach
                        </select>
                        @error('organization_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Branch -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                        <select wire:model="branch_id"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select') }}</option>
                            @foreach($allBranches as $branch)
                                <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                            @endforeach
                        </select>
                        @error('branch_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('address') }}</label>
                        <textarea wire:model="address" rows="3"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('address') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('phone') }}</label>
                        <input type="text" wire:model="phone"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Coordinates -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('latitude') }}</label>
                            <input type="number" step="0.00000001" wire:model="latitude"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('latitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('longitude') }}</label>
                            <input type="number" step="0.00000001" wire:model="longitude"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('longitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ $isEdit ? translate_inc('update') : translate_inc('create') }}
                        </button>
                        <button type="button" wire:click="closeWarehouseModal"
                            class="flex-1 bg-slate-600 hover:bg-slate-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>