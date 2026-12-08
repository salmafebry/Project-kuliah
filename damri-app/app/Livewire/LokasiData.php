<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Lokasi;

class LokasiData extends Component
{
    protected $layout = null; // 👈 Tambahkan ini!

    public $search = '';
    public $filterArea = '';
    public $filterStatus = '';

    protected $listeners = ['refreshLokasi' => '$refresh'];

    public function render()
    {
        $query = Lokasi::query();

        if ($this->search) {
            $query->where('nama_jalan', 'like', '%' . $this->search . '%')
                  ->orWhere('titik_lokasi', 'like', '%' . $this->search . '%');
        }

        if ($this->filterArea) {
            $query->where('area', $this->filterArea);
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $lokasis = $query->paginate(10);

        return view('livewire.lokasi-data', [
            'lokasis' => $lokasis,
        ]);
    }

    public function delete($id)
    {
        Lokasi::find($id)->delete();
        $this->dispatch('refreshLokasi');
    }
}