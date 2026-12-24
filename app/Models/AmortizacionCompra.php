<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmortizacionCompra extends Model
{
    protected $table = 'amortizaciones_compra';

    protected $fillable = [
        'cuenta_por_pagar_id',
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

    public function cuentaPorPagar()
    {
        return $this->belongsTo(CuentaPorPagar::class, 'cuenta_por_pagar_id');
    }
}
