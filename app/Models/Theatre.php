<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theatre extends Model
{
    use HasFactory;
    protected $fillable = [
        'theatre_number',
        'capacity'
    ];
    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }
    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function showingtimes()
    {
        return $this->hasMany(ShowingTime::class);
    }
}
