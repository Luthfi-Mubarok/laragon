<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tiket;
use Carbon\Carbon;

class UpdateTiketStatus extends Command
{
    protected $signature = 'tikets:update-status';
    protected $description = 'Update status tiket otomatis berdasarkan waktu';

    public function handle()
    {
        $now = Carbon::now();

        $tikets = Tiket::all();

        foreach ($tikets as $tiket) {

            if (!$tiket->tanggal || !$tiket->jam_berangkat || !$tiket->durasi) {
                continue;
            }

            $tanggalBerangkat = Carbon::parse($tiket->tanggal . ' ' . $tiket->jam_berangkat);
            $waktuSampai = $tanggalBerangkat->copy()->addMinutes($tiket->durasi);

            // STATUS 1: Pesawat tersedia
            if ($now->lt($tanggalBerangkat->copy()->subMinutes(15))) {
                $tiket->status = 'tersedia';
            }

            // STATUS 2: Siap terbang (H-15 menit)
            if (
                $now->between(
                    $tanggalBerangkat->copy()->subMinutes(15),
                    $tanggalBerangkat
                )
            ) {
                $tiket->status = 'siap_terbang';
            }

            // STATUS 3: Sedang terbang → sampai tujuan
            if ($now->between($tanggalBerangkat, $waktuSampai)) {
                $tiket->status = 'sampai_tujuan';
            }

            // STATUS 4: Lewat jadwal → maintenance
            if ($now->gt($waktuSampai)) {
                $tiket->status = 'maintenance';
            }

            $tiket->save();
        }

        $this->info('Status tiket diperbarui otomatis.');
    }
}
