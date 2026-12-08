<div class="d-flex flex-column justify-content-center align-items-center min-vh-100 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -1; background-color: #f8f9fa;"></div>

    <div class="card border-0 shadow rounded-4 overflow-hidden position-relative animate-up"
        style="max-width: 450px; width: 90%; background: #ffffff; border: 1px solid #dee2e6;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-1">Forgot Password</h2>
                <p class="text-muted small">Enter your email address and we'll send you a link to reset your password.
                </p>
            </div>

            @if ($status)
                <div class="alert alert-success small py-2 rounded-3 text-center mb-4">
                    {{ $status }}
                </div>
            @endif

            <form wire:submit.prevent="sendResetLink">
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 ps-3 rounded-start-pill text-muted"><i
                                class="bi bi-envelope"></i></span>
                        <input type="email" wire:model="email"
                            class="form-control border-0 bg-white py-2 pe-3 rounded-end-pill shadow-none"
                            placeholder="name@example.com" style="font-size: 0.95rem;">
                    </div>
                    @error('email') <span class="text-danger small mt-1 ms-2 d-block"><i
                    class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                </div>

                <button type="submit"
                    class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center transition-all hover-scale mt-2">
                    <span wire:loading.remove wire:target="sendResetLink">Send Reset Link</span>
                    <span wire:loading wire:target="sendResetLink">Sending...</span>
                    <i class="bi bi-envelope-check ms-2" wire:loading.remove wire:target="sendResetLink"></i>
                </button>
            </form>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center">
            <p class="small text-muted mb-0">Remember your password? <a href="{{ route('login') }}"
                    class="text-primary text-decoration-none fw-bold">Sign In</a></p>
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
