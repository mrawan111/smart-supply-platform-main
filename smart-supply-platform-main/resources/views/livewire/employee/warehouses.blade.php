<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('warehouses_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_organization_warehouses') }}</p>
            </div>
            <div class="text-6xl">🏭</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Search & Add -->
        <div class="lg:col-span-1 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_warehouse') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_warehouse') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Right Panel - Warehouses List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($warehouses as $warehouse)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex gap-4 flex-1">
                            <!-- Icon -->
                            <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-blue-500 rounded-xl flex items-center justify-center text-4xl">
                                🏭
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-2xl font-bold text-white">{{ $warehouse->name }}</h3>
                                    @if($warehouse->code)
                                        <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm font-mono">
                                            {{ $warehouse->code }}
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                    @if($warehouse->branch)
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <span>📍</span>
                                            <span>{{ translate_inc('branch') }}: {{ localize($warehouse->branch->name) }}</span>
                                        </div>
                                    @endif

                                    @if($warehouse->phone)
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <span>📱</span>
                                            <span>{{ $warehouse->phone }}</span>
                                        </div>
                                    @endif

                                    @if($warehouse->address)
                                        <div class="flex items-center gap-2 text-gray-300 md:col-span-2">
                                            <span>🗺️</span>
                                            <span>{{ Str::limit($warehouse->address, 50) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex gap-2">
                            <button wire:click="edit({{ $warehouse->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="delete({{ $warehouse->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_warehouse') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">🏭</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_warehouses') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $warehouses->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_warehouse') : translate_inc('add_new_warehouse') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Warehouse Name -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('warehouse_name') }} *</label>
                        <input wire:model="name" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('main_warehouse') }}">
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Warehouse Code -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('warehouse_code') }}</label>
                        <div class="flex gap-2">
                            <input wire:model="code" type="text" 
                                class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="WH-1234">
                            <button type="button" wire:click="generateCode"
                                class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        </div>
                        @error('code') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Branch Selection -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                        <select wire:model="branch_id" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select_branch') }}</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                            @endforeach
                        </select>
                        @error('branch_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('address') }}</label>
                        <textarea wire:model="address" rows="3"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('warehouse_address_placeholder') }}"></textarea>
                        @error('address') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('phone') }}</label>
                        <input wire:model="phone" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="+20 123 456 7890">
                        @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Location Section -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-white font-semibold">{{ translate_inc('location_coordinates') }}</label>
                            <button type="button" onclick="getLocation()" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-lg transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>{{ translate_inc('get_current_location') }}</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white mb-2 text-sm">{{ translate_inc('latitude') }}</label>
                                <input wire:model="latitude" type="text"   id="latitude"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="30.0444">
                                @error('latitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-white mb-2 text-sm">{{ translate_inc('longitude') }}</label>
                                <input wire:model="longitude" type="text"   id="longitude"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="31.2357">
                                @error('longitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Location Status Message -->
                        <div id="location-status" class="mt-2 text-sm hidden"></div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Geolocation Script -->
    <script>
        function getLocation() {
            const statusEl = document.getElementById('location-status');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            if (!navigator.geolocation) {
                showStatus('{{ translate_inc("geolocation_not_supported") }}', 'error');
                return;
            }

            showStatus('{{ translate_inc("getting_location") }}...', 'info');

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // Update input fields
                    latitudeInput.value = lat;
                    longitudeInput.value = lng;

                    // Trigger Livewire update
                    latitudeInput.dispatchEvent(new Event('input'));
                    longitudeInput.dispatchEvent(new Event('input'));

                    // Update Livewire component
                    @this.set('latitude', lat);
                    @this.set('longitude', lng);

                    showStatus('{{ translate_inc("location_obtained_successfully") }}', 'success');
                },
                function(error) {
                    let message = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = '{{ translate_inc("location_permission_denied") }}';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = '{{ translate_inc("location_unavailable") }}';
                            break;
                        case error.TIMEOUT:
                            message = '{{ translate_inc("location_timeout") }}';
                            break;
                        default:
                            message = '{{ translate_inc("location_error") }}';
                            break;
                    }
                    showStatus(message, 'error');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function showStatus(message, type) {
            const statusEl = document.getElementById('location-status');
            statusEl.classList.remove('hidden');
            
            // Remove existing classes
            statusEl.classList.remove('text-green-300', 'text-red-300', 'text-blue-300');
            
            // Add appropriate class based on type
            if (type === 'success') {
                statusEl.classList.add('text-green-300');
            } else if (type === 'error') {
                statusEl.classList.add('text-red-300');
            } else {
                statusEl.classList.add('text-blue-300');
            }
            
            statusEl.textContent = message;
            
            // Hide after 5 seconds for success messages
            if (type === 'success') {
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 5000);
            }
        }
    </script>
</div>