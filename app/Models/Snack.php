<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Snack extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'price'
    ];
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_snack')->withPivot('quantity');
    }
    public function snackType()
    {
        return $this->belongsTo(SnackType::class);
    }
}
