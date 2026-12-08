<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kode_bus');
            $table->string('nama_bus');
            $table->string('jam_operasional');
            $table->string('nama_terminal_1')->nullable();
            $table->string('nama_terminal_2')->nullable();
            $table->text('rute_terminal_1')->nullable();
            $table->text('rute_terminal_2')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
