<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'release_date',
        'trailer',
        'description',
        'header_image',
        'poster_image'
    ];
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'genre_movie');
    }

    public function status()
    {
        return $this->belongsTo(MovieStatus::class);
    }
    public function showingtimes()
    {
        return $this->hasMany(ShowingTime::class);
    }
}
