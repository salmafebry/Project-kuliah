<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatTransaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus',
        'jam',
        'id_user',
        'titik_berangkat',
        'titik_tujuan',
        'jarak',
        'cuan_supir',
        'penumpang_bayar',
    ];
}
