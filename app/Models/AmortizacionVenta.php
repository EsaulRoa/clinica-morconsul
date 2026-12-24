<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmortizacionVenta extends Model
{
    protected $table = 'amortizaciones_venta';

    protected $fillable = [
        'cuenta_por_cobrar_id',
        'numero_cuota',
        'fecha_vencimiento',
        'monto_cuota',
        'capital',
        'interes',
        'fecha_pago',
        'monto_pagado',
        'estado',
        'observaciones'
    ];

    public function cuentaPorCobrar()
    {
        return $this->belongsTo(CuentaPorCobrar::class, 'cuenta_por_cobrar_id');
    }
}
