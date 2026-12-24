<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprobanteSunat extends Model
{
    use HasFactory;

    protected $table = 'comprobantes_sunat';

    protected $fillable = [
        'venta_id',
        'ticket',
        'estado',
        'codigo_respuesta',
        'mensaje_respuesta',
        'hash_cdr',
        'hash_cpe',
        'xml_enviado',
        'cdr_respuesta',
        'enlace_pdf',
        'enlace_xml',
        'enlace_cdr'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }
}
