<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Bus;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('components.layouts.passenger')]
class PassengerReceipt extends Component
{
    public $bus;
    public $titik_berangkat;
    public $titik_tujuan;
    public $jam_sampai;
    public $buffer_time;
    public $jam_berangkat;

    public $transaksi;
    public $id_user;
    public $kode_pembayaran;

    public function mount($id)
    {
        $this->transaksi = \App\Models\Transaksi::findOrFail($id);

        // Extract Bus info
        // Format of 'bus' field is 'nomor_kode_bus - nama_bus'
        $busParts = explode(' - ', $this->transaksi->bus);
        $this->bus = Bus::where('nomor_kode_bus', $busParts[0] ?? '')->first() ?? new Bus();

        $this->titik_berangkat = $this->transaksi->titik_berangkat;
        $this->titik_tujuan = $this->transaksi->titik_tujuan;
        $this->jam_sampai = $this->transaksi->jam_sampai;
        $this->buffer_time = $this->transaksi->buffer_time . ' menit';
        $this->jam_berangkat = $this->transaksi->jam_berangkat;
        $this->id_user = $this->transaksi->id_user;
        $this->kode_pembayaran = $this->transaksi->kode_pembayaran;
    }

    public function render()
    {
        return view('livewire.passenger.receipt')
            ->layoutData([
                'pageTitle' => 'Bukti Pembayaran',
                'pageSubtitle' => 'ID User: ' . $this->id_user
            ]);
    }
}
