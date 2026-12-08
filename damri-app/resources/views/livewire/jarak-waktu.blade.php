<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Master Data Jarak & Waktu</h4>
            <span class="text-muted small">Riwayat Transaksi > <strong>Master Data Jarak & Waktu</strong></span>
        </div>

        <div class="d-flex align-items-center">
            <!-- User Profile Placeholder -->
        </div>
    </div>

    @if($isCreating)
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-4">{{ $selectedId ? 'Edit Data Jarak & Waktu' : 'Form Tambah Data' }}</h5>
                <hr class="mb-4">

                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Titik Berangkat</label>
                            <select class="form-select" wire:model="titik_berangkat">
                                <option value="">Pilih Titik Lokasi (yang telah diinput di Master Data Lokasi)</option>
                                @foreach($lokasiOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('titik_berangkat') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Titik Tujuan</label>
                            <select class="form-select" wire:model="titik_tujuan">
                                <option value="">Pilih Titik Lokasi (yang telah diinput di Master Data Lokasi)</option>
                                @foreach($lokasiOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('titik_tujuan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jarak</label>
                            <input type="text" class="form-control" placeholder="Misal: 3 km" wire:model="jarak">
                            @error('jarak') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Waktu</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="text" class="form-control text-center" placeholder="00" style="width: 80px;"
                                    wire:model="jam">
                                <span>Jam</span>
                                <input type="text" class="form-control text-center" placeholder="00" style="width: 80px;"
                                    wire:model="menit">
                                <span>Menit</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary px-5"
                            style="background-color: #1565c0;">Simpan</button>
                        <button type="button" class="btn btn-secondary px-5 ms-2" wire:click="cancel">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex gap-2" style="width: 70%;">
                <div class="input-group" style="width: 50%;">
                    <input type="text" class="form-control" placeholder="Search by 'Titik Berangkat' or 'Titik Tujuan'"
                        wire:model.live="search">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                </div>

                <div style="width: 50%;">
                    <select class="form-select" wire:model.live="filterStatus">
                        <option value="">Choose Filter by 'Status'</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary" style="background-color: #1565c0;" wire:click="create">+ Tambah</button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead style="background-color: #bbdefb;">
                        <tr>
                            <th class="py-3">Titik Berangkat</th>
                            <th class="py-3">Titik Tujuan</th>
                            <th class="py-3">Jarak</th>
                            <th class="py-3">Waktu</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jarakWaktus as $item)
                            <tr>
                                <td>{{ $item->titik_berangkat }}</td>
                                <td>{{ $item->titik_tujuan }}</td>
                                <td>{{ $item->jarak }}</td>
                                <td>{{ $item->waktu }}</td>
                                <td>
                                    @if($item->status == 'Aktif')
                                        <span class="badge rounded-pill bg-success px-3" style="min-width: 80px;">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary px-3"
                                            style="min-width: 80px; background-color: #e0e0e0 !important; color: #757575;">Tidak
                                            Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm text-primary p-0 border-0" title="Edit" wire:click="edit({{ $item->id }})"><i
                                                class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm text-warning p-0 border-0" title="Hapus" wire:click="delete({{ $item->id }})" wire:confirm="Apakah Anda yakin ingin menghapus data ini?"><i
                                                class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center" style="margin-top: 50px !important;">
            <div class="text-secondary small">
                Showing {{ $jarakWaktus->firstItem() ?? 0 }} to {{ $jarakWaktus->lastItem() ?? 0 }} of {{ $jarakWaktus->total() }} results
            </div>
            <!-- Custom Pagination (Medium Size) -->
            <div class="d-inline-flex align-items-center bg-white border border-secondary border-opacity-50 rounded-4 overflow-hidden shadow-sm"
                style="height: 40px; min-width: 120px;">

                <!-- Previous Page Button -->
                @if ($jarakWaktus->onFirstPage())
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
                <div
                    class="px-3 d-flex align-items-center justify-content-center h-100 fw-bold fs-6 text-dark">
                    {{ $jarakWaktus->currentPage() }}
                </div>

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Next Page Button -->
                @if ($jarakWaktus->hasMorePages())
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

        <style>
            .btn-pagination:hover {
                background-color: #f8f9fa;
            }
        </style>
    @endif
</div>
