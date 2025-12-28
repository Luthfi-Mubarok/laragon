<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('flights', function (Blueprint $table) {

            if (!Schema::hasColumn('flights', 'flight_number')) {
                $table->string('flight_number');
            }

            if (!Schema::hasColumn('flights', 'airline')) {
                $table->string('airline');
            }

            if (!Schema::hasColumn('flights', 'origin')) {
                $table->string('origin');
            }

            if (!Schema::hasColumn('flights', 'destination')) {
                $table->string('destination');
            }

            if (!Schema::hasColumn('flights', 'departure_time')) {
                $table->dateTime('departure_time');
            }

            if (!Schema::hasColumn('flights', 'arrival_time')) {
                $table->dateTime('arrival_time');
            }

            if (!Schema::hasColumn('flights', 'price')) {
                $table->integer('price');
            }
        });
    }

    public function down(): void
    {
        // kosongkan atau drop kolom jika perlu
    }
};
