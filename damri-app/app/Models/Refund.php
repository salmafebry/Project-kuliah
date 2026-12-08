<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bukti_foto',
        'tipe_pengembalian',
        'nomor_gopay',
        'nama_bank',
        'nomor_rekening',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
