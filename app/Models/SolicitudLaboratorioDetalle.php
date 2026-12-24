<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudLaboratorioDetalle extends Model
{
    use HasFactory;

    protected $table = 'solicitud_laboratorio_detalles';

    protected $fillable = [
        'solicitud_laboratorio_id',
        'examen_laboratorio_id',
        'indicaciones',
        'resultado',
        'archivo_resultado'
    ];

    public function examen()
    {
        return $this->belongsTo(ExamenLaboratorio::class, 'examen_laboratorio_id');
    }
}
