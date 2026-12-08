<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

class DriverRegisterPage extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $no_hp;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'no_hp' => 'required|string|min:10|max:15',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'driver',
            'no_hp' => $this->no_hp,
        ]);

        Auth::login($user);

        return redirect()->route('driver.home');
    }

    public function render()
    {
        return view('livewire.auth.driver-register-page')
            ->layout('components.layouts.passenger', ['title' => 'Daftar Supir - Damri Bandung']);
    }
}
