<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.passenger')]
class PassengerRefund extends Component
{
    use WithFileUploads;

    public $bukti_foto;
    public $tipe_pengembalian = 'gopay'; // gopay or bank
    public $nomor_gopay;
    public $nama_bank;
    public $nomor_rekening;

    public $showSuccessModal = false;

    public function render()
    {
        return view('livewire.passenger.refund');
    }

    public function submit()
    {
        $this->validate([
            'bukti_foto' => 'required|image|max:1024',
        ]);

        if ($this->tipe_pengembalian == 'gopay') {
            $this->validate(['nomor_gopay' => 'required']);
        } else {
            $this->validate([
                'nama_bank' => 'required',
                'nomor_rekening' => 'required'
            ]);
        }

        // Store the photo
        $path = $this->bukti_foto->store('refunds', 'public');

        // Create the Refund Request in DB
        \App\Models\Refund::create([
            'user_id' => auth()->id(),
            'bukti_foto' => $path,
            'tipe_pengembalian' => $this->tipe_pengembalian,
            'nomor_gopay' => $this->nomor_gopay,
            'nama_bank' => $this->nama_bank,
            'nomor_rekening' => $this->nomor_rekening,
            'status' => 'pending',
        ]);

        $this->showSuccessModal = true;
    }
}
