<div class="d-flex flex-column align-items-center pt-5" style="min-height: 100vh;">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary mb-0">Gabung Damri Bandung</h2>
        <p class="text-secondary">Buat akun untuk mulai booking Damri</p>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
        style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
        <div class="card-body p-4 p-md-5">
            <form wire:submit.prevent="register">
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                    <div class="input-group border-bottom border-primary-subtle border-2">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="bi bi-person text-primary"></i></span>
                        <input type="text" wire:model="name" class="form-control border-0 bg-transparent shadow-none"
                            placeholder="Masukkan nama Anda">
                    </div>
                    @error('name') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Email</label>
                    <div class="input-group border-bottom border-primary-subtle border-2">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="bi bi-envelope text-primary"></i></span>
                        <input type="email" wire:model="email" class="form-control border-0 bg-transparent shadow-none"
                            placeholder="nama@email.com">
                    </div>
                    @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Password</label>
                    <div class="input-group border-bottom border-primary-subtle border-2">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="bi bi-lock text-primary"></i></span>
                        <input type="password" wire:model="password"
                            class="form-control border-0 bg-transparent shadow-none" placeholder="Minimal 8 karakter">
                    </div>
                    @error('password') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold small text-secondary">Konfirmasi Password</label>
                    <div class="input-group border-bottom border-primary-subtle border-2">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="bi bi-shield-lock text-primary"></i></span>
                        <input type="password" wire:model="password_confirmation"
                            class="form-control border-0 bg-transparent shadow-none" placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit"
                    class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center">
                    <span>Daftar Sekarang</span>
                    <i class="bi bi-person-plus ms-2 fs-5"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-secondary small">Sudah punya akun? <a href="{{ route('login') }}"
                class="fw-bold text-primary text-decoration-none">Masuk di sini</a></p>
    </div>
</div>
