<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetraPorCobrar extends Model
{
    protected $table = 'letras_por_cobrar';

    protected $fillable = [
        'numero_letra',
        'cuenta_por_cobrar_id',
        'cliente_id',
        'fecha_emision',
        'fecha_vencimiento',
        'monto_letra',
        'lugar_giro',
        'lugar_pago',
        'estado',
        'fecha_cobro',
        'observaciones'
    ];

    public function cuentaPorCobrar()
    {
        return $this->belongsTo(CuentaPorCobrar::class, 'cuenta_por_cobrar_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Persona::class, 'cliente_id');
    }
}
