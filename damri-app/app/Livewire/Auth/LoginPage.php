<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class LoginPage extends Component
{
    public $email;
    public $password;
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'accepted',
        ], [
            'remember.accepted' => 'Kotak ini wajib dicentang untuk bisa masuk.'
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('lokasi');
            } elseif ($user->role === 'driver') {
                return redirect()->route('driver.home');
            } elseif ($user->role === 'petugas') {
                return redirect()->route('riwayat-transaksi');
            } else {
                return redirect()->route('passenger.home');
            }
        }

        $this->addError('email', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login-page')
            ->layout('components.layouts.passenger', ['title' => 'Login - Damri Bandung']);
    }
}
