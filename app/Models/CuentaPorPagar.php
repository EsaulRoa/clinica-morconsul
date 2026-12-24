<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaPorPagar extends Model
{
    protected $table = 'cuentas_por_pagar';

    protected $fillable = [
        'compra_id',
        'proveedor_id',
        'fecha_emision',
        'fecha_vencimiento',
        'monto_original',
        'saldo_actual',
        'estado',
        'dias_mora',
        'observaciones'
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Persona::class, 'proveedor_id');
    }

    public function amortizaciones()
    {
        return $this->hasMany(AmortizacionCompra::class, 'cuenta_por_pagar_id');
    }
}
