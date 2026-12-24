<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Articulo extends Model
{
    /** @use HasFactory<\Database\Factories\ArticuloFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'codigo',
        'codigo_barras',
        'nombre',
        'descripcion',
        'categoria_id',
        'marca_id',
        'unidad_medida_id',
        'precio_compra',
        'precio_venta',
        'stock_minimo',
        'activo',
        'es_servicio',
        'es_medicamento',
        'fecha_vencimiento',
        'especialidad_id',
        'anaquel_id',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function unidadMedida()
    {
        return $this->belongsTo(UnidadMedida::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function anaquel()
    {
        return $this->belongsTo(Anaquel::class);
    }

    /**
     * Accessor para determinar el tipo de artículo (SERVICIO o PRODUCTO)
     */
    public function getTipoAttribute()
    {
        return $this->es_servicio ? 'SERVICIO' : 'PRODUCTO';
    }
}
