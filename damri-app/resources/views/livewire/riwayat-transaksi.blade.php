<div>
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h2 class="fw-bold fs-3 text-dark mb-0">Riwayat Transaksi</h2>
            <p class="text-secondary small mb-0">
                Halo <span class="fw-bold">Admin!</span> Semangat bekerja dan melayani User yaa, <span
                    class="fw-bold">cuan menanti!</span>
            </p>
        </div>
        <div class="d-flex align-items-center bg-primary-subtle px-3 py-2 rounded-pill">
            <!-- Notification Dropdown -->
            <div class="dropdown me-3">
                <div class="position-relative cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill fs-5 text-dark"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2"
                    style="border-radius: 15px; width: 280px;">
                    <li class="px-3 py-2 fw-bold border-bottom mb-2">Info Update & Notifikasi</li>
                    <li>
                        <a class="dropdown-item py-2 px-3 border-bottom" href="#">
                            <div class="fw-bold small">Sistem Diperbarui</div>
                            <div class="text-secondary smaller" style="font-size: 0.8rem;">Versi 1.2.5 - Fitur caching
                                rute aktif.</div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 px-3 border-bottom" href="#">
                            <div class="fw-bold small">15 Transaksi Baru</div>
                            <div class="text-secondary smaller" style="font-size: 0.8rem;">Riwayat hari ini telah
                                diperbarui otomatis.</div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 px-3" href="#">
                            <div class="fw-bold small">Maintenance Terjadwal</div>
                            <div class="text-secondary smaller" style="font-size: 0.8rem;">Besok pukul 02.00 - 04.00
                                WIB.</div>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Account Dropdown -->
            <div class="dropdown d-flex align-items-center">
                <div class="d-flex align-items-center cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-4 text-dark me-2"></i>
                    <span class="small fw-bold text-primary">ADM20260101-A</span>
                    <i class="bi bi-chevron-down ms-2 small"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 15px;">
                    <li class="px-3 py-2 fw-bold border-bottom mb-2 text-primary">Role Switching</li>
                    <li><a class="dropdown-item py-2" href="{{ route('driver.home') }}"><i
                                class="bi bi-person-badge-fill me-2"></i>APP Driver</a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('passenger.home') }}"><i
                                class="bi bi-people-fill me-2"></i>APP Penumpang</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-power me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Top Stats Cards (White) -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div
                class="card p-3 border-2 border-primary shadow-sm h-100 d-flex align-items-center justify-content-center">
                <h6 class="fw-bold mb-0 text-dark">Saldo Biaya Admin: Rp {{ number_format($saldoAdmin, 0, ',', '.') }}
                </h6>
            </div>
        </div>
        <div class="col-md-4">
            <div
                class="card p-3 border-2 border-primary shadow-sm h-100 d-flex align-items-center justify-content-center">
                <h6 class="fw-bold mb-0 text-dark">Saldo Biaya Subscribe: Rp
                    {{ number_format($saldoSubscribe, 0, ',', '.') }}</h6>
            </div>
        </div>
        <div class="col-md-4">
            <div
                class="card p-3 border-2 border-primary shadow-sm h-100 d-flex align-items-center justify-content-center">
                <h6 class="fw-bold mb-0 text-dark">Saldo Total: Rp {{ number_format($saldoTotal, 0, ',', '.') }}</h6>
            </div>
        </div>
    </div>

    <!-- Bottom Stats Cards (Blue) -->
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div
                class="card p-3 bg-primary text-white border-0 shadow h-100 d-flex align-items-center justify-content-center">
                <h6 class="fw-bold mb-0">Permintaan Refund Hari Ini: {{ $refundCount }}</h6>
            </div>
        </div>
        <div class="col-md-6">
            <div
                class="card p-3 bg-primary text-white border-0 shadow h-100 d-flex align-items-center justify-content-center">
                <h6 class="fw-bold mb-0">Permintaan Tarik Dana Supir Hari Ini: {{ $tarikDanaCount }}</h6>
            </div>
        </div>
    </div>

    <!-- Search Tool -->
    <div class="mb-3 position-relative" style="max-width: 400px;">
        <input type="text" class="form-control rounded-pill ps-4 py-2 border-primary"
            placeholder="Search by 'Bus' or 'ID User'" wire:model.live.debounce.300ms="search">
        <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3 text-primary"></i>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-primary-subtle text-dark">
                    <tr>
                        <th class="py-3 px-3">No</th>
                        <th class="py-3">Bus</th>
                        <th class="py-3">Jam</th>
                        <th class="py-3">ID User</th>
                        <th class="py-3">Titik Berangkat</th>
                        <th class="py-3">Titik Tujuan</th>
                        <th class="py-3">Jarak</th>
                        <th class="py-3">Cuan Supir</th>
                        <th class="py-3">Penumpang Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $index => $item)
                        <tr>
                            <td class="px-3">{{ $transaksis->firstItem() + $index }}</td>
                            <td>{{ $item->bus }}</td>
                            <td>{{ $item->jam }}</td>
                            <td>{{ $item->id_user }}</td>
                            <td>{{ $item->titik_berangkat }}</td>
                            <td>{{ $item->titik_tujuan }}</td>
                            <td>{{ $item->jarak }}</td>
                            <td>{{ $item->cuan_supir }}</td>
                            <td>{{ $item->penumpang_bayar }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-secondary">Tidak ada data transaksi ditemukan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end" style="margin-top: 50px !important; padding: 1rem;">
            <!-- Custom Pagination matching user image (Medium Size) -->
            <div class="d-inline-flex align-items-center bg-white border border-secondary border-opacity-50 rounded-4 overflow-hidden shadow-sm"
                style="height: 40px; min-width: 120px;">

                <!-- Previous Page Button -->
                @if ($transaksis->onFirstPage())
                    <div class="px-2 d-flex align-items-center justify-content-center h-100 text-secondary opacity-25"
                        style="cursor: not-allowed;">
                        <i class="bi bi-chevron-left fs-6"></i>
                    </div>
                @else
                    <button wire:click="previousPage"
                        class="px-2 d-flex align-items-center justify-content-center h-100 border-0 bg-transparent btn-pagination">
                        <i class="bi bi-chevron-left fs-6 text-secondary"></i>
                    </button>
                @endif

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Current Page Number -->
                <div class="px-3 d-flex align-items-center justify-content-center h-100 fw-bold fs-6 text-dark">
                    {{ $transaksis->currentPage() }}
                </div>

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Next Page Button -->
                @if ($transaksis->hasMorePages())
                    <button wire:click="nextPage"
                        class="px-2 d-flex align-items-center justify-content-center h-100 border-0 bg-transparent btn-pagination">
                        <i class="bi bi-chevron-right fs-6 text-dark"></i>
                    </button>
                @else
                    <div class="px-2 d-flex align-items-center justify-content-center h-100 text-secondary opacity-25"
                        style="cursor: not-allowed;">
                        <i class="bi bi-chevron-right fs-6"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .btn-pagination:hover {
            background-color: #f8f9fa;
        }
    </style>
</div>
