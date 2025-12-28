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
        Schema::create('tiket_pesawat', function (Blueprint $table) {
            $table->id();

            // DATA TIKET PESAWAT
            $table->string('nama');              // Contoh: Jakarta, Surabaya
            $table->string('tujuan');            // Contoh: Bali, Makassar
            $table->date('tanggal');             // Tanggal berangkat
            $table->time('jam_berangkat');       // Jam terbang
            $table->integer('durasi');           // Durasi (menit)
            $table->string('gate');              // Gate penerbangan
            $table->integer('harga');            // Harga tiket

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_pesawat');
    }
};
