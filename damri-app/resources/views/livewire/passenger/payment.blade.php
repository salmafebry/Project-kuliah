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

        .total-payment-box {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 20px;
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

        .qris-card {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qris-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .btn-back {
            background-color: #60a5fa;
            color: white;
            border-radius: 8px;
            font-weight: 800;
            padding: 10px;
        }

        .btn-pay-action {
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

        <div class="total-payment-box shadow-sm">
            <div class="small fw-bold text-secondary">Total Bayar:</div>
            <div class="fw-bold fs-5" style="color: #1e293b;">Rp 8.000</div>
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

        <h6 class="fw-bold mb-3" style="color: #1e293b;">Metode Pembayaran:</h6>

        <div class="qris-card shadow-sm" onclick="document.getElementById('qris_radio').click()">
            <div class="d-flex align-items-center">
                <div class="me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                    <img src="{{ asset('img/qris_logo.jpg') }}" alt="QRIS"
                        class="img-fluid rounded-circle border border-2 border-primary">
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold fs-5" style="color: #1e293b;">QRIS</div>
                    <div class="text-secondary" style="font-size: 0.65rem; font-weight: 600; line-height: 1.2;">
                        Pindai QRIS yang tampil ke aplikasi pembayaran (m-banking / OVO / Gopay / Shopeepay / dsb) yang
                        kamu punya
                    </div>
                </div>
                <div class="ms-2">
                    <input class="form-check-input" type="radio" name="payment" id="qris_radio"
                        wire:model.live="paymentMethod" value="qris"
                        style="width: 1.5em; height: 1.5em; border: 2px solid #3b82f6;">
                </div>
            </div>
        </div>

        <div class="row g-2">
            <div class="col-6">
                <a href="{{ route('passenger.booking', ['id' => $bus->id, 'berangkat' => $titik_berangkat, 'tujuan' => $titik_tujuan]) }}"
                    class="btn btn-back w-100 shadow-sm">
                    <-- Back </a>
            </div>
            <div class="col-6">
                <button wire:click="showQris" @if(!$paymentMethod) disabled @endif
                    class="btn btn-pay-action w-100 shadow-sm">
                    <span wire:loading wire:target="showQris" class="spinner-border spinner-border-sm me-1"></span>
                    Bayar
                </button>
            </div>
        </div>

        @if($errorMessage)
            <div class="alert alert-danger mt-3 small p-2 fw-bold">
                {{ $errorMessage }}
            </div>
        @endif
    </div>

    <!-- QRIS Modal -->
    @if($showQrisModal)
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
            style="background-color: rgba(0,0,0,0.8); z-index: 3000;">
            <div class="bg-white rounded-4 p-4 text-center shadow-lg mx-3"
                style="width: 100%; max-width: 380px; border: 4px solid #3b82f6;">

                <div class="d-flex justify-content-end mb-2">
                    <button wire:click="$set('showQrisModal', false)" class="btn-close"></button>
                </div>

                <div class="mb-3">
                    <img src="{{ asset('img/qris_official.png') }}" alt="QRIS Logo" style="height: 60px;">
                </div>

                <div class="text-secondary fw-bold small mb-3">Ref: {{ $qrReference ?: 'MOCK-REF' }}</div>

                <div class="mb-4 d-flex justify-content-center">
                    <img src="{{ $qrUrl }}" alt="QRIS Code" class="img-fluid border border-3 border-dark rounded shadow-sm"
                        style="max-height: 220px;">
                </div>

                <div class="alert alert-primary py-2 px-3 small mb-4 text-start font-weight-bold"
                    style="border: 2px solid #3b82f6;">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Silakan scan QRIS di atas dan selesaikan pembayaran. Setelah itu klik tombol di bawah.
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <button wire:click="$set('showQrisModal', false)"
                            class="btn btn-outline-primary w-100 fw-bold rounded-3">
                            Batal
                        </button>
                    </div>
                    <div class="col-6">
                        <button wire:click="confirmPayment" class="btn btn-primary w-100 fw-bold rounded-3"
                            style="background-color: #2d5dbd;">
                            Konfirmasi
                        </button>
                    </div>
                </div>

                <div class="mt-3">
                    <button wire:click="simulateSuccessCallback" class="btn btn-success w-100 fw-bold rounded-3 py-2 text-white border-0"
                        style="background-color: #28a745;">
                        <i class="bi bi-patch-check-fill me-1"></i> Simulasikan Bayar Sukses (Callback)
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
