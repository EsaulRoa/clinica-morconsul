<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    protected $table = 'kardex';

    protected $fillable = [
        'articulo_id',
        'almacen_id',
        'fecha',
        'documento_tipo',
        'documento_serie',
        'documento_numero',
        'descripcion',
        'entrada_cantidad',
        'entrada_costo_unitario',
        'entrada_total',
        'salida_cantidad',
        'salida_costo_unitario',
        'salida_total',
        'saldo_cantidad',
        'saldo_costo_unitario',
        'saldo_total',
        'usuario_id',
    ];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
