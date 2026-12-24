<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaPorCobrar extends Model
{
    protected $table = 'cuentas_por_cobrar';

    protected $fillable = [
        'venta_id',
        'cliente_id',
        'fecha_emision',
        'fecha_vencimiento',
        'monto_original',
        'saldo_actual',
        'estado',
        'dias_mora',
        'observaciones'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Persona::class, 'cliente_id');
    }

    public function amortizaciones()
    {
        return $this->hasMany(AmortizacionVenta::class, 'cuenta_por_cobrar_id');
    }
}
