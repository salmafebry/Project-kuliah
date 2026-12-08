<?php

namespace App\Livewire\Driver;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.driver')]
class DriverVerifyReceipt extends Component
{
    public $id_transaksi;
    public $transaksi;
    public $error = '';

    public function mount($id)
    {
        // Handle TicketValid- prefix
        $cleanId = str_replace('TicketValid-', '', $id);
        $this->id_transaksi = $cleanId;

        $this->transaksi = \App\Models\Transaksi::find($cleanId);

        if (!$this->transaksi) {
            $this->error = 'Tiket tidak ditemukan / Barcode tidak valid.';
        } elseif ($this->transaksi->status !== 'completed') {
            $this->error = 'Pembayaran belum lunas. Silakan minta penumpang bayar dulu pak.';
        } elseif ($this->transaksi->is_scanned) {
            $this->error = 'Tiket ini SUDAH PERNAH DISCAN sebelumnya.';
        }
    }

    public function render()
    {
        return view('livewire.driver.verify-receipt');
    }

    public function addToSaldo()
    {
        if ($this->error || !$this->transaksi || $this->transaksi->is_scanned) {
            return;
        }

        $user = auth()->user();

        // Use the cuan_supir from the actual transaction
        $amount = $this->transaksi->cuan_supir ?? 7000;

        $user->increment('balance', $amount);

        // Mark as scanned
        $this->transaksi->update([
            'is_scanned' => true,
            'driver_id' => $user->id
        ]);

        session()->flash('saldo_update', true);
        session()->flash('amount_added', $amount);

        return redirect()->route('driver.home');
    }
}
