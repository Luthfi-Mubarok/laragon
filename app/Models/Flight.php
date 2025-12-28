<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $fillable = [
        'dari','tujuan','tanggal','maskapai',
        'jam_berangkat','jam_tiba','kelas','harga'
    ];
}
