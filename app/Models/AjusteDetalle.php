<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AjusteDetalle extends Model
{
    protected $fillable = [
        'ajuste_inventario_id',
        'articulo_id',
        'cantidad',
        'costo_unitario',
        'costo_total',
        'observaciones',
    ];

    public function ajusteInventario()
    {
        return $this->belongsTo(AjusteInventario::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
