<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extinguisher extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial_number',
        'type',
        'capacity',
        'location',
        'last_inspection_date',
        'next_inspection_date',
        'manufacture_date',
        'status',
        'notes',
    ];

    // Opcional: Para facilitar el manejo de fechas
    protected $dates = [
        'last_inspection_date',
        'next_inspection_date',
        'manufacture_date',
    ];
}
