<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompraDetalle extends Model
{
    /** @use HasFactory<\Database\Factories\OrdenCompraDetalleFactory> */
    use HasFactory;

    protected $table = 'orden_compra_detalles';

    protected $fillable = [
        'orden_compra_id',
        'articulo_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'igv',
        'total',
        'observaciones',
    ];

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
