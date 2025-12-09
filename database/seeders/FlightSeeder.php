<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('flights')->insert([
            [
                'flight_number' => 'GA101',
                'airline' => 'Garuda Indonesia',
                'origin' => 'Jakarta',
                'destination' => 'Bali',
                'departure_time' => '2025-11-02 08:00:00',
                'arrival_time' => '2025-11-02 10:00:00',
                'price' => 1200000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'flight_number' => 'SJ202',
                'airline' => 'Sriwijaya Air',
                'origin' => 'Surabaya',
                'destination' => 'Makassar',
                'departure_time' => '2025-11-02 09:30:00',
                'arrival_time' => '2025-11-02 11:30:00',
                'price' => 900000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
