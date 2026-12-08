<x-layouts.passenger>
    <x-slot:title>
        Ketentuan Layanan - Damri Bandung
        </x-slot>

        <x-slot:pageTitle>
            Ketentuan Layanan
            </x-slot>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Syarat dan Ketentuan</h5>
                    <p class="text-secondary small mb-4">Terakhir diperbarui: {{ date('d F Y') }}</p>

                    <div class="mb-3">
                        <h6 class="fw-bold">1. Penerimaan Syarat</h6>
                        <p class="small text-muted">
                            Dengan mendaftar dan menggunakan aplikasi Damri Bandung, Anda menyetujui untuk terikat
                            oleh Syarat dan Ketentuan ini.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">2. Layanan Kami</h6>
                        <p class="small text-muted">
                            Damri Bandung menyediakan platform untuk menghubungkan penumpang dengan pengemudi
                            angkutan kota di Bandung. Kami bukan penyedia layanan transportasi langsung.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">3. Pembayaran & Tarif</h6>
                        <p class="small text-muted">
                            Pembayaran dapat dilakukan melalui QRIS (Tripay). Tarif yang dikenakan sesuai dengan jarak
                            tempuh yang telah ditentukan sistem. Pembayaran yang sudah berhasil tidak dapat dibatalkan
                            kecuali terjadi kesalahan sistem yang terverifikasi.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">4. Kebijakan Pengembalian (Refund)</h6>
                        <p class="small text-muted">
                            Permintaan pengembalian dana dapat dilakukan melalui menu "Pengembalian Dana" di profil jika
                            terjadi kegagalan layanan atau kesalahan transaksi. Kami akan memproses verifikasi dalam
                            waktu 24-48 jam.
                        </p>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('passenger.home') }}" class="btn btn-outline-primary btn-sm rounded-3">Kembali
                            ke Beranda</a>
                    </div>
                </div>
            </div>
</x-layouts.passenger>
