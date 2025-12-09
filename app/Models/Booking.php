<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_id',
        'booking_code',
        'user_name',
        'user_email',
        'total_price',
        'status',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    // Generate kode booking otomatis
    protected static function booted()
    {
        static::creating(function ($booking) {
            $booking->booking_code = 'BOOK-' . strtoupper(Str::random(6));
        });
    }
}
