<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreVentaDetalle extends Model
{
    use HasFactory;

    protected $table = 'pre_venta_detalles';
    protected $fillable = ['pre_venta_id', 'articulo_id', 'cantidad', 'precio_unitario'];

    public function preVenta()
    {
        return $this->belongsTo(PreVenta::class, 'pre_venta_id');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'articulo_id');
    }
}
