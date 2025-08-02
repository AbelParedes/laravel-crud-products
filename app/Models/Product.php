<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ¡IMPORTANTE! Lista aquí los campos que deseas que se puedan asignar masivamente.
    // Nunca pongas campos sensibles como contraseñas aquí.
    protected $fillable = [
        'name',
        'description',
        'price',
    ];
}
