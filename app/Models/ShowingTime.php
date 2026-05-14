<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowingTime extends Model
{
    use HasFactory;
    protected $fillable = [
        'showing_time'
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function theatre()
    {
        return $this->belongsTo(Theatre::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
