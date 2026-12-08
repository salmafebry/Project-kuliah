<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Master Data Damri</h4>
            <span class="text-muted small">Riwayat Transaksi > <strong>Master Data Damri</strong></span>
        </div>

        <div class="d-flex align-items-center">
            <!-- User Profile Placeholder -->
        </div>
    </div>

    @if($isCreating)
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-4">{{ $selectedId ? 'Edit Data Damri' : 'Form Tambah Data' }}</h5>
                <hr class="mb-4">

                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nomor Kode Damri</label>
                            <input type="text" class="form-control" placeholder="Isi Nomor Kode Damri (Format: 00)"
                                wire:model="nomor_kode_bus">
                            @error('nomor_kode_bus') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nama Damri</label>
                            <input type="text" class="form-control" placeholder="Isi Nama Damri" wire:model="nama_bus">
                            @error('nama_bus') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Operasional</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="text" class="form-control text-center" placeholder="00:00" style="width: 80px;"
                                     wire:model="jam_mulai">
                                <span>sampai</span>
                                <input type="text" class="form-control text-center" placeholder="00:00" style="width: 80px;"
                                     wire:model="jam_selesai">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Terminal 1</label>
                            <input type="text" class="form-control" placeholder="Misal: Terminal Margahayu"
                                wire:model="nama_terminal_1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Terminal 2</label>
                            <input type="text" class="form-control" placeholder="Misal: Terminal Ledeng"
                                wire:model="nama_terminal_2">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Rute Menuju Terminal 1</label>
                        <textarea class="form-control" rows="2" placeholder="Isi Titik Lokasi..."
                            wire:model="rute_terminal_1"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Rute Menuju Terminal 2</label>
                        <textarea class="form-control" rows="2" placeholder="Isi Titik Lokasi..."
                            wire:model="rute_terminal_2"></textarea>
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
                    <input type="text" class="form-control" placeholder="Search by 'Nomor Damri' or 'Nama Damri'"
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
                            <th class="py-3">Nomor Kode Damri</th>
                            <th class="py-3">Nama Damri</th>
                            <th class="py-3">Jam Operasional</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buses as $bus)
                            <tr>
                                <td>{{ $bus->nomor_kode_bus }}</td>
                                <td>{{ $bus->nama_bus }}</td>
                                <td>{{ $bus->jam_operasional }}</td>
                                <td>
                                    @if($bus->status == 'Aktif')
                                        <span class="badge rounded-pill bg-success px-3" style="min-width: 80px;">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary px-3"
                                            style="min-width: 80px; background-color: #e0e0e0 !important; color: #757575;">Tidak
                                            Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm text-primary p-0 border-0" title="Edit"
                                            wire:click="edit({{ $bus->id }})"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm text-warning p-0 border-0" title="Hapus"
                                            wire:click="delete({{ $bus->id }})"
                                            wire:confirm="Apakah Anda yakin ingin menghapus data Damri ini?"><i
                                                class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center" style="margin-top: 50px !important;">
            <div class="text-secondary small">
                Showing {{ $buses->firstItem() ?? 0 }} to {{ $buses->lastItem() ?? 0 }} of {{ $buses->total() }}
                results
            </div>
            <!-- Custom Pagination (Medium Size) -->
            <div class="d-inline-flex align-items-center bg-white border border-secondary border-opacity-50 rounded-4 overflow-hidden shadow-sm"
                style="height: 40px; min-width: 120px;">

                <!-- Previous Page Button -->
                @if ($buses->onFirstPage())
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
                    {{ $buses->currentPage() }}
                </div>

                <!-- Vertical Separator -->
                <div style="width: 1px; height: 25px; background-color: #dee2e6;"></div>

                <!-- Next Page Button -->
                @if ($buses->hasMorePages())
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
