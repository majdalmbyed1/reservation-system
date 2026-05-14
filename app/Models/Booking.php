<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'booking_price',
        'booking_time',
        'user_id',
        'showing_time_id'
    ];

    public function seats()
    {
        return $this->belongsToMany(Seat::class, 'booking_seat');
    }

    public function snacks()
    {
        return $this->belongsToMany(Snack::class, 'booking_snack')->withPivot('quantity');
    }

    public function showingTime()
    {
        return $this->belongsTo(ShowingTime::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
