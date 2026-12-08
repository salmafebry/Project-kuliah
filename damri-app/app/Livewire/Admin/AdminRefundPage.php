<?php

namespace App\Livewire\Admin;

use App\Models\Refund;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class AdminRefundPage extends Component
{
    use WithPagination;

    public $successMessage = '';

    public function approve($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->update([
            'status' => 'approved',
        ]);
        $this->successMessage = 'Pengajuan refund berhasil disetujui.';
    }

    public function reject($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->update([
            'status' => 'rejected',
        ]);
        $this->successMessage = 'Pengajuan refund telah ditolak.';
    }

    public function render()
    {
        $refunds = Refund::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.refund-page', [
            'refunds' => $refunds,
        ])->layoutData([
            'title' => 'Permintaan Refund Penumpang'
        ]);
    }
}
