<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Damri Bandung Driver' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }

        .mobile-container {
            max-width: 480px;
            margin: 0 auto;
            min-height: 100vh;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .header {
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            border-bottom: 2px solid #eeeeee;
        }

        .card {
            background-color: #ffffff !important;
            border: 1px solid #dee2e6 !important;
        }

        .logo-circle {
            width: 50px;
            height: 50px;
            border: 2px solid #1a237e;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }

        .logo-icon {
            font-size: 1.2rem;
            line-height: 1;
            color: #1a237e;
        }

        .logo-text {
            font-size: 0.4rem;
            font-weight: bold;
            color: #1a237e;
            text-transform: uppercase;
        }

        .user-dropdown {
            cursor: pointer;
        }

        .watermark-bg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50%;
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
        }

        .header-logo-img {
            height: 40px;
        }
    </style>
</head>

<body>
    <div class="mobile-container d-flex flex-column">
        @unless(request()->routeIs('driver.scan'))
            <!-- Header -->
            <div class="header position-relative" style="z-index: 10;">
                <div class="d-flex align-items-center flex-column align-items-start">
                    @if(request()->routeIs('driver.withdraw'))
                        <div class="d-flex flex-column">
                            <h2 class="fw-bold text-dark mb-0 fs-4">Tarik Dana</h2>
                            <p class="text-secondary small mb-0" style="font-size: 0.75rem;">Halo Dedi!</p>
                        </div>
                    @else
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('img/tmb_logo.png') }}" alt="Logo" class="header-logo-img"
                                style="height: 50px; mix-blend-mode: multiply;">
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-column align-items-end">
                    <div class="dropdown">
                        <div class="user-dropdown d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm"
                            data-bs-toggle="dropdown" style="background-color: #dbeafe;">
                            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center border border-primary shadow-sm"
                                style="width: 35px; height: 35px;">
                                <i class="bi bi-person-fill text-dark fs-5"></i>
                            </div>
                            <i class="bi bi-chevron-down text-primary small"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                            <li>
                                <h6 class="dropdown-header fw-bold">Hi! {{ auth()->user()->name ?? 'Supir' }}</h6>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('driver.withdraw') }}"><i
                                        class="bi bi-wallet2 me-2"></i>Tarik Dana</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-1 me-1">
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">ID User:
                            {{ auth()->user()->id_user ?? 'ADM-001' }}</span>
                    </div>
                </div>
            </div>
        @endunless

        <img src="{{ asset('img/tmb_logo.png') }}" class="watermark-bg" alt="Watermark">

        <!-- Content -->
        <main class="px-3 position-relative" style="z-index: 1;">
            {{ $slot }}
        </main>

        <!-- Footer Section -->
        <footer class="bg-white border-top mt-auto py-4 px-3 text-center">
            <div class="d-flex justify-content-center gap-3 mb-3 flex-wrap">
                <a href="{{ route('page.about') }}" class="text-secondary small text-decoration-none">Tentang Kami</a>
                <a href="{{ route('page.privacy') }}" class="text-secondary small text-decoration-none">Kebijakan
                    Privasi</a>
                <a href="{{ route('page.terms') }}" class="text-secondary small text-decoration-none">Ketentuan
                    Layanan</a>
                <a href="{{ route('page.contact') }}" class="text-secondary small text-decoration-none">Kontak
                    Support</a>
            </div>
            <div class="small text-secondary">
                &copy; {{ date('Y') }} Damri Bandung. All rights reserved.
            </div>
        </footer>


    </div>

    <style>

    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
