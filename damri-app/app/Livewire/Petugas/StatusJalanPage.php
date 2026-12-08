<?php

namespace App\Livewire\Petugas;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Bus;

#[Layout('components.layouts.app')]
class StatusJalanPage extends Component
{
    public $search = '';
    public $selectedId = null;

    // Form inputs
    public $status_jalan = 'Lancar';
    public $estimasi_delay = 0;

    public $successMessage = '';

    protected $rules = [
        'status_jalan' => 'required|in:Lancar,Padat,Macet',
        'estimasi_delay' => 'required|integer|min:0|max:180',
    ];

    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        $this->selectedId = $id;
        $this->status_jalan = $bus->status_jalan ?? 'Lancar';
        $this->estimasi_delay = $bus->estimasi_delay ?? 0;
    }

    public function save()
    {
        $this->validate();

        if ($this->selectedId) {
            $bus = Bus::findOrFail($this->selectedId);
            $bus->update([
                'status_jalan' => $this->status_jalan,
                'estimasi_delay' => $this->estimasi_delay,
            ]);

            $this->selectedId = null;
            $this->successMessage = 'Status Lalu Lintas Rute ' . $bus->nomor_kode_bus . ' Berhasil Diperbarui.';
        }
    }

    public function quickUpdate($id, $status)
    {
        $bus = Bus::findOrFail($id);
        
        $delay = 0;
        if ($status === 'Padat') {
            $delay = 10;
        } elseif ($status === 'Macet') {
            $delay = 25;
        }

        $bus->update([
            'status_jalan' => $status,
            'estimasi_delay' => $delay,
        ]);

        $this->successMessage = 'Status Lalu Lintas Rute ' . $bus->nomor_kode_bus . ' Diperbarui ke ' . $status . ' (Delay ' . $delay . 'm).';
    }

    public function cancel()
    {
        $this->selectedId = null;
    }

    public function render()
    {
        $query = Bus::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nomor_kode_bus', 'like', '%' . $this->search . '%')
                  ->orWhere('nama_bus', 'like', '%' . $this->search . '%');
            });
        }

        $buses = $query->paginate(10);

        return view('livewire.petugas.status-jalan', [
            'buses' => $buses
        ])->layoutData([
            'title' => 'Update Status Lalu Lintas'
        ]);
    }
}
