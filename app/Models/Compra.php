<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    /** @use HasFactory<\Database\Factories\CompraFactory> */
    use HasFactory;

    protected $fillable = [
        'serie',
        'numero',
        'proveedor_id',
        'sucursal_id',
        'almacen_id',
        'orden_compra_id',
        'fecha_emision',
        'fecha_vencimiento',
        'tipo_comprobante',
        'numero_comprobante',
        'subtotal',
        'igv',
        'total',
        'estado',
        'tipo_pago',
        'dias_credito',
        'observaciones',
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
        return $this->hasMany(CompraDetalle::class);
    }
}
