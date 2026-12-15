<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auto extends Model
{
    /** @use HasFactory<\Database\Factories\AutoFactory> */
    use HasFactory;

    protected $fillable = [
        'id',
        'codigo',
        'marca',
        'modelo',
        'anio',
        'precio',
        'trasmision',
        'estado',
    ];

    protected $casts = [
        'id' => 'integer',
        'anio' => 'integer',
        'precio' => 'decimal:2',
    ];
}

