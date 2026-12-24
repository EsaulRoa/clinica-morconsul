<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenLaboratorio extends Model
{
    use HasFactory;

    protected $table = 'examenes_laboratorio';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'tipo_muestra',
        'precio',
        'tiempo_resultado',
        'activo'
    ];
}
