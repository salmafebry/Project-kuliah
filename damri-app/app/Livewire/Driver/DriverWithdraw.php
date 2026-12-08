<?php

namespace App\Livewire\Driver;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.driver')]
class DriverWithdraw extends Component
{
    public $saldo;
    public $amount = '';
    public $method = ''; // 'gopay' or 'bank'

    public function mount()
    {
        $this->saldo = auth()->user()->balance ?? 0;
    }

    public $gopayNumber = '';
    public $bankName = '';
    public $accountNumber = '';

    public $showSuccessModal = false;

    public function updatedAmount($value)
    {
        $this->amount = str_replace(['.', ','], '', $value);
    }

    public function selectMethod($type)
    {
        $this->method = $type;
    }

    public function submit()
    {
        // Hilangkan tanda titik (.) atau koma (,) agar diinput sebagai angka murni
        $this->amount = str_replace(['.', ','], '', $this->amount);

        $this->validate([
            'amount' => 'required|numeric|min:1000|max:' . $this->saldo,
            'method' => 'required|in:gopay,bank',
        ], [
            'amount.max' => 'Jumlah penarikan melebihi saldo Anda.',
            'amount.min' => 'Batas minimal penarikan adalah Rp 1.000.',
            'amount.required' => 'Jumlah penarikan wajib diisi.',
            'amount.numeric' => 'Jumlah penarikan harus berupa angka.',
        ]);

        if ($this->method == 'gopay') {
            $this->validate(['gopayNumber' => 'required'], [
                'gopayNumber.required' => 'Nomor Gopay wajib diisi.'
            ]);
        } else {
            $this->validate([
                'bankName' => 'required',
                'accountNumber' => 'required'
            ], [
                'bankName.required' => 'Nama Bank wajib diisi.',
                'accountNumber.required' => 'Nomor Rekening wajib diisi.'
            ]);
        }

        // Create withdrawal request in DB
        \App\Models\Withdrawal::create([
            'user_id' => auth()->id(),
            'amount' => $this->amount,
            'method' => $this->method,
            'gopay_number' => $this->gopayNumber ?: null,
            'bank_name' => $this->bankName ?: null,
            'account_number' => $this->accountNumber ?: null,
            'status' => 'pending',
        ]);

        // Deduct balance from driver
        $user = auth()->user();
        $user->balance -= $this->amount;
        $user->save();

        // Refresh component's saldo
        $this->saldo = $user->balance;

        $this->showSuccessModal = true;
    }

    public function goHome()
    {
        return redirect()->route('driver.home');
    }

    public function render()
    {
        return view('livewire.driver.withdraw');
    }
}
