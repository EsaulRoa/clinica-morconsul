<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    /** @use HasFactory<\Database\Factories\CompraDetalleFactory> */
    use HasFactory;

    protected $fillable = [
        'compra_id',
        'articulo_id',
        'cantidad',
        'precio_unitario',
        'descuento',
        'subtotal',
        'igv',
        'total',
        'cantidad_recibida',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
