<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Damri Bandung' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Caveat:wght@700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
        }

        .sidebar-container {
            width: 280px;
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
            transition: all 0.3s;
        }

        .sidebar-card {
            background-color: #e3f2fd;
            border-radius: 20px;
            border: 2px solid #bbdefb;
            min-height: 90vh;
            /* Keep min-height */
            height: auto;
            /* Allow growth */
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            overflow: visible;
            /* Ensure content isn't clipped */
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            /* Warna netral */
        }

        .logo-icon {
            font-size: 5rem;
            line-height: 1;
            display: block;
            margin-bottom: -15px;
        }

        .logo-text {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            color: #1a237e;
            font-weight: bold;
            display: inline-block;
        }

        .nav-btn {
            width: 100%;
            text-align: center;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 12px;
            /* Smooth corners */
            font-weight: 600;
            text-decoration: none;
            display: block;
            border: 2px solid #64b5f6;
            background-color: white;
            color: #424242;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-btn.active-orange {
            background-color: #ffe0b2 !important;
            border-color: #ffcc80 !important;
            color: #d84315 !important;
        }

        .nav-btn.master-data {
            margin-bottom: 0;
            /* When open, we might want flat bottom, but let's keep it rounded to match the 'box' look requested effectively */
            border-radius: 12px;
            z-index: 2;
            position: relative;
            cursor: pointer;
            background-color: #fff9e6;
            /* Creamy yellow */
            border: 3px solid #64b5f6;
            /* Thicker blue border */
            color: #212121;
            font-size: 1.1rem;
            font-weight: 800;
            /* Extra bold */
            box-shadow: 0 4px 0 rgba(0, 0, 0, 0.05);
            /* Slight depth */
        }

        .tree-connector {
            background-color: transparent;
            border-left: 6px solid #90caf9;
            margin-left: 50px;
            padding-left: 20px;
            /* Space for turning line */
            padding-top: 15px;
            padding-bottom: 10px;
            position: relative;
            top: -2px;
        }

        .sub-btn {
            display: block;
            width: 100%;
            background-color: #e3f2fd;
            border: 2px solid #90caf9;
            color: #455a64;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
            position: relative;
        }

        /* Horizontal connector line */
        .sub-btn::before {
            content: '';
            position: absolute;
            left: -26px;
            /* Connect to vertical line */
            top: 50%;
            width: 24px;
            height: 4px;
            /* Thickness of connecting line */
            background-color: #90caf9;
            transform: translateY(-50%);
        }

        .sub-btn:hover {
            background-color: #bbdefb;
            transform: translateX(5px);
        }

        .sub-btn.active {
            background-color: #ffe0b2 !important;
            border-color: #ffcc80 !important;
            color: #e65100 !important;
        }

        /* Animations */
        [x-cloak] {
            display: none !important;
        }

        .watermark-bg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 35%;
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false }">
    <!-- Mobile Navbar -->
    <div class="d-md-none d-flex justify-content-between align-items-center p-3 bg-white shadow-sm fixed-top"
        style="z-index: 1030;">
        <span class="fw-bold text-primary fs-4"
            style="font-family: 'Poppins', sans-serif; color: #1a237e !important;">Damri Bandung</span>
        <button class="btn btn-light border" @click="sidebarOpen = !sidebarOpen">
            <i class="bi bi-list fs-1"></i>
        </button>
    </div>

    <div class="d-flex w-100">
        <!-- Sidebar -->
        <!-- Desktop: d-md-block, Mobile: controlled by alpine -->
        <div class="sidebar-container d-md-block"
            :class="sidebarOpen ? 'd-block fixed-top h-100 bg-white shadow' : 'd-none'"
            style="transition: transform 0.3s ease-in-out;">

            <!-- Close button for mobile -->
            <div class="d-md-none text-end p-2">
                <button class="btn btn-lg text-dark" @click="sidebarOpen = false"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="sidebar-card mx-auto" style="@media(max-width: 768px){ width: 100%; border: none; }">
                <!-- Logo -->
                <div class="logo-section" style="margin-bottom: 20px;">
                    <img src="{{ asset('img/tmb_logo.png') }}" alt="Logo"
                        style="height: 60px; mix-blend-mode: multiply;">
                    <br>
                    <span class="logo-text mt-2">Damri Bandung</span>
                </div>



                <!-- Menu Item 1: Riwayat Transaksi -->
                <a href="{{ route('riwayat-transaksi') }}"
                    class="nav-btn {{ request()->routeIs('riwayat-transaksi') ? 'active-orange' : '' }}">
                    Riwayat Transaksi
                </a>

                <!-- Menu Item: Permintaan Refund -->
                <a href="{{ route('admin.refunds') }}"
                    class="nav-btn {{ request()->routeIs('admin.refunds') ? 'active-orange' : '' }}">
                    Permintaan Refund
                </a>

                <!-- Menu Item: Penarikan Dana -->
                <a href="{{ route('admin.withdrawals') }}"
                    class="nav-btn {{ request()->routeIs('admin.withdrawals') ? 'active-orange' : '' }}">
                    Penarikan Dana Supir
                </a>


                <!-- Menu Item 2: Master Data with Sub-items (Dropdown) -->
                <div class="w-100 ps-2 pe-2" x-data="{ open: true }">
                    <div class="nav-btn master-data" @click="open = !open">
                        Master Data
                        <i class="bi" :class="open ? 'bi-chevron-up' : 'bi-chevron-down'"
                            style="float: right; font-size: 0.8em; margin-top: 3px;"></i>
                    </div>

                    <div class="tree-connector" x-show="open" x-collapse x-cloak>
                        <a href="{{ route('lokasi') }}"
                            class="sub-btn {{ request()->routeIs('lokasi') ? 'active' : '' }}">Lokasi</a>
                        <a href="{{ route('bus') }}"
                            class="sub-btn {{ request()->routeIs('bus') ? 'active' : '' }}">Bus</a>
                        <a href="{{ route('jarak-waktu') }}"
                            class="sub-btn {{ request()->routeIs('jarak-waktu') ? 'active' : '' }}">Jarak & Waktu</a>
                        <a href="{{ route('harga') }}"
                            class="sub-btn {{ request()->routeIs('harga') ? 'active' : '' }}">Harga</a>
                    </div>
                </div>

            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 position-relative"
            style="margin-top: 20px; min-height: 100vh; overflow: hidden; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">
            <img src="{{ asset('img/tmb_logo.png') }}" class="watermark-bg" alt="Watermark">

            <!-- Slot Konten -->
            <main class="p-3 p-md-4 position-relative" style="z-index: 1;">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Alpine.js is already included via Livewire, but let's ensure style needed for margin is correct -->
    <style>
        @media (max-width: 767.98px) {
            .sidebar-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 1050;
                /* Higher than navbar */
                background-color: rgba(0, 0, 0, 0.5);
                /* Dim background if desired, but here we just need sidebar */
                padding: 0;
            }

            .sidebar-card {
                height: 100%;
                min-height: 100vh;
                border-radius: 0;
                overflow-y: auto;
            }
        }

        @media (min-width: 768px) {
            .d-flex {
                margin-top: 0 !important;
            }

            /* Reset margin on desktop */
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
