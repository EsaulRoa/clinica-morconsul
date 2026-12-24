<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibroReclamacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'libro_reclamaciones';

    protected $fillable = [
        'correlativo',
        'fecha_reclamacion',
        'nombre_completo',
        'tipo_documento',
        'numero_documento',
        'direccion',
        'telefono',
        'email',
        'es_menor',
        'nombre_apoderado',
        'tipo_bien',
        'monto_reclamado',
        'descripcion_bien',
        'tipo_reclamacion',
        'detalle_reclamacion',
        'pedido_consumidor',
        'estado',
        'acciones_tomadas',
        'fecha_respuesta',
    ];

    protected $casts = [
        'fecha_reclamacion' => 'datetime',
        'fecha_respuesta' => 'datetime',
        'es_menor' => 'boolean',
        'monto_reclamado' => 'decimal:2',
    ];
}
