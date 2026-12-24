<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anaquel extends Model
{
    use HasFactory;

    protected $table = 'anaqueles';
    protected $fillable = [
        'nombre',
        'descripcion',
        'qr_token',
        'sucursal_id',
        'activo',
    ];

    protected static function booted()
    {
        static::creating(function ($anaquel) {
            if (!$anaquel->qr_token) {
                $anaquel->qr_token = 'ANQ-' . strtoupper(\Illuminate\Support\Str::random(12));
            }
        });
    }

    public function articulos()
    {
        return $this->hasMany(Articulo::class, 'anaquel_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
