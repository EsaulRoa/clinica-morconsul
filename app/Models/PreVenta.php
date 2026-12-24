<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreVenta extends Model
{
    use HasFactory;

    protected $table = 'pre_ventas';
    protected $fillable = ['token_qr', 'vendedor_id', 'total', 'estado'];

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    public function detalles()
    {
        return $this->hasMany(PreVentaDetalle::class, 'pre_venta_id');
    }
}
