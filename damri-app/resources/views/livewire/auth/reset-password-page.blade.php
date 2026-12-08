<div class="d-flex flex-column justify-content-center align-items-center min-vh-100 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -1; background-color: #f8f9fa;"></div>

    <div class="card border-0 shadow rounded-4 overflow-hidden position-relative animate-up"
        style="max-width: 450px; width: 90%; background: #ffffff; border: 1px solid #dee2e6;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-1">Reset Password</h2>
                <p class="text-muted small">Please choose your new password carefully.</p>
            </div>

            <form wire:submit.prevent="resetPassword">
                <input type="hidden" wire:model="token">

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-envelope"></i></span>
                        <input type="email" wire:model="email" readonly
                            class="form-control border-0 bg-light py-2 pe-3 rounded-end-pill shadow-none"
                            style="font-size: 0.95rem;">
                    </div>
                    @error('email') <span class="text-danger small mt-1 ms-2 d-block"><i
                    class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">New Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi lock"></i></span>
                        <input type="password" wire:model="password"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="••••••••" style="font-size: 0.95rem;" autofocus>
                    </div>
                    @error('password') <span class="text-danger small mt-1 ms-2 d-block"><i
                    class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-lock-fill"></i></span>
                        <input type="password" wire:model="password_confirmation"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="••••••••" style="font-size: 0.95rem;">
                    </div>
                </div>

                <button type="submit"
                    class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center transition-all hover-scale mt-2">
                    <span>Reset Password</span>
                    <i class="bi bi-check-circle ms-2"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer Credit -->
    <div class="mt-4 text-muted small position-relative" style="z-index: 1;">
        &copy; {{ date('Y') }} Damri Bandung. All rights reserved.
    </div>

    <style>
        .animate-up {
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hover-scale:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2) !important;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .input-group-text,
        .form-control {
            background-color: #ffffff !important;
        }

        .input-group {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            border-radius: 50rem;
        }
    </style>
</div>
