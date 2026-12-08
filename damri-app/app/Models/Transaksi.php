<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'bus',
        'jam',
        'id_user',
        'titik_berangkat',
        'titik_tujuan',
        'jarak',
        'cuan_supir',
        'penumpang_bayar',
        'status',
        'is_scanned',
        'driver_id',
        'qr_url',
        'qr_reference',
        'jam_berangkat',
        'jam_sampai',
        'buffer_time',
        'kode_pembayaran',
    ];
}
