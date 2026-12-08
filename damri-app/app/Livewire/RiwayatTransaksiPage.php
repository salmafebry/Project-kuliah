<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\RiwayatTransaksi;

class RiwayatTransaksiPage extends Component
{
    use WithPagination;

    public $search;

    protected $queryString = ['search'];

    public function render()
    {
        // Fetch all transactions to calculate totals
        $allTrans = RiwayatTransaksi::all();

        // Calculate Saldo Admin: Sum of (penumpang_bayar - cuan_supir)
        $saldoAdmin = $allTrans->sum(function ($t) {
            // Remove 'Rp' and formatting
            $bayar = (float) str_replace(['Rp', '.', ','], ['', '', ''], $t->penumpang_bayar);
            $cuan = (float) str_replace(['Rp', '.', ','], ['', '', ''], $t->cuan_supir);
            return $bayar - $cuan;
        });

        $saldoSubscribe = 0; // No data yet
        $saldoTotal = $saldoAdmin + $saldoSubscribe;

        // Today's requests (loaded dynamically from database)
        $refundCount = \App\Models\Refund::where('status', 'pending')->count();
        $tarikDanaCount = \App\Models\Withdrawal::where('status', 'pending')->count();

        $query = RiwayatTransaksi::query();

        if ($this->search) {
            $query->where('bus', 'like', '%' . $this->search . '%')
                ->orWhere('id_user', 'like', '%' . $this->search . '%');
        }

        $transaksis = $query->paginate(10);

        return view('livewire.riwayat-transaksi', [
            'transaksis' => $transaksis,
            'saldoAdmin' => $saldoAdmin,
            'saldoSubscribe' => $saldoSubscribe,
            'saldoTotal' => $saldoTotal,
            'refundCount' => $refundCount,
            'tarikDanaCount' => $tarikDanaCount,
        ]);
    }
}
