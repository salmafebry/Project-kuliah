<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\JarakWaktu;

#[Layout('components.layouts.app')]
class JarakWaktuPage extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $isCreating = false;
    public $selectedId = null;

    // Form inputs
    public $titik_berangkat;
    public $titik_tujuan;
    public $jarak;
    public $jam;
    public $menit;

    // Options
    public $lokasiOptions = [];

    public function render()
    {
        $query = JarakWaktu::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('titik_berangkat', 'like', '%' . $this->search . '%')
                    ->orWhere('titik_tujuan', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $jarakWaktus = $query->paginate(10);

        return view('livewire.jarak-waktu', [
            'jarakWaktus' => $jarakWaktus
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->lokasiOptions = \App\Models\Lokasi::pluck('titik_lokasi', 'titik_lokasi')->toArray();
        $this->isCreating = true;
    }

    public function edit($id)
    {
        $jw = JarakWaktu::findOrFail($id);
        $this->selectedId = $id;
        $this->titik_berangkat = $jw->titik_berangkat;
        $this->titik_tujuan = $jw->titik_tujuan;
        $this->jarak = $jw->jarak;

        // Parse "X Jam Y Menit"
        if (preg_match('/(\d+)\s+Jam\s+(\d+)\s+Menit/', $jw->waktu, $matches)) {
            $this->jam = $matches[1];
            $this->menit = $matches[2];
        } else {
            $this->jam = '0';
            $this->menit = '0';
        }

        $this->lokasiOptions = \App\Models\Lokasi::pluck('titik_lokasi', 'titik_lokasi')->toArray();
        $this->isCreating = true;
    }

    public function delete($id)
    {
        JarakWaktu::findOrFail($id)->delete();
        session()->flash('message', 'Data Jarak & Waktu Berhasil Dihapus.');
    }

    public function cancel()
    {
        $this->isCreating = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->selectedId = null;
        $this->titik_berangkat = '';
        $this->titik_tujuan = '';
        $this->jarak = '';
        $this->jam = '';
        $this->menit = '';
    }

    public function store()
    {
        $this->validate([
            'titik_berangkat' => 'required',
            'titik_tujuan' => 'required',
            'jarak' => 'required',
        ]);

        $data = [
            'titik_berangkat' => $this->titik_berangkat,
            'titik_tujuan' => $this->titik_tujuan,
            'jarak' => $this->jarak,
            'waktu' => ($this->jam ?? '0') . ' Jam ' . ($this->menit ?? '0') . ' Menit',
            'status' => 'Aktif'
        ];

        if ($this->selectedId) {
            JarakWaktu::find($this->selectedId)->update($data);
            session()->flash('message', 'Data Jarak & Waktu Berhasil Diperbarui.');
        } else {
            JarakWaktu::create($data);
            session()->flash('message', 'Data Jarak & Waktu Berhasil Ditambahkan.');
        }

        $this->isCreating = false;
        $this->resetInputFields();
    }
}
