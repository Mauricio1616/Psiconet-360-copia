<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materia extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'codigo',
        'plan',
        'horas',
        'turno',
        'grupo',
        'semestre',
        'estado',
    ];

    public function programas()
    {
        return $this->hasMany(Programa::class);
    }

    public function docentes()
    {
        return $this->belongsToMany(User::class, 'materia_docentes');
    }

    public function asignaciones()
    {
        return $this->hasMany(MateriaDocente::class);
    }
    // relacion con inscripciones
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}
