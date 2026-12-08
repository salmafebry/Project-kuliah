<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Master Data Lokasi</h4>
            <span class="text-muted small">Riwayat Transaksi > <strong>Master Data Lokasi</strong></span>
        </div>

        <div class="d-flex align-items-center">
            <!-- User Profile Placeholder (simplified as per image capability) -->
        </div>
    </div>

    @if($isCreating)
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-4">{{ $selectedId ? 'Edit Data Lokasi' : 'Form Tambah Data Lokasi' }}
                </h5>
                <hr class="mb-4">

                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Area</label>
                            <select class="form-select" wire:model="area">
                                <option value="">Pilih Area</option>
                                <option value="Kota Bandung">Kota Bandung</option>
                                <option value="Kab. Bandung">Kab. Bandung</option>
                            </select>
                            @error('area') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Jalan / Alamat</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cth: Jl. Dago" wire:model="nama_jalan">
                                <button class="btn btn-outline-primary" type="button" wire:click="geocodeAddress">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </div>
                            @error('nama_jalan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Titik Lokasi / Landmark</label>
                        <input type="text" class="form-control" placeholder="Cth: Stasiun Bandung, Toko Bagus, dll"
                            wire:model="titik_lokasi">
                        @error('titik_lokasi') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <!-- Google Maps Picker -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Lokasi di Peta</label>
                        <div id="lokasi-map" wire:ignore
                            x-init="if(window.initializeMap) initializeMap(); else setTimeout(() => initializeMap(), 500)"
                            style="width: 100%; min-height: 400px; height: 450px; border: 2px solid #e0e0e0; border-radius: 20px; position: relative; overflow: hidden; background: #fbfbfb;">
                        </div>
                        @error('latitude') <span class="text-danger small">{{ $message }}</span> @enderror
                        @error('longitude') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <!-- Koordinat Display -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Latitude</label>
                            <input type="text" class="form-control" wire:model="latitude" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Longitude</label>
                            <input type="text" class="form-control" wire:model="longitude" readonly>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary px-5"
                            style="background-color: #1565c0;">Simpan</button>
                        <button type="button" class="btn btn-secondary px-5 ms-2" wire:click="cancel">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex gap-2" style="width: 70%;">
                <div class="input-group" style="width: 50%;">
                    <input type="text" class="form-control" placeholder="Search by 'Nama Jalan' or 'Titik Lokasi'"
                        wire:model.live="search">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                </div>

                <div style="width: 50%;">
                    <select class="form-select" wire:model.live="filter">
                        <option value="">Choose Filter by 'Area' & 'Status'</option>
                        <optgroup label="Area">
                            <option value="Kota Bandung">Kota Bandung</option>
                            <option value="Kab. Bandung">Kab. Bandung</option>
                        </optgroup>
                        <optgroup label="Status">
                            <option value="Aktif">Status: Aktif</option>
                            <option value="Tidak Aktif">Status: Tidak Aktif</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary" style="background-color: #1565c0;" wire:click="create">+ Tambah</button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 text-center">
                        <thead style="background-color: #bbdefb;">
                            <tr>
                                <th class="py-3">Area</th>
                                <th class="py-3">Nama Jalan</th>
                                <th class="py-3">Titik Lokasi</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lokasis as $lokasi)
                                <tr>
                                    <td>{{ $lokasi->area }}</td>
                                    <td>{{ $lokasi->nama_jalan }}</td>
                                    <td>{{ $lokasi->titik_lokasi }}</td>
                                    <td>
                                        @if($lokasi->status == 'Aktif')
                                            <span class="badge rounded-pill bg-success px-3" style="min-width: 80px;">Aktif</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary px-3"
                                                style="min-width: 80px; background-color: #e0e0e0 !important; color: #757575;">Tidak
                                                Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-sm text-primary p-0 border-0" title="Edit"
                                                wire:click="edit({{ $lokasi->id }})"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm text-warning p-0 border-0" title="Hapus"
                                                wire:click="delete({{ $lokasi->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus data lokasi ini?"><i
                                                    class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">Data tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center" style="margin-top: 50px !important;">
            <div class="text-secondary small">
                Showing {{ $lokasis->firstItem() ?? 0 }} to {{ $lokasis->lastItem() ?? 0 }} of {{ $lokasis->total() }}
                results
            </div>
            <!-- Custom Pagination (Medium Size) -->
            <div class="d-inline-flex align-items-center bg-white border border-secondary border-opacity-50 rounded-4 overflow-hidden shadow-sm"
                style="height: 40px; min-width: 120px;">

                <!-- Previous Page Button -->
                @if ($lokasis->onFirstPage())
                    <div class="px-2 d-flex align-items-center justify-content-center h-100 text-secondary opacity-25"
                        style="cursor: not-allowed;">
                        <i class="bi bi-chevron-left fs-6"></i>
                    </div>
                @else
                    <button wire:click="previousPage"
                        class="px-2 d-flex align-items-center justify-content-center h-100 border-0 bg-transparent btn-pagination">
                        <i class="bi bi-chevron-left fs-6 text-secondary"></i>
                    </button>
                @endif

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Current Page Number -->
                <div class="px-3 d-flex align-items-center justify-content-center h-100 fw-bold fs-6 text-dark">
                    {{ $lokasis->currentPage() }}
                </div>

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Next Page Button -->
                @if ($lokasis->hasMorePages())
                    <button wire:click="nextPage"
                        class="px-2 d-flex align-items-center justify-content-center h-100 border-0 bg-transparent btn-pagination">
                        <i class="bi bi-chevron-right fs-6 text-dark"></i>
                    </button>
                @else
                    <div class="px-2 d-flex align-items-center justify-content-center h-100 text-secondary opacity-25"
                        style="cursor: not-allowed;">
                        <i class="bi bi-chevron-right fs-6"></i>
                    </div>
                @endif
            </div>
        </div>

        <style>
            .btn-pagination:hover {
                background-color: #f8f9fa;
            }

            .leaflet-marker-icon,
            .leaflet-marker-shadow {
                display: block;
            }

            #lokasi-map {
                width: 100% !important;
                height: 450px !important;
                border: 2px solid #e0e0e0;
                border-radius: 20px;
                background: #ffffff;
                position: relative !important;
                overflow: hidden !important;
                box-shadow: inset 0 0 15px rgba(0, 0, 0, 0.05), 0 10px 30px -10px rgba(0, 0, 0, 0.1);
                z-index: 1;
            }

            /* Fix scrambled tiles & containment */
            .leaflet-tile-container {
                will-change: transform;
            }

            .leaflet-container {
                touch-action: none !important;
                z-index: 1 !important;
                background: #fdfdfd !important;
                border-radius: 18px;
            }

            .custom-marker-pin {
                width: 30px;
                height: 30px;
                border-radius: 50% 50% 50% 0;
                background: #1565c0;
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

            /* Sidebar Logo Fix (Prevent massive size) */
            .sidebar-logo, .brand-logo {
                max-width: 100%;
                height: auto;
                object-fit: contain;
            }
        </style>
    @endif

    <!-- Leaflet Assets (MOVE OUTSIDE CONDITIONAL) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            let map;
            let marker;
            let defaultLat = -6.9271;
            let defaultLng = 107.6411;

            window.initializeMap = function () {
                const mapContainer = document.getElementById('lokasi-map');
                if (!mapContainer) return;

                if (map) {
                    map.remove();
                    map = null;
                }

                let currentLat = @this.get('latitude') || defaultLat;
                let currentLng = @this.get('longitude') || defaultLng;

                // ULTRA ROBUST INIT
                setTimeout(() => {
                    map = L.map('lokasi-map', {
                        fadeAnimation: true,
                        zoomAnimation: true,
                        markerZoomAnimation: true,
                        zoomControl: true
                    }).setView([parseFloat(currentLat), parseFloat(currentLng)], 15);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap',
                        maxZoom: 19,
                        tileSize: 256,
                        zoomOffset: 0
                    }).addTo(map);

                    const icon = L.divIcon({
                        className: 'custom-div-icon',
                        html: '<div class="custom-marker-pin"></div>',
                        iconSize: [30, 42],
                        iconAnchor: [15, 42]
                    });

                    marker = L.marker([parseFloat(currentLat), parseFloat(currentLng)], {
                        draggable: true,
                        icon: icon
                    }).addTo(map);

                    marker.on('dragend', function (event) {
                        const pos = event.target.getLatLng();
                        @this.set('latitude', pos.lat.toFixed(8));
                        @this.set('longitude', pos.lng.toFixed(8));
                    });

                    map.on('click', function (e) {
                        const lat = e.latlng.lat;
                        const lng = e.latlng.lng;
                        marker.setLatLng([lat, lng]);
                        @this.set('latitude', lat.toFixed(8));
                        @this.set('longitude', lng.toFixed(8));
                    });

                    // AGGRESSIVE ULTRA REDRAW SEQUENCE
                    const redraw = () => { if (map) map.invalidateSize(); };

                    const sequence = [0, 50, 150, 500, 1000, 2000, 4000];
                    sequence.forEach(delay => setTimeout(redraw, delay));

                    // Mutation Observer to handle dynamic container changes (sidebar/layout)
                    if (window.MutationObserver) {
                        const observer = new MutationObserver(redraw);
                        observer.observe(document.body, { attributes: true, childList: true, subtree: true });
                        // Also watch the map container specifically
                        observer.observe(mapContainer, { attributes: true });
                    }

                    // Global resize
                    window.addEventListener('resize', redraw);

                }, 250);
            };

            document.addEventListener('livewire:navigated', initializeMap);
            document.addEventListener('livewire:initialized', () => {
                setTimeout(initializeMap, 400);

                Livewire.on('mapUpdated', (data) => {
                    if (map && marker) {
                        const pos = [parseFloat(data.latitude), parseFloat(data.longitude)];
                        map.flyTo(pos, 17, { duration: 1.5 });
                        marker.setLatLng(pos);
                        setTimeout(() => map.invalidateSize(), 200);
                    }
                });
            });
        })();
    </script>
</div>
