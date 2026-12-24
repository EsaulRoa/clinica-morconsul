<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriaClinicaDetalle extends Model
{
    /** @use HasFactory<\Database\Factories\HistoriaClinicaDetalleFactory> */
    use HasFactory;

    protected $table = 'historias_clinicas_detalles';

    protected $fillable = [
        'historia_clinica_id',
        'medico_id',
        'fecha_consulta',
        'motivo_consulta',
        'enfermedad_actual',
        'examen_fisico',
        'diagnostico_presuntivo',
        'tratamiento',
        'observaciones',
    ];

    protected $casts = [
        'examen_fisico' => 'json',
        'fecha_consulta' => 'date',
    ];

    public function historiaClinica()
    {
        return $this->belongsTo(HistoriaClinica::class);
    }

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_id');
    }
}
