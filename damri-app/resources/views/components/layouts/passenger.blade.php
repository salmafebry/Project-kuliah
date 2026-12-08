<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Damri Bandung Passenger' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .mobile-container {
            max-width: 480px;
            margin: 0 auto;
            min-height: 100vh;
            background-color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            position: relative;
            padding-bottom: 20px;
            overflow: hidden;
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

        /* Removed z-index from main here */
        .header {
            position: sticky;
            top: 0;
            z-index: 1050;
            background-color: #ffffff;
            padding:
                {{ Route::is('passenger.home') ? '20px 20px 10px' : '15px 20px' }}
            ;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eeeeee;
        }

        .card,
        .form-control,
        .form-select {
            background-color: #ffffff !important;
            border: 1px solid #dee2e6 !important;
        }

        /* Ensure inputs are readable */
        .form-control:focus,
        .form-select:focus {
            background-color: rgba(255, 255, 255, 0.9) !important;
        }

        main {
            position: relative;
        }

        .dropdown-menu {
            z-index: 2000 !important;
        }
    </style>
</head>

<body>
    <div class="mobile-container d-flex flex-column" style="background-color: #f8f9fa;">
        <img src="{{ asset('img/tmb_logo.png') }}" class="watermark-bg" alt="Watermark">

        @unless(request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.*') || request()->routeIs('driver.register'))
            <!-- Header -->
            <div class="header">
                <div class="d-flex align-items-center">
                    <div>
                        <h1 class="fw-bold mb-0" style="font-size: 1.4rem; color: #1a237e;">
                            {{ $pageTitle ?? 'Damri Bandung' }}
                        </h1>
                        <span class="text-secondary fw-bold d-block" style="font-size: 0.65rem; margin-top: -2px;">
                            ID User: {{ auth()->user()->id_user ?? 'USR-001' }}
                        </span>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-end">
                    <!-- Profile Section -->
                    <div class="dropdown">
                        <!-- Pill Container Button -->
                        <button class="btn border-0 p-1 pe-3 d-flex align-items-center gap-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false"
                            style="background-color: #dbeafe; border-radius: 50px;">

                            <!-- Circle Icon -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; background-color: white; border: 2.5px solid #2563eb;">
                                <i class="bi bi-person-fill" style="color: black; font-size: 1.3rem;"></i>
                            </div>

                            <!-- Chevron -->
                            <i class="bi bi-chevron-down"
                                style="color: #2563eb; -webkit-text-stroke: 1px; font-weight: bold;"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2 p-2"
                            style="z-index: 2000;">
                            <li>
                                <h6 class="dropdown-header fw-bold text-dark">Hi!
                                    {{ Str::limit(auth()->user()->name ?? 'User', 10) }}
                                </h6>
                            </li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 py-2 mb-1">
                                        Logout
                                    </button>
                                </form>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li>
                                <a href="{{ route('passenger.refund') }}" class="dropdown-item rounded-2 py-2 bg-light">
                                    Pengembalian Dana
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-1 me-1">
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">ID User:
                            {{ auth()->user()->id_user ?? 'USR-001' }}</span>
                    </div>
                </div>
            </div>
        @endunless

        <!-- Content -->
        <main class="px-3">
            {{ $slot }}
        </main>

        <!-- Footer -->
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
            &copy; {{ date('Y') }} Damri Bandung. All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
