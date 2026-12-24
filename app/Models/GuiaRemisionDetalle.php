<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiaRemisionDetalle extends Model
{
    protected $table = 'guia_remision_detalles';

    protected $fillable = [
        'guia_remision_id',
        'articulo_id',
        'cantidad',
        'descripcion'
    ];

    public function guia()
    {
        return $this->belongsTo(GuiaRemision::class, 'guia_remision_id');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}
