<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gestion extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'anio',
        'periodo',
        'nombre',
        'inicio',
        'fin',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function materiaDocentes()
    {
        return $this->hasMany(MateriaDocente::class);
    }
}
