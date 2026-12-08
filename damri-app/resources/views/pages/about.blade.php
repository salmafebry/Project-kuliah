<x-layouts.passenger>
    <x-slot:title>
        Tentang Kami - Damri Bandung
        </x-slot>

        <x-slot:pageTitle>
            Tentang Kami
            </x-slot>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">

                    <img src="{{ asset('img/tmb_logo.png') }}" onerror="this.src='https://via.placeholder.com/100'"
                        alt="Logo" class="img-fluid mb-3" style="max-height: 80px;">

                    <h5 class="fw-bold mb-2">Damri Bandung</h5>
                    <p class="text-secondary small mb-4">Digitalisasi Angkutan Kota Bandung</p>

                    <div class="text-start mb-4">
                        <p class="small text-muted">
                            Damri Bandung adalah inovasi digital yang bertujuan untuk memodernisasi pengalaman
                            menggunakan angkutan bus (bus) di Bandung.
                        </p>
                        <p class="small text-muted">
                            Misi kami adalah memudahkan penumpang dalam mencari rute, memesan kursi, dan melakukan
                            pembayaran secara digital, serta membantu pengemudi Damri meningkatkan pendapatan mereka.
                        </p>
                    </div>

                    <hr class="border-secondary opacity-25">

                    <div class="text-start">
                        <h6 class="fw-bold small">Alamat Kantor:</h6>
                        <p class="small text-muted">
                            Jl. Meteor Selatan I Blok A2 273A RT/RW. 005/005<br>
                            Desa/Kel. Sekejati Kec. Buahbatu<br>
                            Kota Bandung, Jawa Barat<br>
                            Indonesia
                        </p>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('passenger.home') }}" class="btn btn-outline-primary btn-sm rounded-3">Kembali
                            ke Beranda</a>
                    </div>
                </div>
            </div>
</x-layouts.passenger>
