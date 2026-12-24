<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CotizacionDetalle extends Model
{
    use HasFactory;

    protected $table = 'cotizacion_detalles';

    protected $fillable = [
        'cotizacion_id',
        'articulo_id',
        'descripcion',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'igv',
        'total'
    ];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
