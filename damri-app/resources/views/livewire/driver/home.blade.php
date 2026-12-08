<div>
    <!-- Success Notification -->
    @if($successMessage)
        <div class="position-fixed top-0 start-50 translate-middle-x mt-3 shadow-lg w-100 px-4 text-center"
            style="z-index: 2000; max-width: 480px;">
            <div class="bg-primary text-white py-2 rounded-pill fw-bold small "
                style="background-color: #3f51b5 !important;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ $successMessage }}
            </div>
        </div>
        <script>
            setTimeout(() => {
                let msg = document.querySelector('.position-fixed.top-0');
                if (msg) msg.style.opacity = '0';
                setTimeout(() => { if (msg) msg.style.display = 'none'; }, 500);
            }, 3000);
        </script>
    @endif

    <div class="mb-4">
        <h5 class="fw-bold mb-0">Halo {{ auth()->user()->name ?? 'Mang Supir' }}!</h5>
        <p class="text-secondary small mb-0">semangat ngetemnya yaa, <span class="fw-bold">cuan menanti!</span></p>
    </div>

    <!-- Saldo Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-7">
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">Saldo:</h6>
                    <h4 class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">Rp
                        {{ number_format($saldo, 0, ',', '.') }}
                    </h4>
                </div>
                <div class="col-5 text-end">
                    <a href="{{ route('driver.scan') }}" class="btn btn-primary p-2 rounded-3 fw-bold shadow-sm w-100"
                        style="background-color: #283593; border: none; font-size: 0.7rem; line-height: 1.2;">
                        Scan Bukti<br>Pembayaran
                    </a>
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-12 text-end">
                    <p class="text-secondary mb-0" style="font-size: 0.55rem; line-height: 1.1;">
                        Scan bukti pembayaran penumpang,<br>buat nambah saldo supir baru kamu hari ini
                    </p>
                </div>
            </div>
        </div>
    </div>



    <!-- Transaction Table -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 small text-secondary">TRANSAKSI KAMU HARI INI</h6>
        <span class="small text-secondary" style="font-size: 0.7rem;">Senin, 11 Agustus 2026</span>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0" style="font-size: 0.65rem;">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="ps-2 py-2">No</th>
                        <th class="py-2">Jam</th>
                        <th class="py-2">ID User</th>
                        <th class="py-2">Titik Berangkat</th>
                        <th class="py-2">Titik Tujuan</th>
                        <th class="py-2">Jarak</th>
                        <th class="py-2 pe-2">Cuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $t)
                        <tr>
                            <td class="ps-2 py-2 text-secondary">{{ $index + 1 }}</td>
                            <td class="text-secondary text-nowrap">{{ $t['jam'] }}</td>
                            <td class="text-secondary text-nowrap">{{ $t['id_user'] }}</td>
                            <td class="text-secondary">{{ $t['from'] }}</td>
                            <td class="text-secondary">{{ $t['to'] }}</td>
                            <td class="text-secondary text-nowrap text-center">{{ $t['jarak'] }}</td>
                            <td class="pe-2 text-primary fw-bold text-nowrap text-end">{{ $t['cuan'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-secondary">Belum ada transaksi hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Custom Pagination Mockup -->
    <div class="mt-3 d-flex justify-content-end">
        <div class="d-inline-flex align-items-center bg-white border rounded shadow-sm"
            style="height: 30px; font-size: 0.7rem;">
            <div class="px-2 border-end text-secondary"><i class="bi bi-chevron-left"></i></div>
            <div class="px-3 fw-bold">1</div>
            <div class="px-2 border-start text-dark"><i class="bi bi-chevron-right"></i></div>
        </div>
    </div>

    <!-- Keyframe animation for pulse -->
    <style>
        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(40, 167, 69, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
            }
        }
    </style>
</div>
