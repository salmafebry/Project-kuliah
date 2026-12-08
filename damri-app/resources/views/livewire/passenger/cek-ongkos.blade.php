<div>
    <style>
        .premium-card {
            border: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            background-color: #f1f5f9;
            margin-bottom: 20px;
        }

        .bus-info-header {
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .location-box {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 4px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.85rem;
            position: relative;
        }

        .location-box i {
            color: #3b82f6;
            float: right;
        }

        .estimation-text {
            color: #475569;
            font-size: 0.85rem;
            margin-top: 15px;
            font-weight: 600;
        }

        .warning-text {
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.3;
            margin-top: 15px;
        }

        .btn-price {
            background-color: #2d5dbd;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 30px;
            font-weight: 800;
            display: block;
            margin: 20px auto;
        }

        .price-detail-card {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .total-row {
            border-top: 1px solid #3b82f6;
            margin-top: 10px;
            padding-top: 10px;
            font-weight: 800;
            color: #1e293b;
        }

        .btn-back {
            background-color: #60a5fa;
            color: white;
            border-radius: 8px;
            font-weight: 800;
            padding: 10px;
        }

        .btn-booking {
            background-color: #2d5dbd;
            color: white;
            border-radius: 8px;
            font-weight: 800;
            padding: 10px;
        }
    </style>

    <div class="premium-card shadow-sm">
        <div class="bus-info-header d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0" style="color: #1e293b;">No. {{ $bus->nomor_kode_bus }}:
                {{ $bus->nama_bus }}
            </h5>
            <div class="text-end">
                <small class="text-secondary d-block" style="font-size: 0.6rem;">Jam Operasional</small>
                <span class="fw-bold small" style="color: #1e293b;">{{ $bus->jam_operasional }}</span>
            </div>
        </div>

        <div class="row g-3 align-items-center mb-3">
            <div class="col-5">
                <label class="fw-bold small mb-1" style="color: #1e293b;">Titik Berangkat</label>
                <div class="location-box text-truncate">
                    {{ $titik_berangkat ?? '...' }}
                    <i class="bi bi-caret-down-fill"></i>
                </div>
            </div>
            <div class="col-2 text-center pt-3">
                <i class="bi bi-arrow-right fs-4 fw-bold" style="color: #2d5dbd;"></i>
            </div>
            <div class="col-5">
                <label class="fw-bold small mb-1" style="color: #1e293b;">Titik Tujuan</label>
                <div class="location-box text-truncate">
                    {{ $titik_tujuan ?? '...' }}
                    <i class="bi bi-caret-down-fill"></i>
                </div>
            </div>
        </div>

        <div class="estimation-text">
            <div>Jarak yang kamu tempuh = <span style="color: #1e293b;">{{ $jarak }}</span></div>
            <div>Perkiraan waktu yang kamu butuhkan = <span style="color: #1e293b;">{{ $waktu }}</span></div>
        </div>

        <p class="warning-text">
            *Keterangan waktu yang dibutuhkan tercantum di atas hanya perkiraan dari Google Maps. Pastikan kamu mengatur
            buffer time dan jam pengingat dari sistem saat kamu melakukan booking seat bus.
        </p>

        @if(!$calculated)
            <button wire:click="hitung" class="btn-price shadow-sm">
                Cek Harga
            </button>
        @else
            <div class="text-center mb-3">
                <button class="btn-price shadow-sm mb-0" style="background-color: #94a3b8; cursor: not-allowed;"
                    disabled>Cek Harga</button>
            </div>

            <div class="price-detail-card shadow-sm">
                <h6 class="fw-bold mb-3" style="color: #1e293b;">Detail Harga Ongkos</h6>
                <div class="price-row">
                    <span>Jarak Tempuh</span>
                    <span>= {{ $jarak }}</span>
                </div>
                <div class="price-row">
                    <span>Ongkos Bus</span>
                    <span>= {{ $ongkos }}</span>
                </div>
                <div class="price-row">
                    <span>Biaya admin maintenance aplikasi</span>
                    <span>= {{ $admin }}</span>
                </div>
                <div class="price-row total-row">
                    <span>TOTAL BAYAR</span>
                    <span>= {{ $total }}</span>
                </div>
            </div>

            <div class="small fw-bold mb-4" style="font-size: 0.75rem; color: #3b82f6;">
                *Daripada bayar biaya admin terus tiap transaksi, yuk mending Subscribe aja via <a href="#"
                    class="text-decoration-underline" style="color: #1e40af;">link ini</a>. LEBIH HEMAT!!
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('passenger.bus', ['berangkat' => $titik_berangkat, 'tujuan' => $titik_tujuan]) }}"
                        class="btn btn-back w-100 shadow-sm">
                        <-- Back </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('passenger.booking', ['id' => $bus->id, 'berangkat' => $titik_berangkat, 'tujuan' => $titik_tujuan]) }}"
                        class="btn btn-booking w-100 shadow-sm">
                        Booking
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
