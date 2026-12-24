<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    /** @use HasFactory<\Database\Factories\SucursalFactory> */
    use HasFactory;

    protected $table = 'sucursales';
    protected $fillable = ['codigo', 'nombre', 'direccion', 'telefono', 'email', 'principal', 'activo'];

    public function almacenes()
    {
        return $this->hasMany(Almacen::class);
    }

    public function cajas()
    {
        return $this->hasMany(Caja::class);
    }
}
