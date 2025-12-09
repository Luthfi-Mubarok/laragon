<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaskapaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('maskapais')->insert([
            ['nama' => 'Garuda Indonesia', 'kode' => 'GA', 'icon' => '🟦✈️'],
            ['nama' => 'Lion Air',         'kode' => 'JT', 'icon' => '🟥🦁'],
            ['nama' => 'Citilink',         'kode' => 'QG', 'icon' => '🟩✈️'],
            ['nama' => 'Batik Air',        'kode' => 'ID', 'icon' => '🟪🛩️'],
            ['nama' => 'Super Air Jet',    'kode' => 'IU', 'icon' => '🟧🚀'],
        ]);
    }
}
