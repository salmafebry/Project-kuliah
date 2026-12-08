<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Bus;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.passenger')]
class PassengerCekOngkos extends Component
{
    public $bus;
    public $titik_berangkat;
    public $titik_tujuan;
    public $calculated = false;

    // Hardcoded for demo/MVP based on image warning
    public $jarak = '9 km';
    public $waktu = '25 menit';
    public $ongkos = 'Rp 4.900';
    public $admin = 'Rp 100';
    public $total = 'Rp 5.000';

    public function mount($id)
    {
        $this->bus = Bus::findOrFail($id);
        $this->titik_berangkat = request()->query('berangkat');
        $this->titik_tujuan = request()->query('tujuan');
    }

    public function render()
    {
        return view('livewire.passenger.cek-ongkos')
            ->layoutData([
                'pageTitle' => 'Cek Ongkos',
                'pageSubtitle' => 'ID User: USR20260115-A'
            ]);
    }

    public function hitung()
    {
        // Simulate calculation
        $this->calculated = true;
    }
}
