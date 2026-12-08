<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Bus;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.passenger')]
class PassengerBusList extends Component
{
    public $titik_berangkat;
    public $titik_tujuan;

    public function mount()
    {
        $this->titik_berangkat = request()->query('berangkat');
        $this->titik_tujuan = request()->query('tujuan');
    }

    public function render()
    {
        $buses = Bus::where('status', 'Aktif')->get();
        $ruteNotFound = false;
        $ruteNotFoundReason = '';

        if ($this->titik_berangkat && $this->titik_tujuan) {

            // Cek apakah titik berangkat dan tujuan sama
            if (strtolower(trim($this->titik_berangkat)) === strtolower(trim($this->titik_tujuan))) {
                $ruteNotFound = true;
                $ruteNotFoundReason = 'Titik keberangkatan dan tujuan tidak boleh sama.';
                $buses = collect();
            } else {
                // Find location models to get both names (street & marker)
                $lokasiBerangkat = \App\Models\Lokasi::where('nama_jalan', $this->titik_berangkat)->first();
                $lokasiTujuan = \App\Models\Lokasi::where('nama_jalan', $this->titik_tujuan)->first();

                // Jika salah satu lokasi tidak ditemukan di database
                if (!$lokasiBerangkat || !$lokasiTujuan) {
                    $ruteNotFound = true;
                    $ruteNotFoundReason = 'Salah satu atau kedua titik lokasi tidak dikenali. Pastikan nama lokasi sesuai dengan halte yang tersedia.';
                    $buses = collect();
                } else {
                    $buses = $buses->filter(function ($bus) use ($lokasiBerangkat, $lokasiTujuan) {
                        $originName = strtolower($this->titik_berangkat);
                        $destName = strtolower($this->titik_tujuan);
                        $originMarker = strtolower($lokasiBerangkat->titik_lokasi);
                        $destMarker = strtolower($lokasiTujuan->titik_lokasi);

                        // Core Neighborhood Identification
                        $isCibiru = function ($name, $marker) {
                            return str_contains($name, 'cibiru') || str_contains($marker, 'cibiru') || str_contains($name, 'cibeureum') || str_contains($marker, 'cibeureum');
                        };
                        $isCicaheum = function ($name, $marker) {
                            return str_contains($name, 'cicaheum') || str_contains($marker, 'cicaheum') || str_contains($name, 'sarijadi') || str_contains($marker, 'sarijadi');
                        };
                        $isAntapani = function ($name, $marker) {
                            return str_contains($name, 'antapani') || str_contains($marker, 'antapani') || str_contains($name, 'stasiun hall') || str_contains($marker, 'stasiun hall');
                        };

                        // Check for strict neighborhood constraints
                        $originInCibiru = $isCibiru($originName, $originMarker);
                        $destInCibiru   = $isCibiru($destName, $destMarker);
                        $originInCicaheum = $isCicaheum($originName, $originMarker);
                        $destInCicaheum   = $isCicaheum($destName, $destMarker);
                        $originInAntapani = $isAntapani($originName, $originMarker);
                        $destInAntapani   = $isAntapani($destName, $destMarker);

                        if ($originInCibiru || $destInCibiru) {
                            return $bus->nomor_kode_bus === '01';
                        }
                        if ($originInCicaheum || $destInCicaheum) {
                            return in_array($bus->nomor_kode_bus, ['02', '03']);
                        }
                        if ($originInAntapani || $destInAntapani) {
                            return in_array($bus->nomor_kode_bus, ['04', '05']);
                        }

                        // General transit area matching (Shared Roads fallback)
                        $normalize = function ($str) {
                            $str = strtolower($str);
                            $str = str_replace(['jalan ', 'jl. ', 'terminal ', 'ps. ', 'pasar '], '', $str);
                            return trim($str);
                        };

                        $checkMatch = function ($route) use ($originName, $destName, $originMarker, $destMarker, $normalize) {
                            $routeNorm  = $normalize($route);
                            $hasOrigin  = str_contains($routeNorm, $normalize($originName)) || str_contains($routeNorm, $normalize($originMarker));
                            $hasDest    = str_contains($routeNorm, $normalize($destName))   || str_contains($routeNorm, $normalize($destMarker));
                            return $hasOrigin && $hasDest;
                        };

                        $route1 = strtolower($bus->rute_terminal_1);
                        $route2 = strtolower($bus->rute_terminal_2);

                        return $checkMatch($route1) || $checkMatch($route2);
                    });

                    // Ensure only 1 result is shown
                    $buses = $buses->take(1);

                    // Jika tidak ada bus yang cocok — rute tidak dilayani
                    if ($buses->isEmpty()) {
                        $ruteNotFound = true;
                        $ruteNotFoundReason = 'Tidak ada bus DAMRI yang melayani rute dari "' . $this->titik_berangkat . '" ke "' . $this->titik_tujuan . '". Kedua titik tersebut mungkin berada di koridor yang berbeda dan tidak terhubung langsung.';
                    }
                }
            }
        }

        return view('livewire.passenger.bus-list', [
            'buses'              => $buses,
            'ruteNotFound'       => $ruteNotFound,
            'ruteNotFoundReason' => $ruteNotFoundReason,
        ])->layoutData([
            'pageTitle'    => 'Daftar Bus',
            'pageSubtitle' => 'ID User: USR20260115-A'
        ]);
    }
}
