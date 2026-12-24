<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoSerie extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentoSerieFactory> */
    use HasFactory;

    protected $table = 'documentos_series';
    protected $fillable = ['sucursal_id', 'tipo_documento', 'serie', 'correlativo_inicial', 'correlativo_actual', 'activo'];

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
