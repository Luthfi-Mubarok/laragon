<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tikets', function (Blueprint $table) {
            $table->id();

            // data tiket
            $table->string('nama');                 // Nama penerbangan/tiket
            $table->string('tujuan');               // Tujuan penerbangan
            $table->date('tanggal');
            $table->time('jam_berangkat')->nullable();
            $table->integer('durasi')->nullable();  // Durasi menit
            $table->string('gate')->nullable();
            $table->string('kode_booking')->nullable();
            $table->integer('harga');

            // relasi
            $table->unsignedBigInteger('maskapai_id')->nullable();
            $table->unsignedBigInteger('bandara_id')->nullable();

            // status pesawat
            $table->enum('status', ['tersedia', 'siap_terbang', 'sampai_tujuan', 'maintenance'])
                  ->default('tersedia');

            $table->timestamps();

            // foreign key
            $table->foreign('maskapai_id')->references('id')->on('maskapais')->onDelete('cascade');
            $table->foreign('bandara_id')->references('id')->on('bandaras')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
