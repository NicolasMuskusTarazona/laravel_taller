<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camper extends Model
{
    use HasFactory;

    // Nombre de la tabla (Laravel lo infiere, pero lo puedes poner explícito)
    protected $table = 'campers';

    // Columnas que puedes llenar masivamente
    protected $fillable = [
        'name',
        'email',
        'phone',
        'age'
    ];
}

// COLUMNAS DE LA TABLA ( IDENTIFICACION PARA LARAVEL )
