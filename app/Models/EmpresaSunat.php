<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpresaSunat extends Model
{
    protected $table = 'empresa_sunat';

    protected $fillable = [
        'ruc',
        'razon_social',
        'nombre_comercial',
        'usuario_sol',
        'clave_sol',
        'certificado_path',
        'certificado_clave',
        'client_id',
        'client_secret',
        'entorno',
        'activo'
    ];
}
