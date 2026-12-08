<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold d-inline-block me-2">Permintaan Penarikan Dana Driver</h4>
            <span class="text-muted small">Dashboard > <strong>Penarikan Dana</strong></span>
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
                        <th class="py-3">Nama Driver</th>
                        <th class="py-3">Jumlah Penarikan</th>
                        <th class="py-3">Metode Transfer</th>
                        <th class="py-3">Detail Tujuan</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $index => $item)
                        <tr>
                            <td>{{ $withdrawals->firstItem() + $index }}</td>
                            <td class="fw-bold text-dark">{{ $item->user->name ?? 'Driver' }} ({{ $item->user->id_user }})</td>
                            <td class="fw-bold text-primary">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $item->method === 'gopay' ? 'bg-info text-white' : 'bg-primary text-white' }}">
                                    {{ ucfirst($item->method) }}
                                </span>
                            </td>
                            <td class="text-start ps-3">
                                @if($item->method === 'gopay')
                                    <strong>No. Gopay:</strong> {{ $item->gopay_number }}
                                @else
                                    <strong>Bank:</strong> {{ $item->bank_name }}<br>
                                    <strong>No. Rek:</strong> {{ $item->account_number }}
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
                            <td colspan="7" class="text-center py-4 text-secondary">Tidak ada pengajuan penarikan dana ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $withdrawals->links() }}
    </div>
</div>
