<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('weekly_coverage') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_all_organizations_coverage') }}</p>
            </div>
            <div class="text-6xl">📅</div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <input wire:model.live="search" type="text" 
                    placeholder="{{ translate_inc('search_address') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <select wire:model.live="filterOrganization" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filterDay" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_days') }}</option>
                    @foreach($days as $dayNum => $dayName)
                        <option value="{{ $dayNum }}">{{ $dayName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filterCity" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_cities') }}</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}">{{ localize($city->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filterBranch" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_branches') }}</option>
                    @foreach($branches as $branch)
                        @php
                            $branchName = is_string($branch->name) ? json_decode($branch->name, true) : $branch->name;
                        @endphp
                        <option value="{{ $branch->id }}">{{ localize($branchName) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filterStatus" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_status') }}</option>
                    <option value="1">{{ translate_inc('active') }}</option>
                    <option value="0">{{ translate_inc('inactive') }}</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Add Button -->
    <div class="mb-6 flex justify-end">
        <button wire:click="openModal" 
            class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold px-8 py-4 rounded-2xl shadow-lg transition duration-300 flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>{{ translate_inc('add_coverage') }}</span>
        </button>
    </div>

    <!-- Messages -->
    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-xl mb-6">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Coverage List -->
    <div class="space-y-4">
        @forelse($coverages as $coverage)
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3 flex-wrap">
                            @if($coverage->organization)
                                <span class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-full text-sm font-bold">
                                    🏢 {{ localize($coverage->organization->name) }}
                                </span>
                            @endif
                            <h3 class="text-2xl font-bold text-white">
                                {{ $days[$coverage->day_of_week] }}
                            </h3>
                            <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm font-medium">
                                {{ date('g:i A', strtotime($coverage->coverage_from)) }} - {{ date('g:i A', strtotime($coverage->coverage_to)) }}
                            </span>
                            @if($coverage->is_active)
                                <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ translate_inc('active') }}
                                </span>
                            @else
                                <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ translate_inc('inactive') }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('admin.weekly-coverages.show', $coverage->id) }}" 
                            class="bg-green-500/20 hover:bg-green-500/30 text-green-300 p-3 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </a>
                        <button wire:click="toggleStatus({{ $coverage->id }})" 
                            class="bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-300 p-3 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </button>
                        <button wire:click="edit({{ $coverage->id }})" 
                            class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $coverage->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete_coverage') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                    @if($coverage->city)
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>🏙️</span>
                            <span>{{ localize($coverage->city->name) }}</span>
                        </div>
                    @endif
                    @if($coverage->branch)
                        @php
                            $branchName = is_string($coverage->branch->name) ? json_decode($coverage->branch->name, true) : $coverage->branch->name;
                        @endphp
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>🏢</span>
                            <span>{{ localize($branchName) }}</span>
                        </div>
                    @endif
                    @if($coverage->distance)
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>📏</span>
                            <span>{{ translate_inc('coverage_radius') }}: {{ $coverage->distance }} km</span>
                        </div>
                    @endif
                    @if($coverage->address)
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>📍</span>
                            <span>{{ Str::limit($coverage->address, 40) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📅</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_coverage_schedules') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $coverages->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50" 
             x-data="{ mapInitialized: false }"
             x-init="
                setTimeout(() => {
                    if (!mapInitialized) {
                        initMapModal();
                        mapInitialized = true;
                    }
                }, 200);
             ">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-6xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_coverage') : translate_inc('add_new_coverage') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Messages -->
                    @if (session()->has('message'))
                        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-xl mb-6">
                            {{ session('message') }}
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-xl mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Organization Selection -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('organization') }} *</label>
                        <select wire:model.live="organization_id" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select_organization') }}</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                            @endforeach
                        </select>
                        @error('organization_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Day and Time -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('day_of_week') }} *</label>
                            <select wire:model="day_of_week" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_day') }}</option>
                                @foreach($days as $dayNum => $dayName)
                                    <option value="{{ $dayNum }}">{{ $dayName }}</option>
                                @endforeach
                            </select>
                            @error('day_of_week') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('coverage_from') }} *</label>
                            <input wire:model="coverage_from" type="time" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('coverage_from') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('coverage_to') }} *</label>
                            <input wire:model="coverage_to" type="time" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('coverage_to') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Branch, City and Status -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }} *</label>
                            <select wire:model="branch_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                {{ !$organization_id ? 'disabled' : '' }}>
                                <option value="">{{ translate_inc('select_branch') }}</option>
                                @foreach($branches as $branch)
                                    @php
                                        $branchName = is_string($branch->name) ? json_decode($branch->name, true) : $branch->name;
                                    @endphp
                                    <option value="{{ $branch->id }}">{{ localize($branchName) }}</option>
                                @endforeach
                            </select>
                            @error('branch_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            @if(!$organization_id)
                                <p class="text-gray-400 text-xs mt-1">{{ translate_inc('select_organization_first') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('city') }}</label>
                            <select wire:model="city_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_city') }}</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ localize($city->name) }}</option>
                                @endforeach
                            </select>
                            @error('city_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                            <select wire:model="is_active" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="1">{{ translate_inc('active') }}</option>
                                <option value="0">{{ translate_inc('inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Map Selection -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-white font-semibold">{{ translate_inc('select_location_on_map') }} *</label>
                            <button type="button" onclick="getCurrentLocation()" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-lg transition duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>{{ translate_inc('get_current_location') }}</span>
                            </button>
                        </div>
                        <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-4">
                            <div id="mapModal" style="height: 400px; border-radius: 12px;"></div>
                            <div class="mt-4 grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-white mb-2 text-sm">{{ translate_inc('latitude') }}</label>
                                    <input wire:model="latitude" type="text" id="latitudeInput"
                                        class="w-full bg-slate-600/50 text-white border border-slate-500 rounded-xl px-4 py-3 focus:outline-none">
                                    @error('latitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-white mb-2 text-sm">{{ translate_inc('longitude') }}</label>
                                    <input wire:model="longitude" type="text" id="longitudeInput"
                                        class="w-full bg-slate-600/50 text-white border border-slate-500 rounded-xl px-4 py-3 focus:outline-none">
                                    @error('longitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('address') }}</label>
                        <textarea wire:model="address" rows="2" id="addressInput"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('address') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Coverage Distance (Radius) -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('coverage_radius') }} ({{ translate_inc('km') }})</label>
                        <input wire:model="distance" type="number" min="1" max="100" step="1"
                            placeholder="{{ translate_inc('enter_coverage_radius') }}"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('distance') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        <p class="text-gray-400 text-xs mt-1">{{ translate_inc('coverage_radius_hint') }}</p>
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

    @push('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    <script>
        let mapModal, markerModal;
        
        function initMapModal() {
            if (mapModal) {
                mapModal.remove();
                mapModal = null;
            }

            const mapContainer = document.getElementById('mapModal');
            if (!mapContainer) {
                console.error('Map container not found');
                return;
            }

            const lat = parseFloat(@this.get('latitude')) || 30.0444;
            const lng = parseFloat(@this.get('longitude')) || 31.2357;

            try {
                mapModal = L.map('mapModal').setView([lat, lng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(mapModal);

                markerModal = L.marker([lat, lng], { 
                    draggable: true,
                    autoPan: true
                }).addTo(mapModal);

                markerModal.on('dragend', function(e) {
                    const latlng = e.target.getLatLng();
                    updateLocationFields(latlng.lat, latlng.lng);
                });

                mapModal.on('click', function(e) {
                    markerModal.setLatLng(e.latlng);
                    updateLocationFields(e.latlng.lat, e.latlng.lng);
                });

                setTimeout(() => {
                    mapModal.invalidateSize();
                }, 100);

            } catch (error) {
                console.error('Error initializing map:', error);
            }
        }

        function updateLocationFields(lat, lng) {
            @this.set('latitude', lat.toFixed(8));
            @this.set('longitude', lng.toFixed(8));

            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        @this.set('address', data.display_name);
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        }

        function getCurrentLocation() {
            if (!navigator.geolocation) {
                alert('{{ translate_inc("geolocation_not_supported") }}');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    if (mapModal && markerModal) {
                        mapModal.setView([lat, lng], 15);
                        markerModal.setLatLng([lat, lng]);
                    }

                    updateLocationFields(lat, lng);
                    alert('{{ translate_inc("location_obtained_successfully") }}');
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
                    alert(message);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        document.addEventListener('livewire:initialized', () => {
            Livewire.on('modalOpened', () => {
                setTimeout(() => {
                    initMapModal();
                }, 300);
            });
        });
    </script>
    @endpush
</div>
</div>