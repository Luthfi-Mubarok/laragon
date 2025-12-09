<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BandaraSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bandaras')->insert([
            ['nama' => 'Soekarno-Hatta',      'kode' => 'CGK', 'kota' => 'Jakarta'],
            ['nama' => 'Ngurah Rai',          'kode' => 'DPS', 'kota' => 'Bali'],
            ['nama' => 'Juanda',              'kode' => 'SUB', 'kota' => 'Surabaya'],
            ['nama' => 'Minangkabau',         'kode' => 'PDG', 'kota' => 'Padang'],
            ['nama' => 'Sultan Mahmud Badaruddin II', 'kode' => 'PLM', 'kota' => 'Palembang'],
            ['nama' => 'Fatmawati Soekarno',  'kode' => 'BKS', 'kota' => 'Bengkulu'],
        ]);
    }
}
