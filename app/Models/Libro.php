<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    //campos del sistema que conoce como modificables

    protected $fillable = [
        'nombre',
        'autor',
        'editorial',
        'precio',
    ];

}
