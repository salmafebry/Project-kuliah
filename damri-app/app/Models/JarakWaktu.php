<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JarakWaktu extends Model
{
    use HasFactory;

    protected $table = 'jarak_waktus';

    protected $fillable = [
        'titik_berangkat',
        'titik_tujuan',
        'jarak',
        'waktu',
        'status',
    ];
}
