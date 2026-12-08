<div>
    <div class="text-center mb-3">
        <h4 class="fw-bold mb-0">Bukti Pembayaran</h4>
        <div class="small text-secondary">ID Transaksi: {{ $id_transaksi }}</div>
    </div>

    @if($error)
        <div class="alert alert-danger rounded-4 py-3 mb-4 shadow-sm text-center">
            <i class="bi bi-exclamation-octagon-fill fs-1 d-block mb-2"></i>
            <h5 class="fw-bold mb-1">Gagal Verifikasi!</h5>
            <p class="small mb-0">{{ $error }}</p>
        </div>

        <div class="text-center mb-4">
            <a href="{{ route('driver.home') }}" class="btn btn-secondary w-100 py-2 rounded-3 fw-bold">
                Kembali ke Beranda
            </a>
        </div>
    @else
        <!-- Real Receipt Card -->
        <div class="card border-primary border-2 rounded-4 mb-4 shadow-sm overflow-hidden"
            style="border-color: #1a237e !important;">
            <div class="card-body p-0 text-dark">
                <!-- Status Area -->
                <div class="p-3 text-center bg-light border-bottom border-primary">
                    @if($transaksi->is_scanned)
                        <i class="bi bi-info-circle-fill text-warning" style="font-size: 2.5rem;"></i>
                        <h5 class="fw-bold mt-2 text-warning">Tiket Sudah Dipakai</h5>
                    @else
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2.5rem;"></i>
                        <h5 class="fw-bold mt-2">Tiket Valid & Lunas</h5>
                    @endif
                    <h6 class="fw-bold text-dark">Rp {{ number_format($transaksi->penumpang_bayar, 0, ',', '.') }}</h6>
                </div>

                <!-- Details Area -->
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold small">{{ $transaksi->bus }}</div>
                        <div class="text-end lh-1">
                            <small class="text-secondary d-block" style="font-size: 0.5rem;">Waktu Bayar</small>
                            <span class="fw-bold"
                                style="font-size: 0.6rem;">{{ $transaksi->updated_at->format('H:i') }}</span>
                        </div>
                    </div>

                    <!-- Route -->
                    <div class="row g-2 align-items-center mb-3 text-secondary" style="font-size: 0.65rem;">
                        <div class="col-5 border rounded p-1 text-truncate">{{ $transaksi->titik_berangkat }}</div>
                        <div class="col-2 text-center"><i class="bi bi-arrow-right"></i></div>
                        <div class="col-5 border rounded p-1 text-truncate">{{ $transaksi->titik_tujuan }}</div>
                    </div>

                    <div class="card bg-light border-0 p-2 mb-3" style="font-size: 0.65rem;">
                        <div class="fw-bold mb-1 text-dark">Informasi Pendapatan Sopir</div>
                        <div class="d-flex justify-content-between text-dark">
                            <span>Jarak Tempuh</span>
                            <span>= {{ $transaksi->jarak }} km</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-primary">
                            <span>Pendapatan Bapak</span>
                            <span>= Rp {{ number_format($transaksi->cuan_supir, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Watermark Logo -->
                    <div class="text-center opacity-25 py-2">
                        <img src="{{ asset('img/logo.png') }}" alt="Damri Bandung" style="height: 40px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Foot Action -->
        <div class="text-center mb-4">
            <button wire:click="addToSaldo" class="btn btn-primary w-100 py-2 rounded-3 fw-bold"
                style="background-color: #1a237e; border: none;" @if($transaksi->is_scanned) disabled @endif>
                {{ $transaksi->is_scanned ? 'Sudah Masuk Saldo' : 'Konfirmasi & Masukkan ke Saldo' }}
            </button>
        </div>
    @endif
</div>
