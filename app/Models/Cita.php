<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    /** @use HasFactory<\Database\Factories\CitaFactory> */
    use HasFactory;

    protected $table = 'citas';
    protected $fillable = [
        'paciente_id',
        'medico_id',
        'especialidad_id',
        'sucursal_id',
        'fecha_cita',
        'hora_inicio',
        'hora_fin',
        'estado',
        'tipo_cita',
        'origen',
        'observaciones',
        'usuario_id',
        'payment_id',
        'payment_status',
        'monto_total',
        'qr_token',
        'servicio_id',
    ];

    protected static function booted()
    {
        static::creating(function ($cita) {
            if (!$cita->qr_token) {
                $cita->qr_token = 'TK-' . strtoupper(\Illuminate\Support\Str::random(12));
            }
        });
    }

    protected $casts = [
        'fecha_cita' => 'date',
    ];

    public function paciente()
    {
        return $this->belongsTo(Persona::class, 'paciente_id');
    }

    public function medico()
    {
        return $this->belongsTo(Persona::class, 'medico_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Articulo::class, 'servicio_id');
    }
}
