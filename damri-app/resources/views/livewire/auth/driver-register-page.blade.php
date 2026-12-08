<div class="d-flex flex-column justify-content-center align-items-center min-vh-100 position-relative overflow-hidden">
    <!-- Background Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
        style="z-index: -1; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);"></div>

    <!-- Register Card -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden position-relative"
        style="max-width: 450px; width: 90%; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5);">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary mb-3 shadow-sm border border-primary border-2"
                    style="width: 60px; height: 60px;">
                    <i class="bi bi-person-badge-fill fs-2"></i>
                </div>
                <h2 class="fw-bold text-dark mb-1">Daftar Supir</h2>
                <p class="text-muted small">Bergabunglah dengan Damri Bandung</p>
            </div>

            <form wire:submit.prevent="register">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-person"></i></span>
                        <input type="text" wire:model="name"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="Masukkan nama lengkap">
                    </div>
                    @error('name') <span class="text-danger small mt-1 d-block ms-2">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-envelope"></i></span>
                        <input type="email" wire:model="email"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="email@example.com">
                    </div>
                    @error('email') <span class="text-danger small mt-1 d-block ms-2">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Nomor HP / WhatsApp</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-whatsapp"></i></span>
                        <input type="text" wire:model="no_hp"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="08xxxxxx">
                    </div>
                    @error('no_hp') <span class="text-danger small mt-1 d-block ms-2">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-lock"></i></span>
                        <input type="password" wire:model="password"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="••••••••">
                    </div>
                    @error('password') <span class="text-danger small mt-1 d-block ms-2">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-shield-check"></i></span>
                        <input type="password" wire:model="password_confirmation"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit"
                    class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center">
                    <span>Daftar Sekarang</span>
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center">
            <p class="small text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}"
                    class="text-primary text-decoration-none fw-bold">Masuk</a></p>
        </div>
    </div>

    <style>
        .input-group {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            border-radius: 50rem;
        }

        .input-group-text,
        .form-control {
            background-color: #ffffff !important;
        }
    </style>
</div>
