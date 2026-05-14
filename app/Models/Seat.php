<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;
    protected $fillable = [
        'seat_number',
        'status'
    ];
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_seat');
    }

    public function theatre()
    {
        return $this->belongsTo(Theatre::class);
    }
}
