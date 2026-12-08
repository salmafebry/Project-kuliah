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
            padding-bottom: 15px;
            border-bottom: 1px solid #dee2e6;
        }

        .warning-text {
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.3;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        .form-label-custom {
            font-weight: 800;
            font-size: 0.85rem;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .custom-input {
            border: 2px solid #3b82f6;
            border-radius: 8px;
            font-weight: 700;
        }

        .price-detail-card {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            margin-top: 20px;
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

        .btn-pay {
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
            <div>Jarak yang kamu tempuh = <span style="color: #1e293b;">9 km</span></div>
            <div>Perkiraan waktu yang kamu butuhkan = <span style="color: #1e293b;">25 menit</span></div>
        </div>

        <p class="warning-text">
            *Keterangan waktu yang dibutuhkan tercantum di atas hanya perkiraan dari Google Maps. Pastikan kamu mengatur
            buffer time dan jam pengingat dari sistem saat kamu melakukan booking seat bus.
        </p>

        <!-- Time Inputs -->
        <div class="mb-3">
            <label class="form-label-custom">Kamu butuh sampai di lokasi jam:</label>
            <input type="time" class="form-control custom-input" wire:model.live="jam_sampai">
        </div>

        <div class="row g-2 mb-3">
            <div class="col-7">
                <label class="form-label-custom">Buffer Time yang kamu inginkan:</label>
                <select class="form-select custom-input" wire:model.live="buffer_time">
                    <option value="15">15 menit</option>
                    <option value="30">30 menit</option>
                    <option value="45">45 menit</option>
                    <option value="60">60 menit</option>
                </select>
            </div>
            <div class="col-5">
                <label class="form-label-custom">Jam Berangkat:</label>
                <input type="text" class="form-control bg-white fw-bold" style="border: 2px solid #3b82f6;"
                    value="{{ $jam_berangkat }} WIB" readonly>
            </div>
        </div>

        <div class="row g-2 mb-4">
            <div class="col-7">
                <label class="form-label-custom">Waktu Pengingat Sebelum:</label>
                <select class="form-select custom-input" wire:model.live="waktu_pengingat">
                    <option value="15">15 menit</option>
                    <option value="30">30 menit</option>
                    <option value="45">45 menit</option>
                </select>
            </div>
            <div class="col-5">
                <label class="form-label-custom">Jam Alarm:</label>
                <input type="text" class="form-control bg-white fw-bold" style="border: 2px solid #3b82f6;"
                    value="{{ $jam_alarm }} WIB" readonly>
            </div>
        </div>

        <div class="price-detail-card shadow-sm">
            <h6 class="fw-bold mb-3" style="color: #1e293b;">Detail Harga Ongkos</h6>
            <div class="price-row">
                <span>Jarak Tempuh</span>
                <span>= 9 km</span>
            </div>
            <div class="price-row">
                <span>Ongkos Bus</span>
                <span>= Rp 7.000</span>
            </div>
            <div class="price-row">
                <span>Biaya admin maintenance aplikasi</span>
                <span>= Rp 1.000</span>
            </div>
            <div class="price-row total-row">
                <span>TOTAL BAYAR</span>
                <span>= Rp 8.000</span>
            </div>
        </div>

        <div class="small fw-bold mb-4" style="font-size: 0.75rem; color: #3b82f6;">
            *Daripada bayar biaya admin terus tiap transaksi, yuk mending Subscribe aja via <a href="#"
                class="text-decoration-underline" style="color: #1e40af;">link ini</a>. LEBIH HEMAT!!
        </div>

        <div class="row g-2">
            <div class="col-6">
                <a href="{{ route('passenger.cek-ongkos', ['id' => $bus->id, 'berangkat' => $titik_berangkat, 'tujuan' => $titik_tujuan]) }}"
                    class="btn btn-back w-100 shadow-sm">
                    <-- Back </a>
            </div>
            <div class="col-6">
                <button wire:click="confirmBooking" class="btn btn-pay w-100 shadow-sm">
                    Bayar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Overlay -->
    @if($showModal)
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
            style="background-color: rgba(0,0,0,0.5); z-index: 2000;">
            <div class="bg-white rounded-4 p-4 text-center shadow-lg"
                style="width: 85%; max-width: 350px; border: 4px solid #3b82f6;">
                <h5 class="fw-bold mb-3" style="color: #1e293b;">Yakin ingin melakukan pembayaran?</h5>
                <p class="text-secondary small mb-4">
                    Setelah booking & melakukan pembayaran, uang anda tidak bisa ditarik kembali. Pastikan anda datang tepat
                    waktu dengan buffer time yang anda siapkan! :)
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <button wire:click="$set('showModal', false)"
                        class="btn btn-outline-primary px-4 rounded-3 fw-bold">No</button>
                    <button wire:click="processBooking" class="btn btn-primary px-4 rounded-3 fw-bold"
                        style="background-color: #2d5dbd;">Yes</button>
                </div>
            </div>
        </div>
    @endif
</div>
