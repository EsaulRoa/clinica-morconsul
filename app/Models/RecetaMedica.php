<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaMedica extends Model
{
    /** @use HasFactory<\Database\Factories\RecetaMedicaFactory> */
    use HasFactory;

    protected $table = 'recetas_medicas';

    protected $fillable = [
        'paciente_id',
        'medico_id',
        'cita_id',
        'historia_clinica_detalle_id',
        'fecha_emision',
        'indicaciones_generales',
        'estado',
        'usuario_id',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
    ];

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id');
    }

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_id');
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalle::class, 'receta_medica_id');
    }

    public function historiaClinicaDetalle()
    {
        return $this->belongsTo(HistoriaClinicaDetalle::class);
    }
}
