<div>
    <style>
        .premium-card {
            border: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            background-color: #f1f5f9;
            margin-bottom: 20px;
        }

        .bus-card {
            border: 1px solid #3b82f6;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            margin-bottom: 15px;
        }

        .bus-header {
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .route-box {
            background-color: #7986cb;
            color: white;
            padding: 8px 15px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .route-details {
            padding: 15px;
            font-size: 0.75rem;
            text-align: justify;
            background-color: #e8eaf6;
            line-height: 1.4;
        }

        .rute-not-found-card {
            background: #fff8f0;
            border: 2px solid #f97316;
            border-radius: 12px;
            padding: 24px 20px;
            text-align: center;
        }

        .rute-not-found-icon {
            font-size: 3rem;
            color: #f97316;
            margin-bottom: 12px;
        }

        .rute-suggestion {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            margin-top: 16px;
            text-align: left;
            font-size: 0.8rem;
        }

        .rute-suggestion li {
            margin-bottom: 4px;
            color: #475569;
        }
    </style>

    <div class="premium-card">

        {{-- Tampilan jika rute tidak ditemukan --}}
        @if($ruteNotFound)
            <div class="rute-not-found-card">
                <div class="rute-not-found-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 1rem;">Rute Tidak Tersedia</h5>
                <p class="text-secondary mb-0" style="font-size: 0.82rem; line-height: 1.5;">
                    {{ $ruteNotFoundReason }}
                </p>

                <div class="rute-suggestion">
                    <p class="fw-bold text-dark mb-2" style="font-size: 0.8rem;">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i> Koridor yang tersedia:
                    </p>
                    <ul class="mb-0 ps-3">
                        <li><strong>Koridor 1:</strong> Terminal Cibiru ↔ Terminal Cibeureum (via Soekarno Hatta)</li>
                        <li><strong>Koridor 2:</strong> Terminal Cicaheum ↔ Terminal Cibeureum (via Asia Afrika)</li>
                        <li><strong>Koridor 3:</strong> Terminal Cicaheum ↔ Sarijadi (via Pasteur)</li>
                        <li><strong>Koridor 4:</strong> Simpang Antapani ↔ Terminal Leuwi Panjang</li>
                        <li><strong>Koridor 5:</strong> Stasiun Hall ↔ Terminal Antapani</li>
                        <li><strong>Feeder 1:</strong> Stasiun Hall ↔ Gunung Batu</li>
                        <li><strong>Feeder 2:</strong> Summarecon Mall ↔ Terminal Cibeureum</li>
                    </ul>
                </div>

                <a href="{{ route('passenger.home') }}" class="btn btn-outline-primary btn-sm mt-3 rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Pilih Rute Lain
                </a>
            </div>

        {{-- Tampilan jika bus ditemukan --}}
        @elseif($buses->isNotEmpty())
            @foreach($buses as $bus)
                <div class="bus-card shadow-sm">
                    <div class="bus-header position-relative">
                        <a href="{{ route('passenger.cek-ongkos', ['id' => $bus->id, 'berangkat' => $titik_berangkat, 'tujuan' => $titik_tujuan]) }}"
                            class="stretched-link"></a>
                        <h5 class="fw-bold mb-0" style="font-size: 1.1rem; color: #1e293b;">
                            No. {{ $bus->nomor_kode_bus }}: {{ $bus->nama_bus }}
                        </h5>
                        <div class="text-end">
                            <small class="text-secondary d-block" style="font-size: 0.6rem;">Jam Operasional</small>
                            <span class="fw-bold small" style="color: #1e293b;">{{ $bus->jam_operasional }}</span>
                        </div>
                    </div>

                    <!-- Route 1 -->
                    <div class="route-box" data-bs-toggle="collapse" data-bs-target="#route1-{{ $bus->id }}">
                        <span>Rute Menuju {{ $bus->nama_terminal_1 ?? 'Terminal' }}</span>
                        <i class="bi bi-caret-up-fill"></i>
                    </div>
                    <div id="route1-{{ $bus->id }}" class="collapse show">
                        <div class="route-details">
                            {{ $bus->rute_terminal_1 }}
                        </div>
                    </div>

                    <!-- Route 2 -->
                    <div class="route-box" data-bs-toggle="collapse" data-bs-target="#route2-{{ $bus->id }}"
                        style="border-top: 1px solid rgba(255,255,255,0.2);">
                        <span>Rute Menuju {{ $bus->nama_terminal_2 ?? 'Terminal' }}</span>
                        <i class="bi bi-caret-down-fill"></i>
                    </div>
                    <div id="route2-{{ $bus->id }}" class="collapse">
                        <div class="route-details">
                            {{ $bus->rute_terminal_2 }}
                        </div>
                    </div>
                </div>
            @endforeach

        {{-- Tampilan jika belum ada filter rute (tampilkan semua bus) --}}
        @else
            @foreach(App\Models\Bus::where('status','Aktif')->get() as $bus)
                <div class="bus-card shadow-sm">
                    <div class="bus-header position-relative">
                        <h5 class="fw-bold mb-0" style="font-size: 1.1rem; color: #1e293b;">
                            No. {{ $bus->nomor_kode_bus }}: {{ $bus->nama_bus }}
                        </h5>
                        <div class="text-end">
                            <small class="text-secondary d-block" style="font-size: 0.6rem;">Jam Operasional</small>
                            <span class="fw-bold small" style="color: #1e293b;">{{ $bus->jam_operasional }}</span>
                        </div>
                    </div>

                    <div class="route-box" data-bs-toggle="collapse" data-bs-target="#route1-{{ $bus->id }}">
                        <span>Rute Menuju {{ $bus->nama_terminal_1 ?? 'Terminal' }}</span>
                        <i class="bi bi-caret-up-fill"></i>
                    </div>
                    <div id="route1-{{ $bus->id }}" class="collapse show">
                        <div class="route-details">{{ $bus->rute_terminal_1 }}</div>
                    </div>

                    <div class="route-box" data-bs-toggle="collapse" data-bs-target="#route2-{{ $bus->id }}"
                        style="border-top: 1px solid rgba(255,255,255,0.2);">
                        <span>Rute Menuju {{ $bus->nama_terminal_2 ?? 'Terminal' }}</span>
                        <i class="bi bi-caret-down-fill"></i>
                    </div>
                    <div id="route2-{{ $bus->id }}" class="collapse">
                        <div class="route-details">{{ $bus->rute_terminal_2 }}</div>
                    </div>
                </div>
            @endforeach
        @endif

    </div>
</div>

