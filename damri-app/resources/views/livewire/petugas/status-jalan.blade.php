<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Update Status Lalu Lintas Rute</h4>
            <span class="text-muted small">Petugas > <strong>Status Lalu Lintas</strong></span>
        </div>
    </div>

    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-left: 5px solid #28a745 !important;">
            <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ $successMessage }}
            <button type="button" class="btn-close" wire:click="$set('successMessage', '')" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($selectedId)
        <!-- Edit Form -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-3">Edit Status Lalu Lintas</h5>
                <hr class="mb-4">

                <form wire:submit.prevent="save">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Rute Bus</label>
                            <input type="text" class="form-control bg-light" readonly 
                                value="No. {{ \App\Models\Bus::find($selectedId)->nomor_kode_bus }} - {{ \App\Models\Bus::find($selectedId)->nama_bus }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kondisi Jalan</label>
                            <select class="form-select" wire:model="status_jalan">
                                <option value="Lancar">🟢 Lancar (Tidak Ada Hambatan)</option>
                                <option value="Padat">🟡 Padat (Lalu Lintas Tersendat)</option>
                                <option value="Macet">🔴 Macet (Kemacetan Parah)</option>
                            </select>
                            @error('status_jalan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Estimasi Keterlambatan (Menit)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" placeholder="0" wire:model="estimasi_delay">
                                <span class="input-group-text bg-white">Menit</span>
                            </div>
                            @error('estimasi_delay') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="text-start mt-4">
                        <button type="submit" class="btn btn-primary px-4" style="background-color: #1565c0; border: none;">Simpan</button>
                        <button type="button" class="btn btn-secondary px-4 ms-2" wire:click="cancel">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Table List -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="input-group" style="width: 40%;">
            <input type="text" class="form-control" placeholder="Cari Kode atau Nama Rute..." wire:model.live="search">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0 text-center">
                <thead class="table-primary" style="background-color: #bbdefb;">
                    <tr>
                        <th class="py-3">Kode Bus</th>
                        <th class="py-3 text-start ps-4">Nama Rute</th>
                        <th class="py-3">Jam Operasional</th>
                        <th class="py-3">Status Lalu Lintas</th>
                        <th class="py-3">Delay Tambahan</th>
                        <th class="py-3">Quick Update</th>
                        <th class="py-3">Edit Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buses as $item)
                        <tr>
                            <td class="fw-bold text-primary">{{ $item->nomor_kode_bus }}</td>
                            <td class="text-start ps-4">{{ $item->nama_bus }}</td>
                            <td>{{ $item->jam_operasional }}</td>
                            <td>
                                @if(($item->status_jalan ?? 'Lancar') === 'Lancar')
                                    <span class="badge rounded-pill bg-success px-3 py-2" style="min-width: 80px;">🟢 Lancar</span>
                                @elseif($item->status_jalan === 'Padat')
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2" style="min-width: 80px; background-color: #ffc107 !important;">🟡 Padat</span>
                                @else
                                    <span class="badge rounded-pill bg-danger px-3 py-2" style="min-width: 80px;">🔴 Macet</span>
                                @endif
                            </td>
                            <td>
                                @if(($item->estimasi_delay ?? 0) > 0)
                                    <span class="text-danger fw-bold">+{{ $item->estimasi_delay }} Menit</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button wire:click="quickUpdate({{ $item->id }}, 'Lancar')" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.65rem;">Lancar</button>
                                    <button wire:click="quickUpdate({{ $item->id }}, 'Padat')" class="btn btn-sm btn-outline-warning py-1 px-2 text-dark" style="font-size: 0.65rem;">Padat</button>
                                    <button wire:click="quickUpdate({{ $item->id }}, 'Macet')" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.65rem;">Macet</button>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm text-primary p-0 border-0" title="Edit" wire:click="edit({{ $item->id }})">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Rute tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $buses->links() }}
    </div>
</div>
