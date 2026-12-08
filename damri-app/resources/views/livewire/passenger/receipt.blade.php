<div wire:poll.3s>
    <style>
        .premium-card {
            border: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            background-color: #f1f5f9;
            margin-bottom: 20px;
        }

        .status-header {
            margin-bottom: 25px;
            text-align: center;
        }

        .qr-container {
            background: white;
            border: 3px solid #3b82f6;
            border-radius: 12px;
            padding: 15px;
            display: inline-block;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .bus-info-header {
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-align: left;
        }

        .location-box-static {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.8rem;
            color: #64748b;
            text-align: left;
        }

        .price-detail-card {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: left;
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

        .time-readout {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            font-weight: 800;
            font-size: 0.85rem;
            color: #1e293b;
            text-align: left;
        }
    </style>

    <div class="premium-card shadow-sm text-center">
        @if($transaksi->status === 'completed')
            <div class="status-header">
                <i class="bi bi-check-circle-fill text-success mb-2" style="font-size: 3rem;"></i>
                <h4 class="fw-bold mb-1" style="color: #1e293b;">Pembayaran Berhasil</h4>
                <h3 class="fw-bold mb-2" style="color: #2d5dbd;">Rp
                    {{ number_format($transaksi->penumpang_bayar, 0, ',', '.') }}
                </h3>
                <p class="text-danger fw-bold small" style="font-size: 0.7rem;">
                    *Tunjukin foto barcode ini ke Petugas Bus kamu yaa, buat discan sama beliau :)
                </p>
            </div>

            <div class="qr-container">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=TicketValid-{{ $transaksi->id }}"
                    alt="Ticket QR" width="150" class="img-fluid">
            </div>

            <div class="mb-3 px-3">
                <a href="{{ route('passenger.tracking', ['id' => $transaksi->id]) }}" class="btn btn-primary fw-bold w-100 py-2 rounded-3 shadow-sm text-white text-decoration-none d-block" style="background-color: #2563eb; border: none; font-size: 0.85rem;">
                    <i class="bi bi-geo-alt-fill me-1"></i> Lacak Perjalanan Bus (Live Tracking)
                </a>
            </div>
        @else
            <div class="status-header">
                <i class="bi bi-hourglass-split text-warning mb-2" style="font-size: 3rem;"></i>
                <h4 class="fw-bold mb-1" style="color: #1e293b;">Menunggu Pembayaran</h4>
                <h3 class="fw-bold mb-2" style="color: #2d5dbd;">Rp
                    {{ number_format($transaksi->penumpang_bayar, 0, ',', '.') }}
                </h3>
                <p class="text-secondary fw-bold small" style="font-size: 0.7rem;">
                    Silakan selesaikan pembayaran QRIS di bawah ini agar tiket aktif :)
                </p>
            </div>

            <div class="qr-container">
                <img src="{{ $transaksi->qr_url }}" alt="QRIS Payment" class="img-fluid rounded"
                    style="width: 200px; border: 1px solid #000;">
                <div class="mt-2 text-secondary fw-bold small">Ref: {{ $transaksi->qr_reference }}</div>
            </div>

            <div class="alert alert-primary py-2 px-3 small mb-4 text-start mx-auto shadow-sm"
                style="max-width: 300px; border: 2px solid #3b82f6;">
                <i class="bi bi-info-circle-fill me-2"></i>
                Scan QRIS di atas pakai M-Banking / E-Wallet kamu. <strong>Otomatis update</strong> setelah bayar!
            </div>
        @endif

        <!-- Route Info -->
        <div class="bus-info-header d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0" style="color: #1e293b;">No. {{ $bus->nomor_kode_bus }}:
                {{ $bus->nama_bus }}
            </h6>
            <div class="text-end">
                <small class="text-secondary d-block" style="font-size: 0.6rem;">Jam Operasional</small>
                <span class="fw-bold small" style="color: #1e293b;">{{ $bus->jam_operasional }}</span>
            </div>
        </div>

        <div class="row g-3 align-items-center mb-3">
            <div class="col-5">
                <div class="location-box-static text-truncate">
                    {{ $titik_berangkat ?? '...' }}
                </div>
            </div>
            <div class="col-2 text-center">
                <i class="bi bi-arrow-right fs-4 fw-bold" style="color: #2d5dbd;"></i>
            </div>
            <div class="col-5">
                <div class="location-box-static text-truncate">
                    {{ $titik_tujuan ?? '...' }}
                </div>
            </div>
        </div>

        <div class="price-detail-card shadow-sm">
            <h6 class="fw-bold mb-3" style="color: #1e293b;">Detail Harga Ongkos</h6>
            <div class="price-row">
                <span>Jarak Tempuh</span>
                <span>= {{ $transaksi->jarak }} km</span>
            </div>
            <div class="price-row">
                <span>Ongkos Bus</span>
                <span>= Rp {{ number_format($transaksi->cuan_supir, 0, ',', '.') }}</span>
            </div>
            <div class="price-row">
                <span>Biaya admin</span>
                <span>= Rp {{ number_format($transaksi->penumpang_bayar - $transaksi->cuan_supir, 0, ',', '.') }}</span>
            </div>
            <div class="price-row total-row">
                <span>TOTAL BAYAR</span>
                <span>= Rp {{ number_format($transaksi->penumpang_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="row g-2 text-start mb-4">
            <div class="col-4">
                <label class="fw-bold small mb-1" style="color: #1e293b;">Jam Sampai</label>
                <div class="time-readout">{{ $jam_sampai }}</div>
            </div>
            <div class="col-4">
                <label class="fw-bold small mb-1" style="color: #1e293b;">Buffer</label>
                <div class="time-readout">{{ $buffer_time }}m</div>
            </div>
            <div class="col-4">
                <label class="fw-bold small mb-1" style="color: #1e293b;">Berangkat</label>
                <div class="time-readout" style="background-color: #f1f5f9; border-color: #3b82f6;">{{ $jam_berangkat }}
                </div>
            </div>
        </div>
        @if($transaksi->status === 'completed')
        <div class="px-3 mb-3">
            <button onclick="downloadReceipt()" class="btn fw-bold w-100 py-2 rounded-3 shadow-sm text-white" style="background-color: #16a34a; border: none; font-size: 0.85rem;">
                <i class="bi bi-download me-1"></i> Unduh Bukti Bayar
            </button>
        </div>
        @endif
    </div>
    <div class="pb-4"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadReceipt() {
            const card = document.querySelector('.premium-card');
            const btn = card.querySelector('button[onclick="downloadReceipt()"]');
            const trackBtn = card.querySelector('a[href*="tracking"]');

            // Hide buttons temporarily
            if (btn) btn.style.display = 'none';
            if (trackBtn) trackBtn.parentElement.style.display = 'none';

            html2canvas(card, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#f1f5f9'
            }).then(canvas => {
                // Restore buttons
                if (btn) btn.style.display = '';
                if (trackBtn) trackBtn.parentElement.style.display = '';

                const link = document.createElement('a');
                link.download = 'bukti-bayar-damri-{{ $kode_pembayaran }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            }).catch(() => {
                if (btn) btn.style.display = '';
                if (trackBtn) trackBtn.parentElement.style.display = '';
                alert('Gagal mengunduh. Silakan screenshot manual.');
            });
        }
    </script>
</div>
