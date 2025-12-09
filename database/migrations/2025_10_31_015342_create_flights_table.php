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
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            // Data Rute dan Waktu
            $table->string('flight_number')->unique(); // Nomor penerbangan (e.g., GA-204)
            $table->string('origin_city'); // Kota Asal
            $table->string('destination_city'); // Kota Tujuan
            $table->dateTime('departure_time'); // Waktu Berangkat (Tanggal & Jam)
            $table->dateTime('arrival_time'); // Waktu Tiba (Tanggal & Jam)
            
            // Data Kapasitas dan Harga
            $table->integer('total_seats')->default(150); // Kapasitas total kursi
            $table->integer('available_seats'); // Kursi yang tersedia (akan berkurang saat booking)
            $table->decimal('price', 10, 2); // Harga dasar tiket
            
            // Relasi (Opsional: Jika ada tabel maskapai)
            // $table->foreignId('airline_id')->nullable()->constrained('airlines'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};