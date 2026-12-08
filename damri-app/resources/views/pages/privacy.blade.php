<x-layouts.passenger>
    <x-slot:title>
        Kebijakan Privasi - Damri Bandung
        </x-slot>

        <x-slot:pageTitle>
            Kebijakan Privasi
            </x-slot>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Kebijakan Privasi Damri Bandung</h5>
                    <p class="text-secondary small mb-4">Terakhir diperbarui: {{ date('d F Y') }}</p>

                    <div class="mb-3">
                        <h6 class="fw-bold">1. Pendahuluan</h6>
                        <p class="small text-muted">
                            Damri Bandung ("kami") berkomitmen untuk melindungi privasi Anda. Kebijakan Privasi
                            ini
                            menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda
                            saat menggunakan aplikasi kami.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">2. Informasi yang Kami Kumpulkan</h6>
                        <p class="small text-muted">
                            Kami mengumpulkan informasi identitas (Nama, Email, Nomor Telepon), data lokasi (GPS) untuk
                            keperluan operasional Damri, dan informasi transaksi saat Anda melakukan pembayaran.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">3. Pembayaran & Pihak Ketiga</h6>
                        <p class="small text-muted">
                            Untuk pemrosesan pembayaran non-tunai, kami menggunakan layanan **Tripay** sebagai Payment
                            Gateway. Data transaksi Anda akan diproses secara aman oleh pihak Tripay sesuai dengan
                            standar keamanan industri.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">4. Keamanan Data</h6>
                        <p class="small text-muted">
                            Kami menjaga keamanan data Anda dengan menggunakan teknologi enkripsi dan standar keamanan
                            yang ketat untuk mencegah akses yang tidak sah.
                        </p>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('passenger.home') }}" class="btn btn-outline-primary btn-sm rounded-3">Kembali
                            ke Beranda</a>
                    </div>
                </div>
            </div>
</x-layouts.passenger>
