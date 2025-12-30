<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-4 mb-2">
                    <a href="{{ route('admin.weekly-coverages') }}" 
                        class="text-white/80 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <h1 class="text-5xl font-bold text-white">{{ translate_inc('coverage_details') }}</h1>
                </div>
                <p class="text-xl text-white/90">{{ $days[$coverage->day_of_week] }} - {{ translate_inc('detailed_view') }}</p>
                @if($coverage->organization)
                    <p class="text-lg text-white/80 mt-2">🏢 {{ localize($coverage->organization->name) }}</p>
                @endif
            </div>
            <div class="text-6xl">📍</div>
        </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Coverage Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                    <span>📋</span>
                    {{ translate_inc('basic_information') }}
                </h2>

                <div class="grid grid-cols-2 gap-6">
                    @if($coverage->organization)
                        <div class="col-span-2">
                            <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('organization') }}</label>
                            <p class="text-white text-lg font-semibold flex items-center gap-2">
                                <span>🏢</span>
                                {{ localize($coverage->organization->name) }}
                            </p>
                        </div>
                    @endif

                    <div>
                        <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('day_of_week') }}</label>
                        <p class="text-white text-lg font-semibold">{{ $days[$coverage->day_of_week] }}</p>
                    </div>

                    <div>
                        <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('coverage_time') }}</label>
                        <p class="text-white text-lg font-semibold">
                            {{ date('g:i A', strtotime($coverage->coverage_from)) }} - {{ date('g:i A', strtotime($coverage->coverage_to)) }}
                        </p>
                    </div>

                    @if($coverage->branch)
                        @php
                            $branchName = is_string($coverage->branch->name) ? json_decode($coverage->branch->name, true) : $coverage->branch->name;
                        @endphp
                        <div>
                            <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('assigned_branch') }}</label>
                            <p class="text-white text-lg font-semibold">{{ localize($branchName) }}</p>
                        </div>
                    @endif

                    @if($coverage->distance)
                        <div>
                            <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('coverage_radius') }}</label>
                            <p class="text-white text-lg font-semibold flex items-center gap-2">
                                <span>📏</span>
                                {{ $coverage->distance }} km
                            </p>
                        </div>
                    @endif

                    @if($coverage->city)
                        <div>
                            <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('city') }}</label>
                            <p class="text-white text-lg font-semibold">{{ localize($coverage->city->name) }}</p>
                        </div>
                    @endif

                    <div>
                        <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('status') }}</label>
                        <p>
                            @if($coverage->is_active)
                                <span class="bg-green-500/20 text-green-300 px-4 py-2 rounded-lg text-sm font-medium">
                                    {{ translate_inc('active') }}
                                </span>
                            @else
                                <span class="bg-red-500/20 text-red-300 px-4 py-2 rounded-lg text-sm font-medium">
                                    {{ translate_inc('inactive') }}
                                </span>
                            @endif
                        </p>
                    </div>

                    @if($coverage->address)
                        <div class="col-span-2">
                            <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('address') }}</label>
                            <p class="text-white text-lg">{{ $coverage->address }}</p>
                        </div>
                    @endif

                    <div>
                        <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('latitude') }}</label>
                        <p class="text-white text-lg font-mono">{{ $coverage->latitude }}</p>
                    </div>

                    <div>
                        <label class="text-gray-400 text-sm block mb-1">{{ translate_inc('longitude') }}</label>
                        <p class="text-white text-lg font-mono">{{ $coverage->longitude }}</p>
                    </div>
                </div>
            </div>

            <!-- Map Display -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                    <span>🗺️</span>
                    {{ translate_inc('location_map') }}
                </h2>

                <div id="detailMap" style="height: 500px; border-radius: 16px;"></div>

                @if($coverage->distance)
                    <div class="mt-4 bg-purple-500/10 border border-purple-500/30 rounded-xl p-4">
                        <p class="text-purple-300 text-sm">
                            <span class="font-semibold">{{ translate_inc('coverage_radius') }}:</span> {{ $coverage->distance }} km
                            <span class="text-gray-400">- {{ translate_inc('shown_as_circle_on_map') }}</span>
                        </p>
                    </div>
                @endif
            </div>

            <!-- Related Coverages for Same Branch -->
            @if(count($availableCoverages) > 0)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                        <span>📅</span>
                        {{ translate_inc('other_coverages_same_branch') }}
                        <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm">
                            {{ count($availableCoverages) }}
                        </span>
                    </h2>

                    <div class="space-y-3">
                        @foreach($availableCoverages as $relatedCoverage)
                            <div class="bg-slate-700/30 rounded-xl p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-white font-semibold">{{ $days[$relatedCoverage['day_of_week']] }}</h3>
                                        <p class="text-gray-400 text-sm">
                                            {{ date('g:i A', strtotime($relatedCoverage['coverage_from'])) }} - 
                                            {{ date('g:i A', strtotime($relatedCoverage['coverage_to'])) }}
                                        </p>
                                        @if($relatedCoverage['city'])
                                            <p class="text-gray-500 text-xs mt-1">
                                                {{ localize($relatedCoverage['city']['name']) }}
                                            </p>
                                        @endif
                                    </div>
                                    <a href="{{ route('admin.weekly-coverages.show', $relatedCoverage['id']) }}"
                                        class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-3 py-2 rounded-lg text-sm transition">
                                        {{ translate_inc('view') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Panel - Nearby Branches -->
        <div class="lg:col-span-1">
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl sticky top-6">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                    <span>🎯</span>
                    {{ translate_inc('nearby_branches') }}
                </h2>

                <!-- Radius Selector -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-semibold">
                        {{ translate_inc('search_radius') }}: <span class="text-purple-300">{{ $selectedRadius }} km</span>
                    </label>
                    <input type="range" wire:model.live="selectedRadius" min="1" max="50" step="1"
                        class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer">
                    <div class="flex justify-between text-xs text-gray-400 mt-1">
                        <span>1 km</span>
                        <span>50 km</span>
                    </div>
                </div>

                <!-- Current Branch Info -->
                @if($coverage->branch)
                    @php
                        $currentBranchName = is_string($coverage->branch->name) ? json_decode($coverage->branch->name, true) : $coverage->branch->name;
                    @endphp
                    <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-green-300">✓</span>
                            <span class="text-white font-semibold text-sm">{{ translate_inc('current_branch') }}</span>
                        </div>
                        <h3 class="text-white font-bold">{{ localize($currentBranchName) }}</h3>
                    </div>
                @endif

                <!-- Nearby Branches List -->
                <div class="space-y-3 max-h-[600px] overflow-y-auto">
                    @forelse($nearbyBranches as $item)
                        @php
                            $branch = $item['branch'];
                            $branchName = is_string($branch->name) ? json_decode($branch->name, true) : $branch->name;
                        @endphp
                        <div class="bg-slate-700/30 rounded-xl p-4">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1">
                                    <h3 class="text-white font-semibold">{{ localize($branchName) }}</h3>
                                    @if($branch->city)
                                        <p class="text-gray-400 text-xs">{{ $branch->city }}</p>
                                    @endif
                                    @if($item['coverage_count'] > 0)
                                        <p class="text-purple-300 text-xs mt-1">
                                            {{ $item['coverage_count'] }} {{ translate_inc('coverages') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="text-blue-300">📏</span>
                                    <span class="text-gray-300">{{ $item['distance'] }} km</span>
                                </div>

                                <button wire:click="changeBranch({{ $branch->id }})"
                                    wire:confirm="{{ translate_inc('confirm_change_branch') }}"
                                    class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-3 py-1 rounded-lg text-xs transition">
                                    {{ translate_inc('switch_to_this') }}
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-5xl mb-4">🔍</div>
                            <p class="text-gray-400 text-sm">{{ translate_inc('no_branches_in_radius') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    @php
        $currentBranchData = null;
        if ($coverage->branch && $coverage->branch->latitude && $coverage->branch->longitude) {
            $name = is_string($coverage->branch->name) ? json_decode($coverage->branch->name, true) : $coverage->branch->name;
            $currentBranchData = [
                'lat' => $coverage->branch->latitude,
                'lng' => $coverage->branch->longitude,
                'name' => $name
            ];
        }

        $nearbyBranchesData = collect($nearbyBranches)
            ->filter(fn($item) => $item['branch']->latitude && $item['branch']->longitude)
            ->map(function($item) {
                $name = is_string($item['branch']->name) ? json_decode($item['branch']->name, true) : $item['branch']->name;
                return [
                    'lat' => $item['branch']->latitude,
                    'lng' => $item['branch']->longitude,
                    'name' => $name,
                    'distance' => $item['distance']
                ];
            })
            ->values();
    @endphp

    <script>
        window.addEventListener('load', () => {
            const map = L.map('detailMap').setView([{{ $coverage->latitude }}, {{ $coverage->longitude }}], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Coverage location marker (red)
            const coverageIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: #ef4444; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            L.marker([{{ $coverage->latitude }}, {{ $coverage->longitude }}], { icon: coverageIcon })
                .addTo(map)
                .bindPopup(`
                    <div style="text-align: center;">
                        <strong>{{ translate_inc('coverage_location') }}</strong><br>
                        <small>{{ $days[$coverage->day_of_week] }}</small>
                    </div>
                `);

            // Radius circle
            L.circle([{{ $coverage->latitude }}, {{ $coverage->longitude }}], {
                color: '#8b5cf6',
                fillColor: '#8b5cf6',
                fillOpacity: 0.1,
                radius: {{ $selectedRadius }} * 1000
            }).addTo(map);

            // Coverage radius circle (if distance is set)
            @if($coverage->distance)
                L.circle([{{ $coverage->latitude }}, {{ $coverage->longitude }}], {
                    color: '#ef4444',
                    fillColor: '#ef4444',
                    fillOpacity: 0.15,
                    radius: {{ $coverage->distance }} * 1000,
                    dashArray: '10, 10'
                }).addTo(map).bindPopup('{{ translate_inc('coverage_radius') }}: {{ $coverage->distance }} km');
            @endif

            // Current branch marker (green)
            @if($currentBranchData)
                const currentBranchIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: `<div style="background-color: #10b981; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                const currentBranch = @json($currentBranchData);
                const currentBranchName = currentBranch.name['{{ app()->getLocale() }}'] || currentBranch.name.en || currentBranch.name.ar || 'Branch';

                const currentMarker = L.marker([currentBranch.lat, currentBranch.lng], { icon: currentBranchIcon })
                    .addTo(map)
                    .bindPopup(`<strong>${currentBranchName}</strong><br><small>{{ translate_inc('current_branch') }}</small>`);

                // Draw line between coverage and current branch
                L.polyline([
                    [{{ $coverage->latitude }}, {{ $coverage->longitude }}],
                    [currentBranch.lat, currentBranch.lng]
                ], {
                    color: '#10b981',
                    weight: 2,
                    opacity: 0.6,
                    dashArray: '5, 10'
                }).addTo(map);
            @endif

            // Nearby branches markers (blue)
            const nearbyBranches = @json($nearbyBranchesData);

            nearbyBranches.forEach(branch => {
                const nearbyIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: `<div style="background-color: #3b82f6; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });

                const branchName = branch.name['{{ app()->getLocale() }}'] || branch.name.en || branch.name.ar || 'Branch';

                L.marker([branch.lat, branch.lng], { icon: nearbyIcon })
                    .addTo(map)
                    .bindPopup(`
                        <strong>${branchName}</strong><br>
                        <small>${branch.distance} km {{ translate_inc('away') }}</small>
                    `);
            });
        });
    </script>
</div>
</div>