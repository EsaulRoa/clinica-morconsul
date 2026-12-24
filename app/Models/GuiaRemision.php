<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiaRemision extends Model
{
    protected $table = 'guias_remision';

    protected $fillable = [
        'serie',
        'numero',
        'venta_id',
        'cliente_id',
        'sucursal_origen_id',
        'sucursal_destino_id',
        'transportista_id',
        'fecha_emision',
        'fecha_trasalado',
        'motivo_traslado',
        'estado',
        'observaciones',
        'usuario_id'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Persona::class, 'cliente_id');
    }

    public function sucursalOrigen()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_origen_id');
    }

    public function sucursalDestino()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_destino_id');
    }

    public function transportista()
    {
        return $this->belongsTo(Persona::class, 'transportista_id');
    }

    public function detalles()
    {
        return $this->hasMany(GuiaRemisionDetalle::class, 'guia_remision_id');
    }
}
