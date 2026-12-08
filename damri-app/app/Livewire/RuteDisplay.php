<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\RiwayatTransaksi;
use App\Services\GoogleMapsService;

class RuteDisplay extends Component
{
    public $transaksiId;
    public $mapData = null;
    public $loading = true;

    public function mount($transaksiId)
    {
        $this->transaksiId = $transaksiId;
        $this->loadRuteData();
    }

    public function loadRuteData()
    {
        $transaksi = RiwayatTransaksi::with(['lokasiAwal', 'lokasiAkhir'])->findOrFail($this->transaksiId);

        if (!$transaksi->lokasiAwal || !$transaksi->lokasiAkhir) {
            $this->loading = false;
            return;
        }

        try {
            $mapsService = new GoogleMapsService();
            $directions = $mapsService->getDirections(
                $transaksi->lokasiAwal->latitude,
                $transaksi->lokasiAwal->longitude,
                $transaksi->lokasiAkhir->latitude,
                $transaksi->lokasiAkhir->longitude
            );

            if ($directions) {
                $this->mapData = [
                    'from' => $transaksi->lokasiAwal,
                    'to' => $transaksi->lokasiAkhir,
                    'directions' => $directions,
                    'distance' => $directions['distance']['text'] ?? '-',
                    'duration' => $directions['duration']['text'] ?? '-',
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Maps Error: ' . $e->getMessage());
        }

        $this->loading = false;
    }

    public function render()
    {
        return view('livewire.rute-display');
    }
}
