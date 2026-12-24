<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    /** @use HasFactory<\Database\Factories\HistoriaClinicaFactory> */
    use HasFactory;

    protected $table = 'historias_clinicas';
    protected $fillable = [
        'paciente_id',
        'numero_historia',
        'antecedentes',
        'alergias',
        'medicamentos_actuales',
        'signos_vitales',
    ];

    protected $casts = [
        'signos_vitales' => 'json',
    ];

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id');
    }

    public function detalles()
    {
        return $this->hasMany(HistoriaClinicaDetalle::class, 'historia_clinica_id');
    }
}
