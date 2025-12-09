<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bandaras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                // Soekarno-Hatta
            $table->string('kode', 10)->unique();  // CGK, DPS, SUB, BKS
            $table->string('kota')->nullable();    // Jakarta, Bali
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bandaras');
    }
};
