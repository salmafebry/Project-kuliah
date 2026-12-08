<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Permintaan Refund Penumpang</h4>
            <span class="text-muted small">Dashboard > <strong>Permintaan Refund</strong></span>
        </div>
    </div>

    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-left: 5px solid #28a745 !important;">
            <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ $successMessage }}
            <button type="button" class="btn-close" wire:click="$set('successMessage', '')" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0 text-center">
                <thead class="table-primary" style="background-color: #bbdefb;">
                    <tr>
                        <th class="py-3">No</th>
                        <th class="py-3">Nama Penumpang</th>
                        <th class="py-3">Bukti Foto</th>
                        <th class="py-3">Metode Retur</th>
                        <th class="py-3">Detail Tujuan</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($refunds as $index => $item)
                        <tr>
                            <td>{{ $refunds->firstItem() + $index }}</td>
                            <td class="fw-bold text-dark">{{ $item->user->name ?? 'User' }} ({{ $item->user->id_user }})</td>
                            <td>
                                @if($item->bukti_foto)
                                    <a href="{{ asset('storage/' . $item->bukti_foto) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $item->bukti_foto) }}" alt="Bukti Foto" class="img-thumbnail" style="max-height: 85px; cursor: pointer;">
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada bukti</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $item->tipe_pengembalian === 'gopay' ? 'bg-info text-white' : 'bg-primary text-white' }}">
                                    {{ ucfirst($item->tipe_pengembalian) }}
                                </span>
                            </td>
                            <td class="text-start ps-3">
                                @if($item->tipe_pengembalian === 'gopay')
                                    <strong>No. Gopay:</strong> {{ $item->nomor_gopay }}
                                @else
                                    <strong>Bank:</strong> {{ $item->nama_bank }}<br>
                                    <strong>No. Rek:</strong> {{ $item->nomor_rekening }}
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'pending')
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">⏳ Pending</span>
                                @elseif($item->status === 'approved')
                                    <span class="badge rounded-pill bg-success px-3 py-2 text-white">🟢 Disetujui</span>
                                @else
                                    <span class="badge rounded-pill bg-danger px-3 py-2 text-white">🔴 Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'pending')
                                    <div class="d-flex justify-content-center gap-2">
                                        <button wire:click="approve({{ $item->id }})" class="btn btn-sm btn-success px-3 py-1 fw-bold rounded-pill text-white border-0">
                                            Setujui
                                        </button>
                                        <button wire:click="reject({{ $item->id }})" class="btn btn-sm btn-danger px-3 py-1 fw-bold rounded-pill text-white border-0">
                                            Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted small">Telah Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Tidak ada pengajuan refund ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $refunds->links() }}
    </div>
</div>
