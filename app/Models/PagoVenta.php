<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoVenta extends Model
{
    protected $table = 'pagos_ventas';

    protected $fillable = [
        'venta_id',
        'caja_id',
        'fecha_pago',
        'metodo_pago',
        'monto',
        'moneda',
        'tipo_cambio',
        'numero_operacion',
        'observaciones',
        'usuario_id',
    ];

    // Note: Venta model might be created later in Ventas module
    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
