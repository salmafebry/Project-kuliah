<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Bus;

#[Layout('components.layouts.app')]
class BusPage extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $isCreating = false;
    public $selectedId = null;

    // Form inputs
    public $nomor_kode_bus;
    public $nama_bus;
    public $jam_mulai;
    public $jam_selesai;
    public $nama_terminal_1;
    public $nama_terminal_2;
    public $rute_terminal_1;
    public $rute_terminal_2;

    public function render()
    {
        $query = Bus::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nomor_kode_bus', 'like', '%' . $this->search . '%')
                    ->orWhere('nama_bus', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $buses = $query->paginate(10);

        return view('livewire.bus', [
            'buses' => $buses
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isCreating = true;
    }

    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        $this->selectedId = $id;
        $this->nomor_kode_bus = $bus->nomor_kode_bus;
        $this->nama_bus = $bus->nama_bus;

        $jam = explode(' - ', $bus->jam_operasional);
        $this->jam_mulai = $jam[0] ?? '';
        $this->jam_selesai = $jam[1] ?? '';

        $this->nama_terminal_1 = $bus->nama_terminal_1;
        $this->nama_terminal_2 = $bus->nama_terminal_2;
        $this->rute_terminal_1 = $bus->rute_terminal_1;
        $this->rute_terminal_2 = $bus->rute_terminal_2;

        $this->isCreating = true;
    }

    public function delete($id)
    {
        Bus::findOrFail($id)->delete();
        session()->flash('message', 'Data Bus Berhasil Dihapus.');
    }

    public function cancel()
    {
        $this->isCreating = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->selectedId = null;
        $this->nomor_kode_bus = '';
        $this->nama_bus = '';
        $this->jam_mulai = '';
        $this->jam_selesai = '';
        $this->nama_terminal_1 = '';
        $this->nama_terminal_2 = '';
        $this->rute_terminal_1 = '';
        $this->rute_terminal_2 = '';
    }

    public function store()
    {
        $this->validate([
            'nomor_kode_bus' => 'required',
            'nama_bus' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $data = [
            'nomor_kode_bus' => $this->nomor_kode_bus,
            'nama_bus' => $this->nama_bus,
            'jam_operasional' => $this->jam_mulai . ' - ' . $this->jam_selesai,
            'nama_terminal_1' => $this->nama_terminal_1,
            'nama_terminal_2' => $this->nama_terminal_2,
            'rute_terminal_1' => $this->rute_terminal_1,
            'rute_terminal_2' => $this->rute_terminal_2,
            'status' => 'Aktif'
        ];

        if ($this->selectedId) {
            Bus::find($this->selectedId)->update($data);
            session()->flash('message', 'Data Bus Berhasil Diperbarui.');
        } else {
            Bus::create($data);
            session()->flash('message', 'Data Bus Berhasil Ditambahkan.');
        }

        $this->isCreating = false;
        $this->resetInputFields();
    }
}
