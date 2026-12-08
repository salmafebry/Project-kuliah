<div>
    <style>
        .premium-card {
            border: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            background-color: #f1f5f9;
            margin-bottom: 20px;
        }

        .info-box {
            background-color: #ffffff;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .form-label-custom {
            font-weight: 800;
            font-size: 0.85rem;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
        }

        .custom-input {
            border: 2px solid #3b82f6;
            border-radius: 8px;
            font-weight: 700;
            padding: 10px;
        }

        .selection-card {
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .btn-kirim {
            background-color: #2d5dbd;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 60px;
            font-weight: 800;
            font-size: 1.1rem;
            display: block;
            margin: 40px auto 10px;
        }
    </style>

    <div class="premium-card shadow-sm">
        <h2 class="fw-bold fs-4 mb-3" style="color: #1e293b;">Pengajuan Refund</h2>

        <div class="mb-3">
            <small class="fw-bold text-secondary">ID User: {{ auth()->user()->id_user ?? 'USR-MOCK' }}</small>
        </div>

        <div class="info-box shadow-sm">
            <h6 class="fw-bold mb-2">Hi {{ auth()->user()->name ?? 'Salma' }}!</h6>
            <p class="small text-secondary mb-0" style="text-align: justify; line-height: 1.4;">
                Upload foto bukti bahwa saat pembayaran kamu masih diminta uang tunai oleh petugas bus yaa! Kami akan
                mengembalikan uang kamu sesuai dengan jumlah uang yang kamu bayarkan melalui aplikasi :)
            </p>
        </div>

        <form wire:submit.prevent="submit">
            <!-- Upload Bukti -->
            <div class="mb-4">
                <label class="form-label-custom">Upload Bukti</label>
                <input type="file" class="form-control custom-input" wire:model="bukti_foto">
                @error('bukti_foto') <span class="text-danger small fw-bold">{{ $message }}</span> @enderror
            </div>

            <!-- Metode Retur -->
            <div class="mb-4">
                <label class="form-label-custom">Uang Retur kamu mau dikirim ke mana?</label>
                <div class="selection-card shadow-sm">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="tipe_pengembalian" id="radio_gopay"
                            value="gopay" wire:model.live="tipe_pengembalian" style="border-color: #3b82f6;">
                        <label class="form-check-label fw-bold small" for="radio_gopay">Gopay</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipe_pengembalian" id="radio_bank"
                            value="bank" wire:model.live="tipe_pengembalian" style="border-color: #3b82f6;">
                        <label class="form-check-label fw-bold small" for="radio_bank">Rekening Bank</label>
                    </div>
                </div>
            </div>

            @if($tipe_pengembalian == 'gopay')
                <div class="mb-4">
                    <label class="form-label-custom">Nomor Gopaymu?</label>
                    <input type="text" class="form-control custom-input" wire:model="nomor_gopay"
                        placeholder="Contoh: 08123456789">
                    @error('nomor_gopay') <span class="text-danger small fw-bold">{{ $message }}</span> @enderror
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label-custom">Nama Bank Tujuan</label>
                    <input type="text" class="form-control custom-input" wire:model="nama_bank"
                        placeholder="Contoh: BCA / Mandiri / BNI">
                    @error('nama_bank') <span class="text-danger small fw-bold">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label-custom">Nomor Rekening Bankmu?</label>
                    <input type="text" class="form-control custom-input" wire:model="nomor_rekening"
                        placeholder="Masukkan Nomor Rekening">
                    @error('nomor_rekening') <span class="text-danger small fw-bold">{{ $message }}</span> @enderror
                </div>
            @endif

            <button type="submit" class="btn-kirim shadow">
                Kirim
            </button>
        </form>
    </div>

    <!-- Success Modal -->
    @if($showSuccessModal)
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
            style="background-color: rgba(0,0,0,0.5); z-index: 2000;">
            <div class="bg-white rounded-4 p-4 text-center shadow-lg mx-3"
                style="max-width: 380px; border: 4px solid #3b82f6;">
                <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                <h5 class="fw-bold mb-3" style="color: #1e293b;">Pengajuan Refund Berhasil!</h5>
                <p class="text-secondary small mb-4" style="line-height: 1.4;">
                    Mohon ditunggu yaa, Admin sedang memverifikasi proses pengajuan retur kamu. Paling lambat 1x24 jam.
                    Terimakasih telah menunggu :)
                </p>
                <button wire:click="$set('showSuccessModal', false)" class="btn btn-primary px-5 rounded-3 fw-bold"
                    style="background-color: #2d5dbd;">OK</button>
            </div>
        </div>
    @endif
</div>
