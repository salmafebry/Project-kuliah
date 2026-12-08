<div>
<div class="px-2 py-3">
    <style>
        #tracking-map {
            width: 100% !important;
            height: 380px !important;
            border-radius: 20px;
            margin-bottom: 20px;
            box-shadow: inset 0 0 15px rgba(0, 0, 0, 0.05), 0 10px 25px -10px rgba(0, 0, 0, 0.1);
            position: relative !important;
            overflow: hidden !important;
            border: 2px solid white;
        }

        .eta-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        .bus-marker-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #3b82f6;
            color: white;
            border: 3px solid white;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            font-size: 1.2rem;
            animation: bounce 1s infinite alternate;
        }

        @keyframes bounce {
            0% { transform: translateY(0); }
            100% { transform: translateY(-5px); }
        }

        .pin-green {
            background: #10b981;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        .pin-red {
            background: #ef4444;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
    </style>

    <!-- Header & Back Button -->
    <div class="d-flex align-items-center mb-3">
        <a href="{{ route('passenger.receipt', ['id' => $transaksiId]) }}" class="btn btn-light rounded-circle p-2 me-3 shadow-sm">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h5 class="fw-bold mb-0">Live Tracking</h5>
            <span class="text-secondary small">Rute: {{ $transaksi->bus }}</span>
        </div>
    </div>

    <!-- Livewire poller -->
    <div wire:poll.3s="refreshLocation" class="d-none"></div>

    <!-- ETA Card -->
    <div class="eta-card">
        <div class="row align-items-center">
            <div class="col-8">
                <span class="small opacity-75 d-block mb-1">ESTIMASI KEDATANGAN (ETA)</span>
                <h2 class="fw-bold mb-0 text-white">
                    {{ $etaMinutes }} <span class="fs-5 fw-normal">Menit</span>
                </h2>
                <small class="d-block mt-1 opacity-75">
                    @if($trafficDelayMinutes > 0)
                        Waktu normal {{ $baseDurationMinutes }}m + Delay Lalu Lintas {{ $trafficDelayMinutes }}m
                    @else
                        Lalu lintas lancar
                    @endif
                </small>
            </div>
            <div class="col-4 text-end">
                <div class="px-3 py-2 rounded-pill d-inline-block text-white fw-bold shadow-sm" 
                    style="background-color: {{ $trafficStatus === 'Macet' ? '#ef4444' : ($trafficStatus === 'Padat' ? '#f59e0b' : '#10b981') }}; font-size: 0.75rem;">
                    @if($trafficStatus === 'Macet')
                        🔴 Macet
                    @elseif($trafficStatus === 'Padat')
                        🟡 Padat
                    @else
                        🟢 Lancar
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Map Container -->
    <div id="tracking-map" wire:ignore></div>

    <!-- Info Detail Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 me-2">
                        <i class="bi bi-bus-front fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="font-size: 0.85rem;">Status Driver / Bus</h6>
                        <span class="text-secondary small" style="font-size: 0.7rem;">
                            {{ $bus->nama_bus ?? 'Damri Bandung' }}
                        </span>
                    </div>
                </div>
                <div>
                    @if($isDriverActive)
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                            🟢 Aktif Berjalan
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 0.65rem;">
                            ⚫ Menunggu GPS Driver
                        </span>
                    @endif
                </div>
            </div>

            <!-- Route stops -->
            <div class="mb-3 py-2 border-top border-bottom" style="font-size: 0.75rem;">
                <div class="row g-2 align-items-center">
                    <div class="col-5">
                        <small class="text-muted d-block" style="font-size: 0.6rem;">Dari Halte</small>
                        <span class="fw-bold text-dark text-truncate d-block">{{ $transaksi->titik_berangkat }}</span>
                    </div>
                    <div class="col-2 text-center">
                        <i class="bi bi-arrow-right-short fs-4 text-primary"></i>
                    </div>
                    <div class="col-5">
                        <small class="text-muted d-block" style="font-size: 0.6rem;">Ke Halte</small>
                        <span class="fw-bold text-dark text-truncate d-block">{{ $transaksi->titik_tujuan }}</span>
                    </div>
                </div>
            </div>

            <!-- Simulator Actions -->
            <div class="p-2 bg-light rounded-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="fw-bold d-block" style="font-size: 0.75rem;"><i class="bi bi-terminal-fill text-primary"></i> Mode Simulator</span>
                    <small class="text-secondary" style="font-size: 0.65rem;">Simulasikan pergerakan bus di maps untuk demo.</small>
                </div>
                <button wire:click="toggleSimulation" class="btn btn-sm fw-bold px-3 {{ $isSimulation ? 'btn-danger' : 'btn-primary' }}" style="font-size: 0.7rem; border: none;">
                    {{ $isSimulation ? 'Matikan Simulasi' : 'Aktifkan Simulasi' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Leaflet setup -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        (function () {
            let map, startMarker, endMarker, busMarker, polylineRoute;
            
            function decodePolyline(str, precision) {
                var index = 0, lat = 0, lng = 0, coordinates = [], shift = 0, result = 0, byte = null,
                    latitude_change, longitude_change, factor = Math.pow(10, precision || 5);
                while (index < str.length) {
                    byte = null; shift = 0; result = 0;
                    do { byte = str.charCodeAt(index++) - 63; result |= (byte & 0x1f) << shift; shift += 5; } while (byte >= 0x20);
                    latitude_change = ((result & 1) ? ~(result >> 1) : (result >> 1)); lat += latitude_change;
                    byte = null; shift = 0; result = 0;
                    do { byte = str.charCodeAt(index++) - 63; result |= (byte & 0x1f) << shift; shift += 5; } while (byte >= 0x20);
                    longitude_change = ((result & 1) ? ~(result >> 1) : (result >> 1)); lng += longitude_change;
                    coordinates.push([lat / factor, lng / factor]);
                }
                return coordinates;
            }

            function initMap() {
                const mapContainer = document.getElementById('tracking-map');
                if (!mapContainer || map) return;

                const startPos = [{{ $lokasiAwal->latitude ?? 0 }}, {{ $lokasiAwal->longitude ?? 0 }}];
                const endPos = [{{ $lokasiAkhir->latitude ?? 0 }}, {{ $lokasiAkhir->longitude ?? 0 }}];

                map = L.map(mapContainer, {
                    fadeAnimation: true,
                    zoomAnimation: true
                }).setView(startPos, 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap',
                    maxZoom: 19
                }).addTo(map);

                // Start Marker (Green Pin)
                const startIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: '<div class="pin-green"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });
                startMarker = L.marker(startPos, { icon: startIcon }).addTo(map).bindPopup('Halte Awal');

                // End Marker (Red Pin)
                const endIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: '<div class="pin-red"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });
                endMarker = L.marker(endPos, { icon: endIcon }).addTo(map).bindPopup('Halte Tujuan');

                // Polyline Route
                const polylineStr = "{{ $mapData['polyline'] ?? '' }}";
                let groupItems = [startMarker, endMarker];

                if (polylineStr) {
                    try {
                        const coords = decodePolyline(polylineStr);
                        polylineRoute = L.polyline(coords, { color: '#2563eb', weight: 6, opacity: 0.8, lineJoin: 'round' }).addTo(map);
                        groupItems.push(polylineRoute);
                    } catch (e) {
                        console.error("Polyline decode error", e);
                    }
                }

                const group = L.featureGroup(groupItems);
                map.fitBounds(group.getBounds(), { padding: [50, 50] });

                // Initial Bus position if available
                const initialLat = {{ $driverLat ?? 'null' }};
                const initialLng = {{ $driverLng ?? 'null' }};

                if (initialLat && initialLng) {
                    updateBusMarker(initialLat, initialLng);
                }

                // Invalidate size helper
                setTimeout(() => map.invalidateSize(), 500);
            }

            function updateBusMarker(lat, lng) {
                if (!map) return;

                const busIcon = L.divIcon({
                    className: 'custom-div-icon-bus',
                    html: '<div class="bus-marker-icon"><i class="bi bi-bus-front"></i></div>',
                    iconSize: [38, 38],
                    iconAnchor: [19, 19]
                });

                if (busMarker) {
                    busMarker.setLatLng([lat, lng]);
                } else {
                    busMarker = L.marker([lat, lng], { icon: busIcon }).addTo(map).bindPopup('Bus Anda');
                }
            }

            function removeBusMarker() {
                if (busMarker) {
                    map.removeLayer(busMarker);
                    busMarker = null;
                }
            }

            // Listen to Livewire coordinates update event
            window.addEventListener('coordinatesUpdated', event => {
                const data = event.detail[0];
                if (data.lat && data.lng && data.isActive) {
                    updateBusMarker(data.lat, data.lng);
                    // Optionally center map on bus
                    // map.panTo([data.lat, data.lng]);
                } else {
                    removeBusMarker();
                }
            });

            // Run on load
            setTimeout(initMap, 200);

            // Re-run on Livewire navigation
            document.addEventListener('livewire:navigated', () => {
                map = null;
                setTimeout(initMap, 200);
            });
        })();
    </script>
</div>
</div>
