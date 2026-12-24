<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'serie',
        'numero',
        'cliente_id',
        'paciente_id',
        'sucursal_id',
        'caja_id',
        'cotizacion_id',
        'fecha_emision',
        'hora_emision',
        'tipo_documento',
        'tipo_operacion',
        'forma_pago',
        'metodo_pago',
        'subtotal',
        'descuento_global',
        'igv',
        'total',
        'vuelto',
        'estado_sunat',
        'estado',
        'observaciones',
        'referencia_pago',
        'usuario_id'
    ];

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Persona::class, 'cliente_id')->withTrashed();
    }

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id')->withTrashed();
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class);
    }

    public function comprobanteSunat()
    {
        return $this->hasOne(ComprobanteSunat::class);
    }
}
