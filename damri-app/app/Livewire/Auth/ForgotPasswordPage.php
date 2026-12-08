<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;

class ForgotPasswordPage extends Component
{
    public $email;
    public $status = null;

    #[Layout('components.layouts.passenger')]
    public function render()
    {
        return view('livewire.auth.forgot-password-page');
    }

    public function sendResetLink()
    {
        $this->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Alamat email tidak ditemukan dalam sistem kami.',
        ]);

        try {
            $status = Password::broker()->sendResetLink(
                ['email' => $this->email]
            );

            if ($status == Password::RESET_LINK_SENT) {
                $this->status = 'Link reset kata sandi telah dikirim ke email Anda.';
                $this->email = '';
            } else {
                $this->addError('email', __($status));
            }
        } catch (\Exception $e) {
            $this->addError('email', 'Gagal mengirim email. Pastikan "Sandi Aplikasi" di file .env sudah benar. Error: ' . $e->getMessage());
        }
    }
}
