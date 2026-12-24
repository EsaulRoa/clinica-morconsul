<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertaLetra extends Model
{
    protected $table = 'alertas_letras';

    protected $fillable = [
        'tipo_letra',
        'letra_id',
        'letra_tipo',
        'tipo_alerta',
        'fecha_alerta',
        'mensaje',
        'leida',
        'usuario_notificar_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_notificar_id');
    }

    public function letra()
    {
        return $this->morphTo();
    }
}
