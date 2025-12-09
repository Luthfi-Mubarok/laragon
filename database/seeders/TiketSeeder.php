<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiketSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tikets')->insert([
            [
                'nama' => 'GA-101',
                'tujuan' => 'Jakarta',
                'tanggal' => now()->addDays(1),
                'jam_berangkat' => '08:00',
                'durasi' => 90,
                'gate' => 'A1',
                'kode_booking' => 'GA101X',
                'harga' => 1500000,
                'maskapai_id' => 1,
                'bandara_id'  => 1,
                'status' => 'tersedia',
            ],
            [
                'nama' => 'JT-220',
                'tujuan' => 'Bengkulu',
                'tanggal' => now()->addDays(2),
                'jam_berangkat' => '12:30',
                'durasi' => 80,
                'gate' => 'B2',
                'kode_booking' => 'JT220Z',
                'harga' => 900000,
                'maskapai_id' => 2,
                'bandara_id'  => 6,
                'status' => 'siap_terbang',
            ],
            [
                'nama' => 'QG-556',
                'tujuan' => 'Bali',
                'tanggal' => now()->addDays(3),
                'jam_berangkat' => '17:45',
                'durasi' => 120,
                'gate' => 'C3',
                'kode_booking' => 'QG556P',
                'harga' => 1300000,
                'maskapai_id' => 3,
                'bandara_id'  => 2,
                'status' => 'maintenance',
            ]
        ]);
    }
}
