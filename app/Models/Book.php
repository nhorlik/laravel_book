<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Megmondjuk neki, hogy nincsenek időbélyegek a táblában
    public $timestamps = false; 
}