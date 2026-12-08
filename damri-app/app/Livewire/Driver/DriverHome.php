<?php

namespace App\Livewire\Driver;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Bus;

#[Layout('components.layouts.driver')]
class DriverHome extends Component
{
    use WithPagination;

    public $successMessage = '';
    
    // GPS / Trip state
    public $is_active_gps = false;
    public $active_bus_id = null;
    public $latitude = null;
    public $longitude = null;

    public function mount()
    {
        if (session()->has('saldo_update')) {
            $this->successMessage = 'Berhasil Masuk ke Saldo';
            session()->forget('saldo_update');
        }

        $user = auth()->user();
        if ($user) {
            $this->is_active_gps = (bool) $user->is_active_gps;
            $this->active_bus_id = $user->active_bus_id;
            $this->latitude = $user->latitude;
            $this->longitude = $user->longitude;
        }
    }

    public function startTrip()
    {
        $this->validate([
            'active_bus_id' => 'required|exists:buses,id'
        ], [
            'active_bus_id.required' => 'Pilih rute bus terlebih dahulu.'
        ]);

        $user = auth()->user();
        if ($user) {
            $user->update([
                'is_active_gps' => true,
                'active_bus_id' => $this->active_bus_id
            ]);
            $this->is_active_gps = true;
            $this->successMessage = 'Perjalanan dimulai. GPS pelacakan aktif!';
        }
    }

    public function stopTrip()
    {
        $user = auth()->user();
        if ($user) {
            $user->update([
                'is_active_gps' => false,
                'active_bus_id' => null,
                'latitude' => null,
                'longitude' => null
            ]);
            $this->is_active_gps = false;
            $this->active_bus_id = null;
            $this->latitude = null;
            $this->longitude = null;
            $this->successMessage = 'Perjalanan selesai. GPS dinonaktifkan.';
        }
    }

    public function updateCoordinates($lat, $lng)
    {
        $user = auth()->user();
        if ($user && $user->is_active_gps) {
            $user->update([
                'latitude' => $lat,
                'longitude' => $lng
            ]);
            $this->latitude = $lat;
            $this->longitude = $lng;
        }
    }

    public function render()
    {
        $user = auth()->user();
        $saldo = $user ? $user->balance : 0;
        $buses = Bus::where('status', 'Aktif')->get();

        // Fetch real transactions for this driver
        $realTransactions = \App\Models\Transaksi::where('driver_id', $user->id)
            ->where('is_scanned', true)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($t) {
                return [
                    'jam' => $t->updated_at->format('H:i'),
                    'id_user' => $t->id_user,
                    'from' => $t->titik_berangkat,
                    'to' => $t->titik_tujuan,
                    'jarak' => $t->jarak . ' km',
                    'cuan' => 'Rp ' . number_format($t->cuan_supir, 0, ',', '.')
                ];
            });

        return view('livewire.driver.home', [
            'transactions' => $realTransactions,
            'saldo' => $saldo,
            'buses' => $buses
        ]);
    }
}
