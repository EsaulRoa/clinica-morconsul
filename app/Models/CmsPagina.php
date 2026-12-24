<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsPagina extends Model
{
    use HasFactory;

    protected $table = 'cms_paginas';

    protected $fillable = [
        'titulo',
        'slug',
        'contenido',
        'estado',
        'meta_datos',
        'usuario_id'
    ];

    protected $casts = [
        'meta_datos' => 'json'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
