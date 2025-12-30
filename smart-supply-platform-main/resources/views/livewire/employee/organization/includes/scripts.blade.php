{{-- Leaflet Map Scripts --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let map = null;
    let marker = null;
    let mapVisible = false;

    function initializeMap() {
        if (map) return;

        const lat = parseFloat(document.getElementById('latitude').value) || 24.7136;
        const lng = parseFloat(document.getElementById('longitude').value) || 46.6753;

        map = L.map('map').setView([lat, lng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        marker = L.marker([lat, lng], {
            draggable: true,
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(map);

        marker.bindPopup('📍 Branch Location').openPopup();

        marker.on('dragend', function(e) {
            const position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
        });

        map.on('click', function(e) {
            const { lat, lng } = e.latlng;
            marker.setLatLng([lat, lng]);
            updateCoordinates(lat, lng);
            marker.openPopup();
        });
    }

    function toggleMap() {
        const mapContainer = document.getElementById('mapContainer');
        const toggleText = document.getElementById('mapToggleText');
        
        mapVisible = !mapVisible;
        
        if (mapVisible) {
            mapContainer.classList.remove('hidden');
            toggleText.textContent = '{{ translate_inc("hide_map") }}';
            setTimeout(() => {
                initializeMap();
                map.invalidateSize();
            }, 100);
        } else {
            mapContainer.classList.add('hidden');
            toggleText.textContent = '{{ translate_inc("show_map") }}';
        }
    }

    function updateCoordinates(lat, lng) {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        
        // Trigger Livewire update
        latInput.dispatchEvent(new Event('input'));
        lngInput.dispatchEvent(new Event('input'));
        
        @this.set('branchForm.latitude', lat.toFixed(6));
        @this.set('branchForm.longitude', lng.toFixed(6));
        
        showStatus('✅ Coordinates updated: ' + lat.toFixed(6) + ', ' + lng.toFixed(6), 'success');
    }

    function getCurrentLocationMap() {
        const statusEl = document.getElementById('location-status');

        if (!navigator.geolocation) {
            showStatus('❌ Geolocation is not supported by your browser', 'error');
            return;
        }

        showStatus('📡 Getting your location...', 'info');

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                updateCoordinates(lat, lng);

                if (map && marker) {
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                    marker.openPopup();
                }

                showStatus('✅ Location obtained successfully!', 'success');
            },
            function(error) {
                let message = '';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        message = '❌ Location permission denied. Please enable location access.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        message = '❌ Location information is unavailable.';
                        break;
                    case error.TIMEOUT:
                        message = '❌ The request to get location timed out.';
                        break;
                    default:
                        message = '❌ An unknown error occurred.';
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

    // Listen for Livewire updates to sync map with form values
    document.addEventListener('livewire:initialized', () => {
        Livewire.hook('morph.updated', ({ el, component }) => {
            const lat = parseFloat(document.getElementById('latitude')?.value);
            const lng = parseFloat(document.getElementById('longitude')?.value);
            
            if (map && marker && !isNaN(lat) && !isNaN(lng)) {
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng]);
            }
        });
    });

    // Update map when editing branch
    window.addEventListener('branch-edited', event => {
        if (map && marker) {
            const lat = parseFloat(document.getElementById('latitude').value) || 24.7136;
            const lng = parseFloat(document.getElementById('longitude').value) || 46.6753;
            
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 13);
            marker.openPopup();
        }
    });
</script>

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

                @this.set('branchForm.latitude', lat);
                @this.set('branchForm.longitude', lng);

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