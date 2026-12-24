<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    /** @use HasFactory<\Database\Factories\PersonaFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'personas';
    protected $fillable = [
        'tipo',
        'documento_tipo',
        'documento_numero',
        'nombres',
        'apellidos',
        'razon_social',
        'direccion',
        'telefono',
        'email',
        'foto',
        'fecha_nacimiento',
        'genero',
        'activo',
        'qr_token',
    ];

    protected static function booted()
    {
        static::creating(function ($persona) {
            if (!$persona->qr_token) {
                $persona->qr_token = \Illuminate\Support\Str::random(32);
            }
        });
    }

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'activo' => 'boolean',
    ];

    public function getNombreCompletoAttribute()
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function historiaClinica()
    {
        return $this->hasOne(HistoriaClinica::class, 'paciente_id');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'paciente_id');
    }

    public function recetas()
    {
        return $this->hasMany(RecetaMedica::class, 'paciente_id');
    }

    public function solicitudesLaboratorio()
    {
        return $this->hasMany(SolicitudLaboratorio::class, 'paciente_id');
    }

    public function especialidades()
    {
        return $this->belongsToMany(Especialidad::class, 'medico_especialidades', 'medico_id', 'especialidad_id')
            ->withPivot('activo');
    }

    public function solicitudesEcografia()
    {
        return $this->hasMany(SolicitudEcografia::class, 'paciente_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'persona_id');
    }

    /**
     * Usuarios autorizados a ver este perfil (modelo familiar).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_persona')->withPivot('rol')->withTimestamps();
    }
}
