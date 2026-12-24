<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaBancaria extends Model
{
    protected $table = 'cuentas_bancarias';

    protected $fillable = [
        'banco_id',
        'sucursal_id',
        'numero_cuenta',
        'numero_cci',
        'moneda',
        'saldo_actual',
        'activo',
    ];

    public function banco()
    {
        return $this->belongsTo(Banco::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoBancario::class);
    }
}
