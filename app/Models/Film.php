<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'image',
        'title',
        'genre',
        'director',
        'release_year',
    ];
}
