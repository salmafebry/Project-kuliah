<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Damri Bandung - Digitalisasi Angkutan Kota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .hero-section {
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
            padding: 100px 0;
            position: relative;
        }

        .text-primary {
            color: #0d6efd !important;
        }

        .btn-primary {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
        }

        .btn-outline-primary {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
        }

        .feature-card {
            border: none;
            border-radius: 20px;
            transition: transform 0.3s;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        footer {
            background: #f8f9fa;
            padding: 50px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class="fs-4 fw-bold">Damri Bandung</span>
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-4 rounded-pill">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-4 rounded-pill text-white">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-dark mb-4">Revolusi Digital <span class="text-primary">Bus
                            Bandung</span></h1>
                    <p class="lead text-secondary mb-5">Naik bus kini lebih praktis dan aman. Cari rute, cek ongkos,
                        dan bayar non-tunai pakai QRIS dalam satu genggaman saja.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary shadow-sm text-white">Mulai Sekarang</a>
                        <a href="#fitur" class="btn btn-outline-primary">Lihat Fitur</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <!-- Adjusted Logo Size and Blending -->
                    <img src="{{ asset('img/tmb_logo.png') }}" alt="Damri Bandung" class="img-fluid"
                        style="max-height: 450px; width: auto; mix-blend-mode: multiply; filter: brightness(1.1) contrast(1.1); border: none;">
                </div>
            </div>
        </div>
    </header>

    <!-- How it Works -->
    <section id="fitur" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Unggulan Kami</h2>
                <p class="text-muted">Dibangun khusus untuk kenyamanan penumpang dan petugas bus.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100">
                        <div class="icon-box"><i class="bi bi-search"></i></div>
                        <h5 class="fw-bold">Cari Rute & Lokasi</h5>
                        <p class="text-secondary small">Cek lokasi trayek bus di seluruh Bandung secara real-time.
                            Tidak perlu bingung lagi arah tujuan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100">
                        <div class="icon-box"><i class="bi bi-wallet2"></i></div>
                        <h5 class="fw-bold">Pembayaran QRIS</h5>
                        <p class="text-secondary small">Bayar ongkos lebih mudah pakai QRIS dan GoPay
                            lewat integrasi Tripay yang aman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100">
                        <div class="icon-box"><i class="bi bi-shield-check"></i></div>
                        <h5 class="fw-bold">Riwayat Transaksi</h5>
                        <p class="text-secondary small">Pantau semua pengeluaran perjalananmu dengan fitur riwayat
                            transaksi yang detail dan transparan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center text-center text-lg-start">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="p-4 bg-white rounded-4 shadow-sm border text-center">
                        <h6 class="text-muted mb-4 fw-bold text-uppercase"
                            style="font-size: 0.75rem; letter-spacing: 1px;">Metode Pembayaran Tersedia</h6>
                        <div class="d-flex flex-wrap justify-content-center gap-4 align-items-center mb-2">
                            <!-- Standard Logo Images -->
                            <img src="https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg" alt="GoPay"
                                height="28">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" alt="QRIS"
                                height="35">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="fw-bold mb-4">Sistem Pembayaran Terintegrasi</h2>
                    <p class="text-secondary mb-4">Damri Bandung menggunakan infrastruktur **Tripay Payment
                        Gateway** untuk memastikan setiap transaksi berjalan lancar dan aman. Penumpang cukup scan QR
                        Code yang disediakan petugas untuk membayar menggunakan aplikasi dompet digital favorit mereka.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Konfirmasi pembayaran
                            instan</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Keamanan data
                            terjamin oleh Tripay</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Mendukung GoPay dan
                            QRIS</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="mb-4">
                <a class="navbar-brand fs-3 d-flex align-items-center justify-content-center" href="#">
                    <img src="{{ asset('img/tmb_logo.png') }}" alt="Logo" width="60" height="auto" class="me-2"
                        style="mix-blend-mode: multiply; filter: brightness(1.1) contrast(1.1);">
                    <span>Damri Bandung</span>
                </a>
                <p class="text-muted small mt-2">Digitalisasi Layanan Bus untuk Bandung yang lebih Juara.</p>
            </div>
            <div class="d-flex justify-content-center gap-4 mb-4">
                <a href="{{ route('page.about') }}" class="text-secondary text-decoration-none small">Tentang</a>
                <a href="{{ route('page.privacy') }}" class="text-secondary text-decoration-none small">Privasi</a>
                <a href="{{ route('page.terms') }}" class="text-secondary text-decoration-none small">Ketentuan</a>
                <a href="{{ route('page.contact') }}" class="text-secondary text-decoration-none small">Kontak</a>
            </div>
            <p class="text-muted tiny" style="font-size: 0.7rem;">&copy; {{ date('Y') }} Damri Bandung. Powered by
                PHP Laravel & Tripay.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
