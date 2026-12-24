<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetraPorPagar extends Model
{
    protected $table = 'letras_por_pagar';

    protected $fillable = [
        'numero_letra',
        'cuenta_por_pagar_id',
        'proveedor_id',
        'fecha_emision',
        'fecha_vencimiento',
        'monto_letra',
        'lugar_giro',
        'lugar_pago',
        'estado',
        'fecha_cobro',
        'observaciones'
    ];

    public function cuentaPorPagar()
    {
        return $this->belongsTo(CuentaPorPagar::class, 'cuenta_por_pagar_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Persona::class, 'proveedor_id');
    }
}
