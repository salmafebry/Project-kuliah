<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Harga;

#[Layout('components.layouts.app')]
class HargaPage extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $isCreating = false;
    public $selectedId = null;

    // Form inputs
    public $rentang_jarak;
    public $harga;

    public function render()
    {
        $query = Harga::query();

        if ($this->search) {
            $query->where('rentang_jarak', 'like', '%' . $this->search . '%')
                ->orWhere('harga', 'like', '%' . $this->search . '%');
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $hargas = $query->paginate(10);

        return view('livewire.harga', [
            'hargas' => $hargas
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isCreating = true;
    }

    public function edit($id)
    {
        $h = Harga::findOrFail($id);
        $this->selectedId = $id;
        $this->rentang_jarak = $h->rentang_jarak;
        $this->harga = $h->harga;
        $this->isCreating = true;
    }

    public function delete($id)
    {
        Harga::findOrFail($id)->delete();
        session()->flash('message', 'Data Harga Berhasil Dihapus.');
    }

    public function cancel()
    {
        $this->isCreating = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->selectedId = null;
        $this->rentang_jarak = '';
        $this->harga = '';
    }

    public function store()
    {
        $this->validate([
            'rentang_jarak' => 'required',
            'harga' => 'required',
        ]);

        $data = [
            'rentang_jarak' => $this->rentang_jarak,
            'harga' => $this->harga,
            'status' => 'Aktif'
        ];

        if ($this->selectedId) {
            Harga::find($this->selectedId)->update($data);
            session()->flash('message', 'Data Harga Berhasil Diperbarui.');
        } else {
            Harga::create($data);
            session()->flash('message', 'Data Harga Berhasil Ditambahkan.');
        }

        $this->isCreating = false;
        $this->resetInputFields();
    }
}
