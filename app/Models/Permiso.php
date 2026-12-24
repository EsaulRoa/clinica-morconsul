<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    use HasFactory;

    protected $table = 'permisos';

    protected $fillable = [
        'nombre',
        'slug',
        'modulo',
        'descripcion',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permiso', 'permiso_id', 'role_id');
    }
}
