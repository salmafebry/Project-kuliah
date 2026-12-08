<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Bus;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.passenger')]
class PassengerPayment extends Component
{
    public $bus;
    public $titik_berangkat;
    public $titik_tujuan;
    public $paymentMethod = '';
    public $showQrisModal = false;

    public $pageTitle = 'Halaman Pembayaran';

    public $jam_berangkat;
    public $jam_sampai;
    public $buffer_time;

    public $qrUrl = '';
    public $qrReference = '';
    public $errorMessage = '';

    public function mount($id)
    {
        $this->bus = Bus::findOrFail($id);
        $this->titik_berangkat = request()->query('berangkat');
        $this->titik_tujuan = request()->query('tujuan');
        $this->jam_berangkat = request()->query('jam_berangkat');
        $this->jam_sampai = request()->query('jam_sampai');
        $this->buffer_time = request()->query('buffer_time');
    }

    public function render()
    {
        return view('livewire.passenger.payment')
            ->layoutData([
                'pageTitle' => $this->pageTitle,
                'pageSubtitle' => 'ID User: USR20260115-A'
            ]);
    }

    public $activeTransactionId = null;

    public function showQris(\App\Services\TripayService $tripay)
    {
        $this->validate([
            'paymentMethod' => 'required'
        ]);

        $this->errorMessage = '';

        // If we already have an active pending transaction for this bus trip, we can reuse it
        // But for simplicity in this flow, let's create a new one to ensure fresh QR

        $localRef = 'PAY-' . strtoupper(bin2hex(random_bytes(4)));

        $response = $tripay->createQRISTransaction([
            'amount' => 8000,
            'customer_name' => auth()->user()?->name ?? 'User Bus',
            'route' => ($this->bus->nomor_kode_bus ?? '') . ' ' . $this->titik_berangkat . ' - ' . $this->titik_tujuan,
            'merchant_ref' => $localRef,
        ]);

        if ($response['success']) {
            $this->qrUrl = $response['data']['qr_url'] ?? '';
            $this->qrReference = $response['data']['reference'] ?? '';

            // Create pending transaction in DB
            $transaksi = \App\Models\Transaksi::create([
                'bus' => $this->bus->nomor_kode_bus . ' - ' . $this->bus->nama_bus,
                'jam' => now()->format('H:i'),
                'id_user' => auth()->user()->id_user ?? 'USR-UNKNOWN',
                'titik_berangkat' => $this->titik_berangkat,
                'titik_tujuan' => $this->titik_tujuan,
                'jarak' => 9.0,
                'cuan_supir' => 7000,
                'penumpang_bayar' => 8000,
                'status' => 'pending',
                'qr_url' => $this->qrUrl,
                'qr_reference' => $this->qrReference,
                'jam_berangkat' => $this->jam_berangkat,
                'jam_sampai' => $this->jam_sampai,
                'buffer_time' => $this->buffer_time,
                'kode_pembayaran' => $localRef, // Align with merchant_ref sent to Tripay
            ]);

            $this->activeTransactionId = $transaksi->id;
            $this->showQrisModal = true;
        } else {
            $this->errorMessage = $response['message'];
        }
    }

    public function confirmPayment()
    {
        if (!$this->activeTransactionId) {
            return;
        }

        // Redirect to Receipt with ID
        return redirect()->route('passenger.receipt', ['id' => $this->activeTransactionId]);
    }

    public function simulateSuccessCallback()
    {
        if (!$this->activeTransactionId) {
            return;
        }

        $transaksi = \App\Models\Transaksi::find($this->activeTransactionId);
        if ($transaksi) {
            $transaksi->update(['status' => 'completed']);
            session()->flash('message', 'Simulasi Callback Tripay Sukses!');
        }

        return redirect()->route('passenger.receipt', ['id' => $this->activeTransactionId]);
    }
}
