<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioFisico extends Model
{
    protected $table = 'inventarios_fisicos';

    protected $fillable = [
        'numero_inventario',
        'almacen_id',
        'fecha_inventario',
        'estado',
        'observaciones',
        'usuario_id',
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }

    public function detalles()
    {
        return $this->hasMany(InventarioDetalle::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
