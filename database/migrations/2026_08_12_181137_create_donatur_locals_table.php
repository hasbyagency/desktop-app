<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donatur_locals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_donatur', 25)->unique();
            $table->string('sapaan', 10);
            $table->string('nama', 100);
            $table->string('nomor_handphone', 25)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('npwz', 50)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Penanda status sinkronisasi ke API Server
            $table->boolean('is_synced')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donatur_locals');
    }
};
