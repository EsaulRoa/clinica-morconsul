<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoCompra extends Model
{
    protected $table = 'pagos_compras';

    protected $fillable = [
        'compra_id',
        'cuenta_bancaria_id',
        'fecha_pago',
        'metodo_pago',
        'monto',
        'moneda',
        'tipo_cambio',
        'numero_operacion',
        'observaciones',
        'usuario_id',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
