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
        Schema::create('jarak_waktus', function (Blueprint $table) {
            $table->id();
            $table->string('titik_berangkat');
            $table->string('titik_tujuan');
            $table->string('jarak');
            $table->string('waktu');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jarak_waktus');
    }
};
