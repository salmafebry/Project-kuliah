<?php

namespace App\Livewire\Passenger;

use Livewire\Component;
use App\Models\Bus;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('components.layouts.passenger')]
class PassengerBooking extends Component
{
    public $bus;
    public $titik_berangkat;
    public $titik_tujuan;
    public $showModal = false;

    // Inputs
    public $jam_sampai;
    public $buffer_time = 30; // Default minutes
    public $waktu_pengingat = 30; // Default minutes

    // Calculated
    public $jam_berangkat;
    public $jam_alarm;

    public function mount($id)
    {
        $this->bus = Bus::findOrFail($id);
        $this->titik_berangkat = request()->query('berangkat');
        $this->titik_tujuan = request()->query('tujuan');
        $this->jam_sampai = Carbon::now()->addHour()->format('H:i');
        $this->calculateTimes();
    }

    public function updated($propertyName)
    {
        $this->calculateTimes();
    }

    public function calculateTimes()
    {
        try {
            $sampai = Carbon::createFromFormat('H:i', $this->jam_sampai);

            // Logic: Berangkat = Sampai - TravelTime (25m static) - BufferTime
            $this->jam_berangkat = $sampai->copy()->subMinutes(25 + $this->buffer_time)->format('H:i');

            // Logic: Alarm = Berangkat - Pengingat
            $this->jam_alarm = $sampai->copy()->subMinutes(25 + $this->buffer_time + $this->waktu_pengingat)->format('H:i');

        } catch (\Exception $e) {
            // Handle invalid time format if needed
        }
    }

    public function confirmBooking()
    {
        $this->showModal = true;
    }

    public function processBooking()
    {
        // Redirect to Payment
        return redirect()->route('passenger.payment', [
            'id' => $this->bus->id,
            'berangkat' => $this->titik_berangkat,
            'tujuan' => $this->titik_tujuan,
            'jam_berangkat' => $this->jam_berangkat,
            'jam_sampai' => $this->jam_sampai,
            'buffer_time' => $this->buffer_time,
        ]);
    }

    public function render()
    {
        return view('livewire.passenger.booking')
            ->layoutData([
                'pageTitle' => 'Booking',
                'pageSubtitle' => 'ID User: USR20260115-A'
            ]);
    }
}
