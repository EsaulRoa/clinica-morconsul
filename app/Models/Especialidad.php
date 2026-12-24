<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    /** @use HasFactory<\Database\Factories\EspecialidadFactory> */
    use HasFactory;

    protected $table = 'especialidades';
    protected $fillable = ['codigo', 'nombre', 'descripcion', 'activo'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($especialidad) {
            if (empty($especialidad->codigo)) {
                // Generar código automático basado en las iniciales del nombre
                $palabras = explode(' ', $especialidad->nombre);
                $codigo = '';
                
                foreach ($palabras as $palabra) {
                    if (!empty($palabra)) {
                        $codigo .= strtoupper(substr($palabra, 0, 1));
                    }
                }
                
                // Si el código tiene menos de 3 caracteres, usar las primeras letras del nombre
                if (strlen($codigo) < 3) {
                    $codigo = strtoupper(substr(str_replace(' ', '', $especialidad->nombre), 0, 5));
                }
                
                // Verificar si el código ya existe y agregar un número si es necesario
                $codigoOriginal = $codigo;
                $contador = 1;
                
                while (self::where('codigo', $codigo)->exists()) {
                    $codigo = $codigoOriginal . $contador;
                    $contador++;
                }
                
                $especialidad->codigo = $codigo;
            }
        });
    }
}
