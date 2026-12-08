<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Lokasi;
use App\Services\GoogleMapsService;

#[Layout('components.layouts.app')]
class LokasiPage extends Component
{
    use WithPagination;

    public $search = '';
    public $filter = '';
    public $isCreating = false;
    public $selectedId = null;

    // Form inputs
    public $area;
    public $nama_jalan;
    public $titik_lokasi;
    public $latitude;
    public $longitude;
    public $mapLocation = null;

    protected $listeners = ['locationSelected' => 'handleLocationSelected'];

    public function render()
    {
        $query = Lokasi::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama_jalan', 'like', '%' . $this->search . '%')
                    ->orWhere('titik_lokasi', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter) {
            if (in_array($this->filter, ['Aktif', 'Tidak Aktif'])) {
                $query->where('status', $this->filter);
            } else {
                $query->where('area', $this->filter);
            }
        }

        $lokasis = $query->paginate(10);

        return view('livewire.lokasi', [
            'lokasis' => $lokasis
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isCreating = true;
    }

    public function edit($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $this->selectedId = $id;
        $this->area = $lokasi->area;
        $this->nama_jalan = $lokasi->nama_jalan;
        $this->titik_lokasi = $lokasi->titik_lokasi;
        $this->latitude = $lokasi->latitude;
        $this->longitude = $lokasi->longitude;
        $this->mapLocation = [
            'latitude' => $lokasi->latitude,
            'longitude' => $lokasi->longitude,
        ];
        $this->isCreating = true;
    }

    public function delete($id)
    {
        Lokasi::findOrFail($id)->delete();
        session()->flash('message', 'Data Lokasi Berhasil Dihapus.');
    }

    public function cancel()
    {
        $this->isCreating = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->selectedId = null;
        $this->area = '';
        $this->nama_jalan = '';
        $this->titik_lokasi = '';
        $this->latitude = null;
        $this->longitude = null;
        $this->mapLocation = null;
    }

    /**
     * Handle ketika lokasi dipilih dari maps
     */
    public function handleLocationSelected($data)
    {
        $this->latitude = $data['latitude'];
        $this->longitude = $data['longitude'];
        $this->mapLocation = [
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ];
    }

    public function store()
    {
        $this->validate([
            'area' => 'required',
            'nama_jalan' => 'required',
            'titik_lokasi' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if ($this->selectedId) {
            $lokasi = Lokasi::find($this->selectedId);
            $lokasi->update([
                'area' => $this->area,
                'nama_jalan' => $this->nama_jalan,
                'titik_lokasi' => $this->titik_lokasi,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ]);
            session()->flash('message', 'Data Lokasi Berhasil Diperbarui.');
        } else {
            Lokasi::create([
                'area' => $this->area,
                'nama_jalan' => $this->nama_jalan,
                'titik_lokasi' => $this->titik_lokasi,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'status' => 'Aktif'
            ]);
            session()->flash('message', 'Data Lokasi Berhasil Ditambahkan.');
        }

        $this->isCreating = false;
        $this->resetInputFields();
    }

    /**
     * Geocode address menggunakan Google Maps
     */
    public function geocodeAddress()
    {
        $this->validate([
            'nama_jalan' => 'required',
        ]);

        try {
            $mapsService = new GoogleMapsService();
            $result = $mapsService->geocodeAddress($this->nama_jalan, $this->area);

            if ($result) {
                $this->latitude = $result['latitude'];
                $this->longitude = $result['longitude'];
                $this->mapLocation = [
                    'latitude' => $result['latitude'],
                    'longitude' => $result['longitude'],
                ];
                $this->dispatch('mapUpdated', $this->mapLocation);
            } else {
                $this->addError('nama_jalan', 'Alamat tidak ditemukan. Silakan pilih di maps.');
            }
        } catch (\Exception $e) {
            $this->addError('nama_jalan', 'Error: ' . $e->getMessage());
        }
    }
}
