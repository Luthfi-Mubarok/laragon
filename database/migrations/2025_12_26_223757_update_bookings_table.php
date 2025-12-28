<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            if (!Schema::hasColumn('bookings', 'booking_code')) {
                $table->string('booking_code');
            }

            if (!Schema::hasColumn('bookings', 'total_price')) {
                $table->integer('total_price');
            }

            if (!Schema::hasColumn('bookings', 'status')) {
                $table->enum('status', ['pending', 'paid'])->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_code', 'total_price', 'status']);
        });
    }
};
