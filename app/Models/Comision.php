<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comision extends Model
{
    use HasFactory;

    protected $table = 'comisiones';

    protected $fillable = [
        'medico_id',
        'paciente_referido_id',
        'venta_id',
        'monto_venta',
        'porcentaje_comision',
        'monto_comision',
        'fecha_comision',
        'estado',
        'observaciones'
    ];

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_referido_id');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }
}
