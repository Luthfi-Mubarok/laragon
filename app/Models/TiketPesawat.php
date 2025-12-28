<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketPesawat extends Model
{
    use HasFactory;

    // Nama tabel yang digunakan
    protected $table = 'tiket_pesawat';

    // Kolom yang bisa diisi melalui mass assignment
    protected $fillable = [
        'nama',
        'tujuan',
        'tanggal',
        'jam_berangkat',
        'durasi',
        'gate',
        'harga',
    ];
}
