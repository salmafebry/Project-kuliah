<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('bus');
            $table->string('jam');
            $table->string('id_user');
            $table->string('titik_berangkat');
            $table->string('titik_tujuan');
            $table->decimal('jarak', 8, 2); // In km
            $table->decimal('cuan_supir', 12, 2);
            $table->decimal('penumpang_bayar', 12, 2);
            $table->string('status')->default('completed');
            $table->string('jam_berangkat')->nullable();
            $table->string('jam_sampai')->nullable();
            $table->integer('buffer_time')->nullable();
            $table->string('kode_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
