<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $table = 'animales'; // 👈 nombre correcto de tu tabla

    protected $fillable = [
        'codigo',
        'raza',
        'sexo',
        'peso',
        'fecha_nacimiento',
        'estado',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'peso' => 'float',
    ];

    public function registros()
    {
        return $this->hasMany(Registro::class);
    }
}

