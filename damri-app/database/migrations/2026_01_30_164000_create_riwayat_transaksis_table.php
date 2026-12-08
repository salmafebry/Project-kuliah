<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('riwayat_transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('bus');
            $table->string('jam');
            $table->string('id_user');
            $table->string('titik_berangkat');
            $table->string('titik_tujuan');
            $table->string('jarak');
            $table->string('cuan_supir');
            $table->string('penumpang_bayar');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayat_transaksis');
    }
};
