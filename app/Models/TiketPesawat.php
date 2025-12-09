<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketPesawat extends Model
{
    use HasFactory;

    // Nama tabel (opsional, jika beda dari default "tiket_pesawats")
    protected $table = 'tiket_pesawat';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'nama',
        'tujuan',
        'harga',
    ];
}
