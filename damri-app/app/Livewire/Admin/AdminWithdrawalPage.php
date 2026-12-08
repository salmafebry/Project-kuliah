<?php

namespace App\Livewire\Admin;

use App\Models\Withdrawal;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class AdminWithdrawalPage extends Component
{
    use WithPagination;

    public $successMessage = '';

    public function approve($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update([
            'status' => 'approved',
        ]);
        $this->successMessage = 'Permintaan penarikan dana berhasil disetujui.';
    }

    public function reject($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update([
            'status' => 'rejected',
        ]);

        // Refund driver balance since we deducted it on submission
        $driver = $withdrawal->user;
        if ($driver) {
            $driver->balance += $withdrawal->amount;
            $driver->save();
        }

        $this->successMessage = 'Permintaan penarikan dana telah ditolak dan dana dikembalikan ke saldo driver.';
    }

    public function render()
    {
        $withdrawals = Withdrawal::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.withdrawal-page', [
            'withdrawals' => $withdrawals,
        ])->layoutData([
            'title' => 'Permintaan Penarikan Dana Driver'
        ]);
    }
}
