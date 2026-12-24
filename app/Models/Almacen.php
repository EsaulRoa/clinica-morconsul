<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $table = 'almacenes';

    protected $fillable = [
        'codigo',
        'nombre',
        'sucursal_id',
        'ubicacion',
        'principal',
        'activo',
    ];

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
