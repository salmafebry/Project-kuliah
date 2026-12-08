<?php

namespace App\Livewire\Driver;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.driver')]
class DriverScan extends Component
{
    public function render()
    {
        return view('livewire.driver.scan');
    }

    // Simulation method removed
}
