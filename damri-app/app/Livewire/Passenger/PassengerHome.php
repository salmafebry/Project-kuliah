<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Lokasi;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.passenger')]
class PassengerHome extends Component
{
    public $titik_berangkat;
    public $titik_tujuan;
    public $lokasis;
    public $userLat;
    public $userLng;
    public $pageTitle = 'Damri Bandung';

    public function mount()
    {
        $this->lokasis = Lokasi::all();
    }

    public function render()
    {
        return view('livewire.passenger.passenger-home')
            ->layoutData([
                'pageTitle' => $this->pageTitle,
                'pageSubtitle' => auth()->check() ? 'ID User: ' . auth()->user()->id_user : null
            ]);
    }

    public function cariDamri()
    {
        $this->validate([
            'titik_berangkat' => 'required',
            'titik_tujuan' => 'required',
        ]);

        return redirect()->route('passenger.bus', [
            'berangkat' => $this->titik_berangkat,
            'tujuan' => $this->titik_tujuan
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
