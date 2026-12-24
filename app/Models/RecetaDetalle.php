<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaDetalle extends Model
{
    /** @use HasFactory<\Database\Factories\RecetaDetalleFactory> */
    use HasFactory;

    protected $table = 'receta_detalles';

    protected $fillable = [
        'receta_medica_id',
        'articulo_id',
        'cantidad',
        'indicaciones',
        'dosis',
        'frecuencia',
        'duracion',
    ];

    public function receta()
    {
        return $this->belongsTo(RecetaMedica::class, 'receta_medica_id');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
