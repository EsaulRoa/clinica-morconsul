<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicoEspecialidad extends Model
{
    /** @use HasFactory<\Database\Factories\MedicoEspecialidadFactory> */
    use HasFactory;

    protected $table = 'medico_especialidades';

    protected $fillable = [
        'medico_id',
        'especialidad_id',
        'codigo_colegiatura',
        'porcentaje_comision',
        'activo',
    ];

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_id');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }
}
