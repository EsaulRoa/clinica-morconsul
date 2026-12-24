<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudLaboratorio extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_laboratorio';

    protected $fillable = [
        'paciente_id',
        'medico_solicitante_id',
        'fecha_solicitud',
        'estado',
        'observaciones',
        'usuario_id'
    ];
    
    protected $casts = [
        'fecha_solicitud' => 'date',
    ];

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id');
    }

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_solicitante_id');
    }

    public function detalles()
    {
        return $this->hasMany(SolicitudLaboratorioDetalle::class, 'solicitud_laboratorio_id');
    }
}
