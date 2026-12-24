<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospitalization extends Model
{
    use HasFactory;

    protected $table = 'hospitalizaciones';

    protected $fillable = [
        'paciente_id',
        'medico_tratante_id',
        'sucursal_id',
        'numero_habitacion',
        'fecha_ingreso',
        'hora_ingreso',
        'fecha_alta',
        'hora_alta',
        'estado',
        'motivo_ingreso',
        'diagnostico_ingreso',
        'observaciones'
    ];

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id');
    }

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_tratante_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
}
