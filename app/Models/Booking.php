<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'flight_id',
        'booking_code',
        'user_name',
        'user_email',
        'total_price',
        'status',
    ];

    /**
     * Relasi ke Flight
     */
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    /**
     * Relasi ke User (login)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Passenger (jika ada)
     */
    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    /**
     * Generate booking code otomatis
     */
    protected static function booted()
    {
        static::creating(function ($booking) {

            // Kalau belum di-set dari controller
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'BOOK-' . strtoupper(Str::random(6));
            }

            // Auto isi nama & email user login (optional, aman)
            if (auth()->check()) {
                $booking->user_id = auth()->id();
                $booking->user_name = auth()->user()->name;
                $booking->user_email = auth()->user()->email;
            }
        });
    }
}
