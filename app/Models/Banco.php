<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banco extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'nombre_corto',
        'activo',
    ];

    public function cuentas()
    {
        return $this->hasMany(CuentaBancaria::class);
    }
}
