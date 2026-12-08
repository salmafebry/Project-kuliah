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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_active_gps')->default(false);
            $table->unsignedBigInteger('active_bus_id')->nullable();
        });

        Schema::table('buses', function (Blueprint $table) {
            $table->string('status_jalan')->default('Lancar'); // Lancar, Padat, Macet
            $table->integer('estimasi_delay')->default(0); // dalam menit
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'is_active_gps', 'active_bus_id']);
        });

        Schema::table('buses', function (Blueprint $table) {
            $table->dropColumn(['status_jalan', 'estimasi_delay']);
        });
    }
};
