<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('organization_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_branches_employees') }}</p>
            </div>
            <div class="text-6xl">🏢</div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex gap-4 mb-8">
        <a href="/employee/users" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm">
            <span class="text-2xl">👥</span>
            <span class="text-lg font-semibold">{{ translate_inc('employees') }}</span>
            <span class="bg-slate-600 text-white text-sm px-3 py-1 rounded-full">1</span>
        </a>
        <a href="/employee/roles" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm">
            <span class="text-2xl">🎭</span>
            <span class="text-lg font-semibold">{{ translate_inc('roles') }}</span>
        </a>
        <button class="flex items-center gap-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-2xl shadow-lg transition duration-300">
            <span class="text-2xl">📍</span>
            <span class="text-lg font-semibold">{{ translate_inc('branches') }}</span>
            <span class="bg-white/20 text-white text-sm px-3 py-1 rounded-full">1</span>
        </button>
        <a href="/employee/organization" wire:navigate class="flex items-center gap-3 bg-slate-700/50 hover:bg-slate-700/70 text-white px-8 py-4 rounded-2xl transition duration-300 backdrop-blur-sm ml-auto">
            <span class="text-2xl">🏢</span>
            <span class="text-lg font-semibold">{{ translate_inc('organization_data') }}</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Add Branch Form -->
        <div class="lg:col-span-1 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_branch') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_branch') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <!-- Right Panel - Branches List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($branches as $branch)
                @php
                    $name = is_string($branch->name) ? json_decode($branch->name, true) : $branch->name;
                @endphp
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-2xl font-bold text-white">{{ localize($name) ?? translate_inc('not_specified') }} ({{ $branch->branche_number }})</h3>
                                @if($branch->status === 'active')
                                    <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('active') }}</span>
                                @else
                                    <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-sm font-medium">{{ translate_inc('inactive') }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <button wire:click="edit({{ $branch->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="delete({{ $branch->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_branch') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                 <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm mb-4">
                        @if($branch->city)
                            <div class="flex items-center gap-2 text-gray-300">
                                <span>🏙️</span>
                                <span>{{ $branch->city }}</span>
                            </div>
                        @endif
                        @if($branch->phone)
                            <div class="flex items-center gap-2 text-gray-300">
                                <span>📱</span>
                                <span>{{ $branch->phone }}</span>
                            </div>
                        @endif
                        @if($branch->email)
                            <div class="flex items-center gap-2 text-gray-300">
                                <span>✉️</span>
                                <span>{{ $branch->email }}</span>
                            </div>
                        @endif
                        @if($branch->address)
                            <div class="flex items-center gap-2 text-gray-300">
                                <span>📍</span>
                                <span>{{ Str::limit($branch->address, 30) }}</span>
                            </div>
                        @endif
                         
                        
                    </div>

                    <!-- Institutional Works -->
                    @if($branch->institutionalWorks->count() > 0)
                        <div class="mt-4 pt-4 border-t border-slate-700">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-sm font-semibold text-gray-400">{{ translate_inc('institutional_works') }}:</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($branch->institutionalWorks as $branchWork)
                                    @php
                                        $workTitle = is_string($branchWork->institutionalWork->title) 
                                            ? json_decode($branchWork->institutionalWork->title, true) 
                                            : $branchWork->institutionalWork->title;
                                    @endphp
                                    <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-lg text-xs">
                                        {{ localize($workTitle) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">🏢</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_branches') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $branches->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_branch') : translate_inc('add_new_branch') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Name Fields -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch_name_ar') }} *</label>
                            <input wire:model="name_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('main_branch') }}">
                            @error('name_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch_name_en') }} *</label>
                            <input wire:model="name_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Main Branch">
                            @error('name_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                          <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('branche_number') }} *</label>
                            <input wire:model="branche_number" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Main Branch">
                            @error('branche_number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description_ar" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                    </div>

                    <!-- Institutional Works Selection -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('institutional_works') }}</label>
                        <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-4 max-h-60 overflow-y-auto">
                            <div class="grid grid-cols-2 gap-3">
                                @foreach($institutionalWorks as $work)
                                    @php
                                        $workTitle = is_string($work->title) 
                                            ? json_decode($work->title, true) 
                                            : $work->title;
                                    @endphp
                                    <label class="flex items-start gap-2 cursor-pointer hover:bg-slate-600/30 p-2 rounded-lg transition">
                                        <input type="checkbox" 
                                            wire:model="selectedInstitutionalWorks" 
                                            value="{{ $work->id }}"
                                            class="mt-1 rounded border-slate-500 text-purple-500 focus:ring-purple-500">
                                        <span class="text-white text-sm">{{ localize($workTitle) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @error('selectedInstitutionalWorks') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Location Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('city') }}</label>
                            <select wire:model="city_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select') }}</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ localize($city->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('address') }}</label>
                            <input wire:model="address" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Contact Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('phone') }}</label>
                            <input wire:model="phone" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('email') }}</label>
                            <input wire:model="email" type="email" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <!-- Location Coordinates -->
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
                        <div>
    <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('google_map') }}</label>
    <input type="text" wire:model.blur="google_map" 
        class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white placeholder-white/40 backdrop-blur-xl"
        placeholder="{{ translate_inc('Paste_Google_Maps_link_here') }}">
    @error('google_map') <span class="text-red-300 text-sm">{{ $message }}</span> @enderror
</div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white mb-2 text-sm">{{ translate_inc('latitude') }}</label>
                                <input wire:model="latitude" type="text" id="latitude"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="30.0444">
                                @error('latitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-white mb-2 text-sm">{{ translate_inc('longitude') }}</label>
                                <input wire:model="longitude" type="text" id="longitude"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="31.2357">
                                @error('longitude') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div id="location-status" class="mt-2 text-sm hidden"></div>
                    </div>

                    <!-- Manager and Status -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('manager') }}</label>
                            <select wire:model="manager_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_manager') }}</option>
                                @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}">{{ $manager->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                            <select wire:model="status" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="active">{{ translate_inc('active') }}</option>
                                <option value="inactive">{{ translate_inc('inactive') }}</option>
                            </select>
                        </div>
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

                    latitudeInput.value = lat;
                    longitudeInput.value = lng;

                    latitudeInput.dispatchEvent(new Event('input'));
                    longitudeInput.dispatchEvent(new Event('input'));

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
            statusEl.classList.remove('text-green-300', 'text-red-300', 'text-blue-300');
            
            if (type === 'success') {
                statusEl.classList.add('text-green-300');
            } else if (type === 'error') {
                statusEl.classList.add('text-red-300');
            } else {
                statusEl.classList.add('text-blue-300');
            }
            
            statusEl.textContent = message;
            
            if (type === 'success') {
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 5000);
            }
        }
    </script>
</div>