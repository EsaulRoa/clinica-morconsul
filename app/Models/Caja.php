<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $fillable = [
        'nombre',
        'sucursal_id',
        'responsable_id',
        'moneda',
        'saldo_inicial',
        'saldo_actual',
        'fecha_apertura',
        'hora_apertura',
        'fecha_cierre',
        'hora_cierre',
        'estado',
        'observaciones_apertura',
        'observaciones_cierre',
    ];

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoCaja::class);
    }
}
