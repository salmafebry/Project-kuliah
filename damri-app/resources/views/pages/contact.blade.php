<x-layouts.passenger>
    <x-slot:title>
        Kontak Support - Damri Bandung
        </x-slot>

        <x-slot:pageTitle>
            Kontak Support
            </x-slot>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Butuh Bantuan?</h5>
                    <p class="text-secondary small mb-4">Tim support kami siap membantu Anda.</p>

                    <div class="d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                        <i class="bi bi-whatsapp fs-3 text-success me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">WhatsApp</h6>
                            <a href="https://wa.me/6289684574483"
                                class="small text-decoration-none text-muted">0896-8457-4483</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                        <i class="bi bi-envelope fs-3 text-primary me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Email</h6>
                            <a href="mailto:salmafebryathaz@gmail.com"
                                class="small text-decoration-none text-muted">salmafebryathaz@gmail.com</a>
                        </div>
                    </div>

                    <div class="alert alert-info small mt-4">
                        <i class="bi bi-clock me-1"></i> Jam Operasional: Senin - Minggu, 08:00 - 21:00 WIB
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('passenger.home') }}" class="btn btn-outline-primary btn-sm rounded-3">Kembali
                            ke Beranda</a>
                    </div>
                </div>
            </div>
</x-layouts.passenger>
