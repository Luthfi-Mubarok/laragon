<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $fillable = [
        'nama',
        'tujuan',
        'tanggal',
        'jam_berangkat',
        'durasi',
        'gate',
        'kode_booking',
        'harga',
        'maskapai_id',
        'bandara_id',
        'status'
    ];

    // RELASI
    public function maskapai()
    {
        return $this->belongsTo(Maskapai::class);
    }

    public function bandara()
    {
        return $this->belongsTo(Bandara::class);
    }

    // ICON STATUS UNTUK DASHBOARD
    public function getStatusIconAttribute()
    {
        return match ($this->status) {
            'tersedia'     => ['icon' => '🟢', 'color' => 'green'],
            'siap_terbang' => ['icon' => '🟡', 'color' => 'gold'],
            'sampai_tujuan'=> ['icon' => '🔵', 'color' => 'blue'],
            'maintenance'  => ['icon' => '🔴', 'color' => 'red'],
            default        => ['icon' => '⚪', 'color' => 'gray'],
        };
    }
}
