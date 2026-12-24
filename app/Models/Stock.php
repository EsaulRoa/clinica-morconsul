<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'articulo_id',
        'almacen_id',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
        'costo_promedio',
        'valor_total',
    ];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }
}
