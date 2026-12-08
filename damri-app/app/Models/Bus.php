<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'buses';

    protected $fillable = [
        'nomor_kode_bus',
        'nama_bus',
        'jam_operasional',
        'nama_terminal_1',
        'nama_terminal_2',
        'rute_terminal_1',
        'rute_terminal_2',
        'status',
        'status_jalan',
        'estimasi_delay',
    ];
}
