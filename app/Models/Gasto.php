<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    /** @use HasFactory<\Database\Factories\GastoFactory> */
    use HasFactory;

    protected $fillable = [
        'numero_documento',
        'sucursal_id',
        'proveedor_id',
        'categoria_gasto_id',
        'fecha',
        'monto',
        'metodo_pago',
        'descripcion',
        'observaciones',
        'usuario_id',
    ];

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Persona::class, 'proveedor_id');
    }

    public function categoriaGasto()
    {
        return $this->belongsTo(CategoriaGasto::class);
    }
}
