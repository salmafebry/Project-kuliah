<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Transaksi;
use App\Models\Bus;
use App\Models\Lokasi;
use App\Models\JarakWaktu;
use App\Models\User;
use App\Services\GoogleMapsService;

#[Layout('components.layouts.passenger')]
class PassengerTracking extends Component
{
    public $transaksiId;
    public $transaksi;
    public $bus;
    public $lokasiAwal;
    public $lokasiAkhir;

    // GPS and tracking state
    public $driverLat = null;
    public $driverLng = null;
    public $isDriverActive = false;
    public $isSimulation = false;
    public $simulatedStep = 0;

    // ETA and Traffic details
    public $baseDurationMinutes = 25;
    public $trafficDelayMinutes = 0;
    public $trafficStatus = 'Lancar';
    public $etaMinutes = 25;
    
    public $mapData = null;

    public function mount($id)
    {
        $this->transaksiId = $id;
        $this->transaksi = Transaksi::findOrFail($id);

        // Fetch Bus
        $busParts = explode(' - ', $this->transaksi->bus);
        $this->bus = Bus::where('nomor_kode_bus', $busParts[0] ?? '')->first();
        if ($this->bus) {
            $this->trafficStatus = $this->bus->status_jalan ?? 'Lancar';
            $this->trafficDelayMinutes = $this->bus->estimasi_delay ?? 0;
        }

        // Fetch Locations
        $this->lokasiAwal = Lokasi::where('nama_jalan', $this->transaksi->titik_berangkat)
            ->orWhere('titik_lokasi', $this->transaksi->titik_berangkat)
            ->first();
        $this->lokasiAkhir = Lokasi::where('nama_jalan', $this->transaksi->titik_tujuan)
            ->orWhere('titik_lokasi', $this->transaksi->titik_tujuan)
            ->first();

        // Find base duration in JarakWaktu table
        $jw = JarakWaktu::where('titik_berangkat', $this->transaksi->titik_berangkat)
            ->where('titik_tujuan', $this->transaksi->titik_tujuan)
            ->first();

        if ($jw && preg_match('/(\d+)\s+Jam\s+(\d+)\s+Menit/', $jw->waktu, $matches)) {
            $this->baseDurationMinutes = ($matches[1] * 60) + $matches[2];
        }

        $this->loadRuteData();
        $this->refreshLocation();
    }

    public function loadRuteData()
    {
        if (!$this->lokasiAwal || !$this->lokasiAkhir) {
            return;
        }

        try {
            $mapsService = new GoogleMapsService();
            $directions = $mapsService->getDirections(
                $this->lokasiAwal->latitude,
                $this->lokasiAwal->longitude,
                $this->lokasiAkhir->latitude,
                $this->lokasiAkhir->longitude
            );

            if ($directions) {
                $this->mapData = [
                    'polyline' => $directions['polyline'] ?? '',
                    'distance' => $directions['distance']['text'] ?? '-',
                    'duration' => $directions['duration']['text'] ?? '-',
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Maps Error inside PassengerTracking: ' . $e->getMessage());
        }
    }

    public function toggleSimulation()
    {
        $this->isSimulation = !$this->isSimulation;
        $this->simulatedStep = 0;
        $this->refreshLocation();
    }

    public function refreshLocation()
    {
        // 1. Refresh traffic details from Bus
        if ($this->bus) {
            $this->bus->refresh();
            $this->trafficStatus = $this->bus->status_jalan ?? 'Lancar';
            $this->trafficDelayMinutes = $this->bus->estimasi_delay ?? 0;
        }

        $driver = null;
        if ($this->bus) {
            $driver = User::where('role', 'driver')
                ->where('active_bus_id', $this->bus->id)
                ->where('is_active_gps', true)
                ->first();
        }

        if ($driver && !$this->isSimulation) {
            // Use active driver location
            $this->isDriverActive = true;
            $this->driverLat = $driver->latitude;
            $this->driverLng = $driver->longitude;

            // Calculate ETA based on driver distance to destination using Haversine
            if ($this->lokasiAkhir && $this->driverLat && $this->driverLng) {
                $distanceToDest = $this->calculateDistance(
                    $this->driverLat, 
                    $this->driverLng, 
                    $this->lokasiAkhir->latitude, 
                    $this->lokasiAkhir->longitude
                );
                
                // Estimate time: distance / speed (average 25 km/h) * 60 minutes + delay
                $remainingMinutes = round(($distanceToDest / 25) * 60);
                $this->etaMinutes = max(1, $remainingMinutes + $this->trafficDelayMinutes);
            } else {
                $this->etaMinutes = $this->baseDurationMinutes + $this->trafficDelayMinutes;
            }
        } else {
            // Simulation or No active driver
            if ($this->isSimulation && $this->lokasiAwal && $this->lokasiAkhir) {
                $this->isDriverActive = true;
                
                // Interpolate location between Start and End
                $ratio = $this->simulatedStep / 10;
                $this->driverLat = $this->lokasiAwal->latitude + ($this->lokasiAkhir->latitude - $this->lokasiAwal->latitude) * $ratio;
                $this->driverLng = $this->lokasiAwal->longitude + ($this->lokasiAkhir->longitude - $this->lokasiAwal->longitude) * $ratio;

                // Adjust remaining ETA based on simulation progress
                $remainingRatio = 1 - $ratio;
                $this->etaMinutes = max(1, round(($this->baseDurationMinutes * $remainingRatio) + $this->trafficDelayMinutes));

                // Advance simulation
                $this->simulatedStep = ($this->simulatedStep + 1) % 11;
            } else {
                // No active driver & no simulation
                $this->isDriverActive = false;
                $this->driverLat = null;
                $this->driverLng = null;
                $this->etaMinutes = $this->baseDurationMinutes + $this->trafficDelayMinutes;
            }
        }

        $this->dispatch('coordinatesUpdated', [
            'lat' => $this->driverLat,
            'lng' => $this->driverLng,
            'eta' => $this->etaMinutes,
            'isActive' => $this->isDriverActive
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function render()
    {
        return view('livewire.passenger.tracking')
            ->layoutData([
                'pageTitle' => 'Live-Tracking Bus',
                'pageSubtitle' => 'Lacak perjalanan bus Anda secara real-time.'
            ]);
    }
}
