{{-- Location Picker Section --}}
<div class="bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl p-5 border-2 border-blue-400/30 backdrop-blur-xl">
    <div class="flex items-center gap-3 mb-4">
        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
        </div>
        <h4 class="text-lg font-black text-white">{{ translate_inc('pick_location') }}</h4>
    </div>

    <!-- Map Container -->
    <div id="mapContainer" class="mb-4 rounded-xl overflow-hidden border-2 border-white/20 hidden">
        <div id="map" style="height: 400px; width: 100%;"></div>
    </div>

    <!-- Toggle Map Button -->
    <button type="button" onclick="toggleMap()" 
        class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-bold hover:from-blue-600 hover:to-indigo-700 transition-all backdrop-blur-sm flex items-center justify-center gap-2 mb-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
        </svg>
        <span id="mapToggleText">{{ translate_inc('show_map') }}</span>
    </button>

    <!-- Current Location Button -->
    <button type="button" onclick="getCurrentLocationMap()" 
        class="w-full px-4 py-3 bg-green-500/20 text-green-300 rounded-xl font-bold hover:bg-green-500/30 transition-all backdrop-blur-sm flex items-center justify-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        {{ translate_inc('get_current_location') }}
    </button>

    <div id="location-status" class="mt-3 text-sm text-center hidden"></div>
</div>