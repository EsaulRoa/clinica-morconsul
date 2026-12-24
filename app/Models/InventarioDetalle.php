<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioDetalle extends Model
{
    protected $fillable = [
        'inventario_fisico_id',
        'articulo_id',
        'stock_sistema',
        'stock_fisico',
        'diferencia',
        'observaciones',
    ];

    public function inventarioFisico()
    {
        return $this->belongsTo(InventarioFisico::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
