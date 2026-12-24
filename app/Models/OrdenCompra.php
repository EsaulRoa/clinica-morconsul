<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompra extends Model
{
    /** @use HasFactory<\Database\Factories\OrdenCompraFactory> */
    use HasFactory;

    protected $table = 'ordenes_compra';

    protected $fillable = [
        'numero_orden',
        'proveedor_id',
        'sucursal_id',
        'fecha_emision',
        'fecha_entrega_estimada',
        'estado',
        'subtotal',
        'igv',
        'total',
        'observaciones',
        'usuario_id',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Persona::class, 'proveedor_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function detalles()
    {
        return $this->hasMany(OrdenCompraDetalle::class);
    }
}
