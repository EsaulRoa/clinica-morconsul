<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrasladoAlmacen extends Model
{
    protected $table = 'traslados_almacen';

    protected $fillable = [
        'numero_traslado',
        'almacen_origen_id',
        'almacen_destino_id',
        'fecha_traslado',
        'estado',
        'observaciones',
        'usuario_id',
    ];

    public function almacenOrigen()
    {
        return $this->belongsTo(Almacen::class, 'almacen_origen_id');
    }

    public function almacenDestino()
    {
        return $this->belongsTo(Almacen::class, 'almacen_destino_id');
    }

    public function detalles()
    {
        return $this->hasMany(TrasladoDetalle::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
