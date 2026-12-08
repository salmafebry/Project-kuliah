<style>
    #rute-map-{{ $transaksiId }} {
        width: 100% !important;
        height: 450px !important;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: inset 0 0 15px rgba(0, 0, 0, 0.05), 0 10px 30px -10px rgba(0, 0, 0, 0.1);
        position: relative !important;
        overflow: hidden !important;
        border: 2px solid white;
    }

    .custom-marker-pin {
        width: 30px;
        height: 30px;
        border-radius: 50% 50% 50% 0;
        position: absolute;
        transform: rotate(-45deg);
        left: 50%;
        top: 50%;
        margin: -20px 0 0 -15px;
        border: 3px solid #fff;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
    }

    .custom-marker-pin::after {
        content: '';
        width: 12px;
        height: 12px;
        margin: 6px 0 0 6px;
        background: #fff;
        position: absolute;
        border-radius: 50%;
    }

    .pin-green {
        background: #28a745;
    }

    .pin-red {
        background: #dc3545;
    }
</style>

<div>
    @if($loading)
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Mencari Rute Terbaik...</p>
        </div>
    @elseif($mapData)
        <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-primary text-white py-3 border-0">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-map-fill me-2"></i> Detail Rute Perjalanan
                </h6>
            </div>
            <div class="card-body p-4">
                <!-- Map Container -->
                <div id="rute-map-{{ $transaksiId }}"></div>

                <!-- Info Rute -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4" style="background: #f0fdf4; border: 1px solid #dcfce7;">
                            <h6 class="fw-bold text-success mb-2"><i class="bi bi-geo-alt-fill me-1"></i> Penjemputan</h6>
                            <p class="mb-1 fw-bold">{{ $mapData['from']->nama_jalan }}</p>
                            <small class="text-muted d-block">{{ $mapData['from']->titik_lokasi }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4" style="background: #fef2f2; border: 1px solid #fee2e2;">
                            <h6 class="fw-bold text-danger mb-2"><i class="bi bi-flag-fill me-1"></i> Tujuan Akhir</h6>
                            <p class="mb-1 fw-bold">{{ $mapData['to']->nama_jalan }}</p>
                            <small class="text-muted d-block">{{ $mapData['to']->titik_lokasi }}</small>
                        </div>
                    </div>
                </div>

                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="text-muted small d-block mb-1">Total Jarak</span>
                            <h5 class="fw-bold mb-0 text-primary">{{ $mapData['distance'] }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="text-muted small d-block mb-1">Durasi Perjalanan</span>
                            <h5 class="fw-bold mb-0 text-primary">{{ $mapData['duration'] }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaflet & Script -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (function () {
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
                    const mapContainer = document.getElementById('rute-map-{{ $transaksiId }}');
                    if (!mapContainer) return;

                    const fromPos = [{{ $mapData['from']->latitude }}, {{ $mapData['from']->longitude }}];
                    const toPos = [{{ $mapData['to']->latitude }}, {{ $mapData['to']->longitude }}];

                    const map = L.map(mapContainer, {
                        fadeAnimation: true,
                        zoomAnimation: true
                    }).setView(fromPos, 14);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap',
                        maxZoom: 19
                    }).addTo(map);

                    const getPinIcon = (colorClass) => L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div class="custom-marker-pin ${colorClass}"></div>`,
                        iconSize: [30, 42],
                        iconAnchor: [15, 42]
                    });

                    L.marker(fromPos, { icon: getPinIcon('pin-green') }).addTo(map).bindPopup('Awal');
                    L.marker(toPos, { icon: getPinIcon('pin-red') }).addTo(map).bindPopup('Tujuan');

                    const polylineStr = "{{ $mapData['directions']['polyline'] ?? '' }}";
                    if (polylineStr) {
                        try {
                            const coords = decodePolyline(polylineStr);
                            const pl = L.polyline(coords, { color: '#1565c0', weight: 6, opacity: 0.8, lineJoin: 'round' }).addTo(map);
                            const group = L.featureGroup([L.marker(fromPos), L.marker(toPos), pl]);
                            map.flyToBounds(group.getBounds(), { padding: [70, 70], duration: 1.5 });
                        } catch (e) {
                            console.error("Polyline decode error", e);
                            const group = L.featureGroup([L.marker(fromPos), L.marker(toPos)]);
                            map.flyToBounds(group.getBounds(), { padding: [70, 70], duration: 1.5 });
                        }
                    }

                    // AGGRESSIVE ULTRA REDRAW
                    const redraw = () => { if (map) map.invalidateSize(); };
                    const sequence = [0, 100, 300, 600, 1200, 2500, 5000];
                    sequence.forEach(delay => setTimeout(redraw, delay));

                    if (window.MutationObserver) {
                        const observer = new MutationObserver(redraw);
                        observer.observe(document.body, { attributes: true, childList: true, subtree: true });
                    }
                    window.addEventListener('resize', redraw);
                }

                initMap();
                document.addEventListener('livewire:navigated', initMap);
            })();
        </script>
    @else
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 text-center">
            <i class="bi bi-exclamation-triangle-fill fs-1 text-warning d-block mb-3"></i>
            <h5 class="fw-bold">Rute tidak dapat ditampilkan</h5>
            <p class="mb-0 text-muted">Data lokasi tidak lengkap atau koordinat tidak valid.</p>
        </div>
    @endif
</div>
