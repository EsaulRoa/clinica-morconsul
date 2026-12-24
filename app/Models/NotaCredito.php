<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaCredito extends Model
{
    protected $table = 'notas_credito';

    protected $fillable = [
        'serie',
        'numero',
        'venta_id',
        'cliente_id',
        'sucursal_id',
        'fecha_emision',
        'motivo',
        'subtotal',
        'igv',
        'total',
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

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
