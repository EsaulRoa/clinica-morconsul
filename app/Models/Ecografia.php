<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ecografia extends Model
{
    use HasFactory;

    protected $table = 'ecografias';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'precio',
        'activo'
    ];
}
