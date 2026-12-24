<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrasladoDetalle extends Model
{
    protected $fillable = [
        'traslado_almacen_id',
        'articulo_id',
        'cantidad',
        'costo_unitario',
        'costo_total',
        'observaciones',
    ];

    public function trasladoAlmacen()
    {
        return $this->belongsTo(TrasladoAlmacen::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
